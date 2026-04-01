<?php

namespace App\Http\Controllers;

use App\Models\AccountDeletionRequest;
use App\Models\Admin;
use App\Models\QuestionnaireQuestion;
use App\Notifications\AdminPanelNotification;
use App\Services\ProfileCompletionService;
use App\Services\QuestionnaireSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class FemaleProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function sleepOptions(): array
    {
        return ['لا يوجد', 'الشخير', 'المشي أثناء النوم', 'الكلام أثناء النوم', 'غير ذلك'];
    }

    private function parentsOptions(): array
    {
        return [
            'كلا الوالدين على قيد الحياة (أطال الله أعمارهم)',
            'أحد الوالدين متوفى (رحمه الله)',
            'كلا الوالدين متوفيان (رحمهم الله)',
        ];
    }

    private function textareaFields(): array
    {
        return [
            'notes',
            'non_negotiables',
            'self_description',
            'health_details',
            'partner_preferences',
            'personal_view',
        ];
    }

    private function normalizeSleepValue(?string $value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return ['selected' => [], 'other' => ''];
        }

        $parts = array_values(array_filter(array_map('trim', preg_split('/،|,/', $value))));
        $selected = [];
        $other = '';

        foreach ($parts as $part) {
            if (mb_strpos($part, 'غير ذلك:') === 0) {
                $selected[] = 'غير ذلك';
                $other = trim(mb_substr($part, mb_strlen('غير ذلك:')));
            } else {
                $selected[] = $part;
            }
        }

        return ['selected' => $selected, 'other' => $other];
    }

    private function formatSleepForStorage(array $sleepArr, ?string $sleepOther): string
    {
        $sleepArr = array_values(array_filter(array_map('trim', $sleepArr), fn ($v) => $v !== ''));

        if (in_array('لا يوجد', $sleepArr, true)) {
            return 'لا يوجد';
        }

        if (in_array('غير ذلك', $sleepArr, true)) {
            $sleepArr = array_map(function ($v) use ($sleepOther) {
                if ($v === 'غير ذلك') {
                    $sleepOther = trim((string) $sleepOther);
                    return $sleepOther !== '' ? 'غير ذلك: ' . $sleepOther : 'غير ذلك';
                }
                return $v;
            }, $sleepArr);
        }

        return implode('، ', $sleepArr);
    }

    private function fieldValue($user, $profile, string $field)
    {
        return match ($field) {
            'phone' => $user->phone,
            'full_name' => $profile?->full_name ?: $user->name,
            default => $profile?->{$field} ?? null,
        };
    }

    private function displayAnswer($answer): string
    {
        if (is_array($answer)) {
            $answer = array_values(array_filter(array_map(fn ($item) => trim((string) $item), $answer), fn ($item) => $item !== ''));
            return implode('، ', $answer);
        }

        return trim((string) $answer);
    }

    private function humanizeQuestionKey(string $key): string
    {
        $map = [
            'other' => 'توضيح الإجابة الأخرى',
            'details' => 'تفاصيل إضافية',
            'note' => 'ملاحظات إضافية',
            'notes' => 'ملاحظات إضافية',
            'description' => 'وصف إضافي',
            'text' => 'إجابة توضيحية',
        ];

        foreach ($map as $needle => $label) {
            if (str_contains($key, $needle)) {
                return $label;
            }
        }

        return trim(str_replace(['q_', '_'], ['', ' '], $key));
    }

    private function buildAnsweredQuestionItems($user, array $answers, $visibleQuestions, QuestionnaireSchemaService $schema, array $profileFieldKeys): array
    {
        $allQuestionTextMap = QuestionnaireQuestion::query()
            ->where('type', 'female')
            ->get()
            ->mapWithKeys(function ($question) use ($schema) {
                $raw = (string) ($question->question_key ?? '');
                $canonical = $schema->canonicalKey($raw);
                $pairs = [];
                if ($raw !== '') {
                    $pairs[$raw] = (string) $question->text;
                }
                if ($canonical !== '') {
                    $pairs[$canonical] = (string) $question->text;
                }
                return $pairs;
            })
            ->toArray();

        $items = [];
        $rendered = [];

        foreach ($visibleQuestions as $question) {
            $key = $schema->canonicalKey((string) ($question->question_key ?? ''));
            if ($key === '') {
                continue;
            }
            $answer = $answers[$key] ?? null;
            if (!$schema->hasMeaningfulAnswer($answer)) {
                continue;
            }
            $items[] = [
                'key' => $key,
                'label' => (string) ($question->text ?? $allQuestionTextMap[$key] ?? $key),
                'answer' => $this->displayAnswer($answer),
            ];
            $rendered[] = $key;
        }

        foreach ($answers as $key => $answer) {
            if (in_array($key, $rendered, true) || in_array($key, $profileFieldKeys, true) || !$schema->hasMeaningfulAnswer($answer)) {
                continue;
            }

            $items[] = [
                'key' => $key,
                'label' => $allQuestionTextMap[$key] ?? $this->humanizeQuestionKey((string) $key),
                'answer' => $this->displayAnswer($answer),
            ];
            $rendered[] = $key;
        }

        return $items;
    }

    private function buildViewData($user): array
    {
        $profile = $user->profile;
        $completionService = app(ProfileCompletionService::class);
        $schema = app(QuestionnaireSchemaService::class);

        $answers = $completionService->getAnswerMap($user);
        $visibleQuestions = $completionService->getVisibleQuestions($user);
        $filteredProfileFields = $completionService->getVisibleProfileFields($user);
        $completionData = $completionService->calculateForUser($user);

        $profileFieldItems = [];
        foreach ($filteredProfileFields as $field => $label) {
            $value = $this->fieldValue($user, $profile, $field);
            $profileFieldItems[] = [
                'key' => $field,
                'label' => $label,
                'value' => $value,
                'full' => in_array($field, $this->textareaFields(), true),
            ];
        }

        $missingProfileItems = [];
        foreach (($completionData['missing_profile_fields'] ?? []) as $field) {
            if (!array_key_exists($field, $filteredProfileFields)) {
                continue;
            }
            $missingProfileItems[] = [
                'key' => $field,
                'label' => $filteredProfileFields[$field],
            ];
        }

        $questionTextMap = [];
        foreach ($visibleQuestions as $question) {
            $key = $schema->canonicalKey((string) ($question->question_key ?? ''));
            if ($key !== '') {
                $questionTextMap[$key] = (string) $question->text;
            }
        }

        $missingQuestionItems = [];
        foreach (($completionData['missing_question_keys'] ?? []) as $key) {
            $missingQuestionItems[] = [
                'key' => $key,
                'label' => $questionTextMap[$key] ?? $this->humanizeQuestionKey((string) $key),
            ];
        }

        $answeredQuestionItems = $this->buildAnsweredQuestionItems(
            $user,
            $answers,
            $visibleQuestions,
            $schema,
            array_keys($filteredProfileFields)
        );

        return [
            'user' => $user,
            'profile' => $profile,
            'answers' => $answers,
            'activeQuestions' => $visibleQuestions,
            'answeredQuestionItems' => $answeredQuestionItems,
            'filteredProfileFields' => $filteredProfileFields,
            'profileFieldItems' => $profileFieldItems,
            'completionData' => $completionData,
            'completionPercent' => (float) ($completionData['overall_percentage'] ?? $completionData['percentage'] ?? 0),
            'questionnaireCompletionPercent' => (float) ($completionData['questionnaire_percentage'] ?? 0),
            'profileExtrasCompletionPercent' => (float) ($completionData['profile_percentage'] ?? 0),
            'missingProfileItems' => $missingProfileItems,
            'missingQuestionItems' => $missingQuestionItems,
            'hasPendingDeletionRequest' => AccountDeletionRequest::where('user_id', $user->id)
                ->where('status', 'pending')
                ->exists(),
            'sleepState' => $this->normalizeSleepValue($profile?->sleep_problems ?? ''),
            'sleepOptions' => $this->sleepOptions(),
            'parentsOptions' => $this->parentsOptions(),
        ];
    }

    public function show()
    {
        return view('female.profile', $this->buildViewData(Auth::user()));
    }

    public function showProfile()
    {
        return $this->show();
    }

    public function edit()
    {
        return view('female.edit', $this->buildViewData(Auth::user()));
    }

    public function cancelDeletionRequest()
    {
        $user = Auth::user();

        $deletionRequest = AccountDeletionRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$deletionRequest) {
            return back()->with('error', 'لا يوجد طلب حذف قيد الانتظار.');
        }

        $deletionRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'تم إلغاء طلب حذف الحساب.');
    }

    public function requestAccountDeletion(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $user = Auth::user();

        $existingRequest = AccountDeletionRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            if ($existingRequest->status === 'pending') {
                return back()->with('error', 'لديك طلب حذف قيد الانتظار بالفعل.');
            }

            if ($existingRequest->status === 'approved') {
                return back()->with('error', 'تمت الموافقة على حذف حسابك بالفعل.');
            }
        }

        AccountDeletionRequest::create([
            'user_id' => $user->id,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'طلب حذف حساب جديد',
            'تم إنشاء طلب حذف حساب من المستخدم: ' . ($user->name ?? $user->email),
            route('admin.deletion.requests.index'),
            ['email' => $user->email ?? null, 'user_id' => $user->id ?? null],
            true
        ));

        return back()->with('success', 'تم تقديم طلب حذف الحساب بنجاح. سيتم مراجعته من قبل الإدارة.');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'hair_type' => 'nullable|string|max:255',
            'health_details' => 'nullable|string',
            'sleep_problems' => 'nullable|array',
            'sleep_problems.*' => 'nullable|string',
            'sleep_other' => 'nullable|string|max:255',
            'non_negotiables' => 'nullable|string',
            'partner_preferences' => 'nullable|string',
            'parents_status' => 'nullable|string|max:255',
            'personal_view' => 'nullable|string',
            'self_description' => 'nullable|string',
        ];

        $validatedData = $request->validate($rules);

        $sleepSelections = $validatedData['sleep_problems'] ?? [];
        if (in_array('لا يوجد', $sleepSelections, true) && count($sleepSelections) > 1) {
            return back()->withErrors([
                'sleep_problems' => 'لا يمكن اختيار "لا يوجد" مع أي خيار آخر.'
            ])->withInput();
        }

        $sleepText = $this->formatSleepForStorage(
            $sleepSelections,
            $validatedData['sleep_other'] ?? null
        );

        try {
            $profileData = $validatedData;
            unset($profileData['phone'], $profileData['sleep_problems'], $profileData['sleep_other']);
            $profileData['sleep_problems'] = $sleepText;

            if ($user->profile) {
                $user->profile->fill($profileData);
                $user->profile->save();
            } else {
                $user->profile()->create($profileData);
            }

            return redirect()->route('female.profile')->with('success', 'تم تحديث الملف الشخصي بنجاح');
        } catch (\Throwable $e) {
            \Log::error('Error updating female profile: ' . $e->getMessage());
            return back()->withErrors('حدث خطأ أثناء تحديث الملف الشخصي. الرجاء المحاولة لاحقًا.')->withInput();
        }
    }
}