<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionnaireQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class AdminQuestionsController extends Controller
{
    // ✅ عرض كل الأسئلة
    public function index(Request $request)
    {
        $type = $request->get('type', 'male');

        $questions = QuestionnaireQuestion::where('type', $type)
            ->orderBy('order_index')
            ->get();

        $types = [
            'male' => 'ذكور',
            'female' => 'إناث',
            'mediator' => 'وسيط'
        ];

        return view('admin.questions.index', compact('questions', 'type', 'types'));
    }

    // ✅ صفحة إضافة سؤال
    public function create(Request $request)
    {
        $types = [
            'male' => 'ذكور',
            'female' => 'إناث',
            'mediator' => 'وسيط'
        ];

        $inputTypes = [
            'text' => 'Text',
            'number' => 'Number',
            'date' => 'Date',
            'select' => 'Select',
            'radio' => 'Radio',
            'checkbox' => 'Checkbox',
            'email' => 'Email',
            'tel' => 'Tel',
            'password' => 'Password',
        ];

        $maxOrders = QuestionnaireQuestion::select('type', DB::raw('MAX(order_index) as max_order'))
            ->groupBy('type')
            ->pluck('max_order', 'type')
            ->toArray();

        return view('admin.questions.create', compact('types', 'inputTypes', 'maxOrders'));
    }

    // ✅ حفظ سؤال جديد
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:male,female,mediator',
            'is_required' => 'nullable|boolean',
            'text' => 'required|string|max:500',
            'question_key' => 'required|string|max:100|unique:questionnaire_questions,question_key',
            'input_type' => 'required|in:text,number,date,select,radio,checkbox,email,tel,password',
            'order_index' => 'required|integer|min:1',
        ]);

        $options = [];
        if (in_array($request->input_type, ['select', 'radio', 'checkbox'])) {
            $optionsText = $request->input('options_text');
            if ($optionsText) {
                $options = array_map('trim', explode("\n", $optionsText));
                $options = array_filter($options);
            }
        }

        QuestionnaireQuestion::create([
            'type' => $request->type,
            'text' => $request->text,
            'question_key' => $request->question_key,
            'input_type' => $request->input_type,
            'options' => !empty($options) ? json_encode($options, JSON_UNESCAPED_UNICODE) : null,
            'order_index' => $request->order_index,
            'is_required' => $request->has('is_required') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        // إشعار للأدمن (لو شغال عندك)
        try {
            $admin = auth()->guard('admin')->user();
            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Question created',
                'Question created by: ' . ($admin->name ?? $admin->email),
                route('admin.questions.index', ['type' => $request->type]),
                [
                    'type' => $request->type,
                    'question_key' => $request->question_key,
                    'text' => $request->text,
                    'by' => $admin->email ?? null,
                ],
                true
            ));
        } catch (\Throwable $e) {
            // تجاهل أي خطأ إشعارات
        }

        return redirect()
            ->route('admin.questions.index', ['type' => $request->type])
            ->with('success', 'تم إضافة السؤال بنجاح!');
    }

    // ✅ صفحة تعديل سؤال
    public function edit($id)
    {
        $question = QuestionnaireQuestion::findOrFail($id);

        $types = [
            'male' => 'ذكور',
            'female' => 'إناث',
            'mediator' => 'وسيط'
        ];

        $inputTypes = [
            'text' => 'Text',
            'number' => 'Number',
            'date' => 'Date',
            'select' => 'Select',
            'radio' => 'Radio',
            'checkbox' => 'Checkbox',
            'email' => 'Email',
            'tel' => 'Tel',
            'password' => 'Password',
        ];

        $optionsText = '';
        if ($question->options) {
            $decoded = json_decode($question->options, true);
            if (is_array($decoded)) {
                $optionsText = implode("\n", $decoded);
            }
        }

        return view('admin.questions.edit', compact('question', 'types', 'inputTypes', 'optionsText'));
    }

    // ✅ تحديث سؤال
    public function update(Request $request, $id)
    {
        $question = QuestionnaireQuestion::findOrFail($id);

        $request->validate([
            'type' => 'required|in:male,female,mediator',
            'is_required' => 'nullable|boolean',
            'text' => 'required|string|max:500',
            'question_key' => 'required|string|max:100|unique:questionnaire_questions,question_key,' . $id,
            'input_type' => 'required|in:text,number,date,select,radio,checkbox,email,tel,password',
            'order_index' => 'required|integer|min:1',
        ]);

        $options = null;
        if (in_array($request->input_type, ['select', 'radio', 'checkbox'])) {
            $optionsText = $request->input('options_text');
            if ($optionsText) {
                $optionsArray = array_map('trim', explode("\n", $optionsText));
                $optionsArray = array_filter($optionsArray);
                $options = json_encode($optionsArray, JSON_UNESCAPED_UNICODE);
            }
        }

        $question->update([
            'type' => $request->type,
            'text' => $request->text,
            'question_key' => $request->question_key,
            'input_type' => $request->input_type,
            'options' => $options,
            'order_index' => $request->order_index,
            'is_required' => $request->has('is_required') ? 1 : 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.questions.index', ['type' => $request->type])
            ->with('success', 'تم تحديث السؤال بنجاح!');
    }

    // ✅ حذف سؤال
    public function destroy($id)
    {
        $question = QuestionnaireQuestion::findOrFail($id);
        $type = $question->type;

        $question->delete();

        return redirect()
            ->route('admin.questions.index', ['type' => $type])
            ->with('success', 'تم حذف السؤال بنجاح!');
    }
}