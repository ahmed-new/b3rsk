<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\QuestionnaireQuestion;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class QuestionnaireMasterQuestionController extends Controller
{
    public function index()
    {
        $questions = QuestionnaireQuestion::orderBy('type')
            ->orderBy('order_index')
            ->get()
            ->groupBy('type');
        
        return view('admin.questionnaire_user_questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.questionnaire_user_questions.create');
    }

    public function edit(QuestionnaireQuestion $question)
    {
        return view('admin.questionnaire_user_questions.edit', compact('question'));
    }

    public function store(Request $request)
    {
        try {
            $validator = $this->getValidator($request);
            
            $validator->after(function ($validator) use ($request) {
                // Check duplicate question_key
                $exists = QuestionnaireQuestion::where('question_key', $request->question_key)
                    ->where('type', $request->type)
                    ->exists();
                    
                if ($exists) {
                    $validator->errors()->add(
                        'question_key', 
                        'مفتاح السؤال موجود مسبقاً لنفس النوع'
                    );
                }
            });
            
            if ($validator->fails()) {
                throw new ValidationException($validator);
            }
            
            DB::beginTransaction();
            
            // Prepare data
            $data = [
                'type' => $request->type,
                'question_key' => $request->question_key,
                'text' => $request->text,
                'input_type' => $request->input_type,
                'is_required' => $request->has('is_required') ? 1 : 0,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'allow_multiple' => in_array($request->input_type, ['checkbox']) ? 1 : 0,
            ];
            
            // Handle options
            if (!empty($request->options)) {
                $opts = $this->normalizeOptions($request->options);
                $data['options'] = json_encode($opts, JSON_UNESCAPED_UNICODE);
            } else {
                $data['options'] = null;
            }
            
            // Auto-assign order_index (always append to end)
            $data['order_index'] = $this->getNextOrderIndex($data['type']);

            $question = QuestionnaireQuestion::create($data);
            
            DB::commit();

            $admin = auth()->guard('admin')->user();
            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Master question created',
                'Master question created by: ' . ($admin->name ?? $admin->email),
                route('admin.questionnaire_user_questions.index'),
                [
                    'type' => $question->type,
                    'question_key' => $question->question_key,
                    'text' => $question->text,
                    'by' => $admin->email ?? null,
                ],
                true
            ));

            return redirect()->route('admin.questionnaire_user_questions.index')
                ->with('success', 'تم إضافة السؤال بنجاح. يمكنك ترتيب الأسئلة بالسحب والإفلات.');
                
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating question:', ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'حدث خطأ: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, QuestionnaireQuestion $question)
    {
        try {
            // Validate input
            $request->validate([
                'type'         => 'required|in:male,female,mediator',
                'question_key' => 'required|string|max:255',
                'text'         => 'required|string',
                'input_type'   => 'required|in:select,radio,text,number,date,password,checkbox,email,tel',
                'options'      => 'nullable|string',
            ], [
                'text.required' => 'نص السؤال مطلوب',
                'input_type.required' => 'نوع الإدخال مطلوب',
            ]);
            
            // Prevent type change
            if ($request->type !== $question->type) {
                return back()->withErrors(['error' => 'لا يمكن تغيير نوع السؤال'])->withInput();
            }
            
            // Prevent question_key change
            if ($request->question_key !== $question->question_key) {
                return back()->withErrors(['error' => 'لا يمكن تغيير مفتاح السؤال'])->withInput();
            }
            
            DB::beginTransaction();
            
            // Prepare update data
            $updateData = [
                'text' => $request->text,
                'input_type' => $request->input_type,
                'is_required' => $request->input('is_required', 0) == 1 ? 1 : 0,
                'is_active' => $request->input('is_active', 0) == 1 ? 1 : 0,
                'allow_multiple' => in_array($request->input_type, ['checkbox']) ? 1 : 0,
            ];
            
            // Handle options
            if ($request->filled('options')) {
                $opts = $this->normalizeOptions($request->options);
                $updateData['options'] = json_encode($opts, JSON_UNESCAPED_UNICODE);
            } else {
                $updateData['options'] = null;
            }
            
            // Update the question
            $question->update($updateData);
            
            DB::commit();

            $admin = auth()->guard('admin')->user();
            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Master question updated',
                'Master question updated by: ' . ($admin->name ?? $admin->email),
                route('admin.questionnaire_user_questions.index'),
                [
                    'type' => $question->type,
                    'question_key' => $question->question_key,
                    'text' => $question->text,
                    'by' => $admin->email ?? null,
                ],
                true
            ));

            
            return redirect()
                ->route('admin.questionnaire_user_questions.index')
                ->with('success', 'تم تحديث السؤال بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating question:', [
                'error' => $e->getMessage(),
                'id' => $question->id
            ]);
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'حدث خطأ: ' . $e->getMessage()]);
        }
    }
    
    public function destroy(QuestionnaireQuestion $question)
    {
        try {
            DB::beginTransaction();
            
            $type = $question->type;
            $deletedOrder = $question->order_index;
            
            $question->delete();
            
            // Reorder remaining questions
            QuestionnaireQuestion::where('type', $type)
                ->where('order_index', '>', $deletedOrder)
                ->decrement('order_index');
            
            DB::commit();

            $admin = auth()->guard('admin')->user();
            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Master question deleted',
                'Master question deleted by: ' . ($admin->name ?? $admin->email),
                route('admin.questionnaire_user_questions.index'),
                [
                    'type' => $type,
                    'question_key' => $question->question_key,
                    'text' => $question->text,
                    'by' => $admin->email ?? null,
                ],
                true
            ));


            return redirect()
                ->route('admin.questionnaire_user_questions.index')
                ->with('success', 'تم حذف السؤال بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting question:', ['error' => $e->getMessage()]);
            
            return back()
                ->withErrors(['error' => 'حدث خطأ أثناء الحذف: ' . $e->getMessage()]);
        }
    }

    public function reorder(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:male,female,mediator',
                'order' => 'required|array',
                'order.*' => 'required|integer|exists:questionnaire_questions,id'
            ]);

            DB::beginTransaction();

            foreach ($request->order as $index => $questionId) {
                QuestionnaireQuestion::where('id', $questionId)
                    ->where('type', $request->type)
                    ->update(['order_index' => $index + 1]);
            }

            DB::commit();

            $admin = auth()->guard('admin')->user();
            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Master questions reordered',
                'Master questions reordered by: ' . ($admin->name ?? $admin->email),
                route('admin.questionnaire_user_questions.index'),
                ['type' => $request->type, 'count' => count($request->order), 'by' => $admin->email ?? null],
                true
            ));


            return response()->json([
                'success' => true,
                'message' => 'تم إعادة الترتيب بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error reordering:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إعادة الترتيب'
            ], 500);
        }
    }

    // ============= Helper Methods =============

    private function getValidator(Request $request)
    {
        return Validator::make($request->all(), [
            'type'         => 'required|in:male,female,mediator',
            'question_key' => 'required|string|max:255|regex:/^[a-z_]+$/',
            'text'         => 'required|string',
            'input_type'   => 'required|in:select,radio,text,number,date,password,checkbox,email,tel',
            'options'      => 'nullable|string',
            'is_required'  => 'sometimes|boolean',
            'is_active'    => 'sometimes|boolean',
        ], [
            'question_key.regex' => 'مفتاح السؤال يجب أن يحتوي على أحرف إنجليزية صغيرة وشرطة سفلية فقط',
            'type.required' => 'نوع السؤال مطلوب',
            'question_key.required' => 'مفتاح السؤال مطلوب',
            'text.required' => 'نص السؤال مطلوب',
            'input_type.required' => 'نوع الإدخال مطلوب',
        ]);
    }

    private function getNextOrderIndex(string $type): int
    {
        $maxOrder = QuestionnaireQuestion::where('type', $type)->max('order_index');
        return ($maxOrder ?? 0) + 1;
    }

    private function normalizeOptions(string $raw): array
    {
        $parts = preg_split('/[,،]/u', $raw);
        $parts = array_map(function ($item) {
            $item = preg_replace('/\s+/u', ' ', trim($item));
            if ($item === 'غير ذالك') {
                return 'غير ذلك';
            }
            return $item;
        }, $parts ?: []);
        $parts = array_values(array_filter($parts, fn ($item) => $item !== ''));

        return $parts;
    }
}
