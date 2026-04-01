<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Questionnaire;
use App\Models\QuestionnaireQuestion;
use App\Models\QuestionnaireAnswer;
use App\Models\AccountDeletionRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
use App\Services\ProfileCompletionService;

class MaleProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function removedProfileFields(): array
    {
        return [
            'birth_date_gregorian',
            'hair_color',
            'eye_color',
            'education_details',
            'religion_details',
            'origin',
            'birth_date_hijri',
            'negotiables',
        ];
    }

    private function profileFieldsMap(): array
    {
        return [
            'full_name' => 'الاسم الكامل',
            'birth_date_hijri' => 'تاريخ الميلاد (هجري)',
            'birth_date_gregorian' => 'تاريخ الميلاد (ميلادي)',
            'hair_color' => 'لون الشعر',
            'eye_color' => 'لون العين',
            'origin' => 'الأصل',
            'education_details' => 'التعليم والتخصص',
            'religion_details' => 'الدين بالتفصيل',
            'hair_type' => 'طبيعة الشعر',
            'health_details' => 'الحالة الصحية بالتفصيل',
            'sleep_problems' => 'هل لديك مشاكل بالنوم؟',
            'parents_status' => 'حالة الوالدين',
            'self_description' => 'عن نفسك',
            'non_negotiables' => 'أمور غير قابلة للتنازل في الشريك',
            'negotiables' => 'أمور قابلة للتنازل في الشريك',
            'personal_view' => 'كيف تصف نفسك',
            'partner_preferences' => 'ما تبحث عنه في الزوجة',
        ];
    }

    private function getFilteredProfileFields(array $questionKeys): array
    {
        $profileFieldsMap = $this->profileFieldsMap();

        foreach ($this->removedProfileFields() as $f) {
            unset($profileFieldsMap[$f]);
        }

        return array_filter(
            $profileFieldsMap,
            function ($key) use ($questionKeys) {
                return !in_array($key, $questionKeys, true);
            },
            ARRAY_FILTER_USE_KEY
        );
    }

    private function hiddenQuestionKeys(): array
    {
        return [
            'hair_type',
            'health_details',
        ];
    }

    private function editableProfileKeys(): array
    {
        return [
            'full_name',
            'hair_type',
            'health_details',
            'sleep_problems',
            'parents_status',
            'self_description',
            'non_negotiables',
            'personal_view',
            'partner_preferences',
        ];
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

    private function isSingle(?string $answer): bool
    {
        if ($answer === null) {
            return false;
        }

        $normalized = trim(mb_strtolower($answer));

        $singleValues = [
            'أعزب', 'اعزب', 'عزباء',
            'غير متزوج', 'غير متزوجة',
            'single', 'سنجِل', 'سنقل',
        ];

        return in_array($normalized, array_map(fn ($v) => trim(mb_strtolower($v)), $singleValues), true);
    }


    private function normalizeArabicValue(?string $value): string
    {
        return trim(mb_strtolower(str_replace(['أ', 'إ', 'آ', 'ة', 'ى', 'ؤ', 'ئ'], ['ا', 'ا', 'ا', 'ه', 'ي', 'و', 'ي'], (string) $value)));
    }

    private function isTribalOriginValue(?string $value): bool
    {
        $normalized = $this->normalizeArabicValue($value);

        if (in_array($normalized, ['قبلي', 'قبيلي', 'قبلى', 'قبيلى'], true)) {
            return true;
        }

        return str_contains($normalized, 'قبيل');
    }

    private function saudiRegionOptions(): array
    {
        return [
            'الرياض',
            'مكة المكرمة',
            'المدينة المنورة',
            'القصيم',
            'المنطقة الشرقية',
            'عسير',
            'تبوك',
            'حائل',
            'الحدود الشمالية',
            'جازان',
            'نجران',
            'الباحة',
            'الجوف',
        ];
    }

    private function extractTribalFallbackData(array $userAnswers): array
    {
        $originAnswer = trim((string) ($userAnswers['q_asl'] ?? ''));

        $tribeName = trim((string) ($userAnswers['q_asl_open'] ?? ''));
        $originRegion = trim((string) ($userAnswers['q_origin_region'] ?? ''));

        if (($tribeName === '' || $originRegion === '') && $originAnswer !== '' && str_contains($originAnswer, '-')) {
            if ($tribeName === '' && preg_match('/القبيلة\s*:\s*([^\-]+)/u', $originAnswer, $matches)) {
                $tribeName = trim((string) ($matches[1] ?? ''));
            }

            if ($originRegion === '' && preg_match('/المنطقة\s*:\s*([^\-]+)/u', $originAnswer, $matches)) {
                $originRegion = trim((string) ($matches[1] ?? ''));
            }
        }

        return [
            'q_asl_open' => $tribeName,
            'q_origin_region' => $originRegion,
        ];
    }

    private function appendTribalQuestions($questions, &$userAnswers)
    {
        if (!is_array($userAnswers)) {
            $userAnswers = [];
        }
        $originAnswer = $userAnswers['q_asl'] ?? null;

        if (!$this->isTribalOriginValue($originAnswer)) {
            return $questions;
        }

        $fallbackData = $this->extractTribalFallbackData($userAnswers);
        foreach ($fallbackData as $key => $value) {
            if (trim((string) ($userAnswers[$key] ?? '')) === '' && $value !== '') {
                $userAnswers[$key] = $value;
            }
        }

        $regionQuestion = $questions->first(function ($question) {
            return in_array($question->question_key, ['q_region', 'q_residence_region', 'q_live_region'], true);
        });

        $regionOptions = is_array($regionQuestion->options ?? null) && !empty($regionQuestion->options)
            ? array_values($regionQuestion->options)
            : $this->saudiRegionOptions();

        $normalizeRegion = function ($value) {
            $value = trim((string) $value);
            $value = preg_replace('/^منطقة\s+/u', '', $value);
            return $value;
        };

        $normalizedRegionOptions = [];
        foreach ($regionOptions as $option) {
            $normalizedOption = $normalizeRegion($option);
            if ($normalizedOption !== '' && !in_array($normalizedOption, $normalizedRegionOptions, true)) {
                $normalizedRegionOptions[] = $normalizedOption;
            }
        }

        $currentOriginRegion = trim((string) ($userAnswers['q_origin_region'] ?? ''));
        if ($currentOriginRegion !== '' && !in_array($currentOriginRegion, $normalizedRegionOptions, true)) {
            $normalizedRegionOptions[] = $currentOriginRegion;
        }

        $aslQuestion = $questions->firstWhere('question_key', 'q_asl');
        $baseOrder = $aslQuestion->order_index ?? 999;

        if (!$questions->contains(fn ($question) => $question->question_key === 'q_asl_open')) {
            $tribeQuestion = new QuestionnaireQuestion();
            $tribeQuestion->question_key = 'q_asl_open';
            $tribeQuestion->text = 'اسم القبيلة';
            $tribeQuestion->input_type = 'text';
            $tribeQuestion->options = [];
            $tribeQuestion->order_index = $baseOrder + 0.1;
            $tribeQuestion->type = 'male';
            $tribeQuestion->is_active = 1;
            $questions->push($tribeQuestion);
        }

        if (!$questions->contains(fn ($question) => $question->question_key === 'q_origin_region')) {
            $regionSyntheticQuestion = new QuestionnaireQuestion();
            $regionSyntheticQuestion->question_key = 'q_origin_region';
            $regionSyntheticQuestion->text = 'منطقة الأصل';
            $regionSyntheticQuestion->input_type = 'select';
            $regionSyntheticQuestion->options = $normalizedRegionOptions;
            $regionSyntheticQuestion->order_index = $baseOrder + 0.2;
            $regionSyntheticQuestion->type = 'male';
            $regionSyntheticQuestion->is_active = 1;
            $questions->push($regionSyntheticQuestion);
        }

        return $questions->sortBy('order_index')->values();
    }

    private function getUserAnswersMap(User $user, array $completionData = []): array
    {
        return is_array($completionData['answer_map'] ?? null)
            ? $completionData['answer_map']
            : [];
    }

    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile;

        $completionData = app(ProfileCompletionService::class)->calculateForUser($user);
        $questionKeys = QuestionnaireQuestion::where('type', 'male')->pluck('question_key')->toArray();
        $filteredProfileFields = $this->getFilteredProfileFields($questionKeys);
        $userAnswers = $this->getUserAnswersMap($user, $completionData);
        $completionPercent = (float) ($completionData['percentage'] ?? 0);
        $questionnaireCompletionPercent = (float) ($completionData['questionnaire_percentage'] ?? $completionPercent);
        $profileExtrasCompletionPercent = (float) ($completionData['profile_percentage'] ?? 0);
        $questionnaireFilled = (int) ($completionData['questionnaire_filled'] ?? 0);
        $questionnaireTotal = (int) ($completionData['questionnaire_total'] ?? 0);
        $profileExtrasFilled = (int) ($completionData['profile_filled'] ?? 0);
        $profileExtrasTotal = (int) ($completionData['profile_total'] ?? 0);
        $missingQuestionItems = $completionData['missing_question_items'] ?? [];
        $missingProfileItems = $completionData['missing_profile_items'] ?? [];
        $questions = QuestionnaireQuestion::where('is_active', 1)
            ->where('type', 'male')
            ->orderBy('order_index')
            ->get()
            ->reject(function ($question) {
                return in_array($question->question_key, $this->hiddenQuestionKeys(), true);
            })
            ->values()
            ->map(function ($question) {
                $options = $question->options ?? [];
                if (is_string($options)) {
                    $decoded = json_decode($options, true);
                    $options = is_array($decoded) ? $decoded : [];
                }
                $question->options = $options;
                return $question;
            });

        $questions = $this->appendTribalQuestions($questions, $userAnswers);

        $women = User::where('role', 'female')->get();

        $compatibilityPercentages = [];
        foreach ($women as $woman) {
            $compatibilityPercentages[$woman->id] = $user->calculateCompatibilityWith($woman);
        }

        $compatibleWomen = $women->load(['profile', 'questionnaires.questionnaireAnswers'])
            ->filter(function ($woman) use ($user) {
                return $user->calculateCompatibilityWith($woman) >= 50;
            })
            ->sortByDesc(function ($woman) use ($user) {
                return $user->calculateCompatibilityWith($woman);
            });

        $sleepState = $this->normalizeSleepValue($profile->sleep_problems ?? '');

        return view('male.profile', compact(
            'user',
            'profile',
            'filteredProfileFields',
            'questions',
            'userAnswers',
            'completionPercent',
            'questionnaireCompletionPercent',
            'profileExtrasCompletionPercent',
            'questionnaireFilled',
            'questionnaireTotal',
            'profileExtrasFilled',
            'profileExtrasTotal',
            'compatibleWomen',
            'compatibilityPercentages',
            'women',
            'sleepState',
            'missingQuestionItems',
            'missingProfileItems'
        ));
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
            if ($existingRequest->status == 'pending') {
                return back()->with('error', 'لديك طلب حذف قيد الانتظار بالفعل.');
            } elseif ($existingRequest->status == 'approved') {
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

    public function update(Request $request)
    {
        Log::info('START MALE UPDATE');

        $user = Auth::user();
        $blockedFields = $this->removedProfileFields();

        $rules = [
            'phone' => 'required|string|max:20',
            'full_name' => 'nullable|string|max:255',
            'sleep_problems' => 'nullable|array',
            'sleep_problems.*' => 'nullable|string',
            'sleep_other' => 'nullable|string|max:255',
            'hair_type' => 'nullable|string|max:255',
            'health_details' => 'nullable|string',
            'parents_status' => 'nullable|string|max:255',
            'self_description' => 'nullable|string',
            'non_negotiables' => 'nullable|string',
            'personal_view' => 'nullable|string|max:255',
            'partner_preferences' => 'nullable|string',
            'survey_answers' => 'nullable|array',
            'survey_answers_open' => 'nullable|array',
        ];

        $validatedData = $request->validate($rules);

        foreach ($blockedFields as $bf) {
            unset($validatedData[$bf]);
        }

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
            $user->phone = $validatedData['phone'] ?? $user->phone;
            $user->save();

            $profileData = $validatedData;
            unset($profileData['phone'], $profileData['sleep_problems'], $profileData['sleep_other'], $profileData['survey_answers'], $profileData['survey_answers_open']);
            $profileData['sleep_problems'] = $sleepText;

            if ($user->profile) {
                $user->profile->fill($profileData);
                $user->profile->save();
            } else {
                $user->profile()->create($profileData);
            }

            $questionnaire = Questionnaire::firstOrCreate(
                ['user_id' => $user->id],
                ['type' => 'male', 'completed' => 0, 'current_question_id' => null]
            );

            $answersInput = $validatedData['survey_answers'] ?? [];
            $allQuestions = QuestionnaireQuestion::where('is_active', 1)
                ->where('type', 'male')
                ->orderBy('order_index')
                ->get();

            $stepIndex = 0;
            foreach ($allQuestions as $question) {
                $questionKey = $question->question_key;
                $answer = $answersInput[$questionKey] ?? null;

                if (is_array($answer)) {
                    $answer = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $answer), fn ($v) => $v !== ''));
                } elseif (is_string($answer)) {
                    $answer = trim($answer);
                }

                if ($questionKey === 'q_children_count') {
                    $marital = trim((string) ($answersInput['q_marital_status'] ?? ''));
                    if ($this->isSingle($marital)) {
                        $user->questionnaireAnswers()->where('question_key', $questionKey)->delete();
                        continue;
                    }
                }

                if (is_array($answer)) {
                    if (empty($answer)) {
                        $user->questionnaireAnswers()->where('question_key', $questionKey)->delete();
                        continue;
                    }
                    $answerValue = json_encode($answer, JSON_UNESCAPED_UNICODE);
                } else {
                    if ($answer === null || $answer === '') {
                        $user->questionnaireAnswers()->where('question_key', $questionKey)->delete();
                        continue;
                    }
                    $answerValue = (string) $answer;
                }

                $stepIndex++;
                $user->questionnaireAnswers()->updateOrCreate(
                    ['question_key' => $questionKey, 'user_id' => $user->id],
                    [
                        'questionnaire_id' => $questionnaire->id,
                        'question_id' => $question->id,
                        'answer' => $answerValue,
                        'step_index' => $stepIndex,
                        'is_locked' => 1,
                        'user_id' => $user->id,
                    ]
                );
            }

            $origin = trim((string) ($answersInput['q_asl'] ?? ''));
            $isQabili = in_array($origin, ['قبيلي', 'قبلي', 'قبيلى', 'قبلى'], true);
            $tribeName = trim((string) ($answersInput['q_asl_open'] ?? ''));
            $originRegion = trim((string) ($answersInput['q_origin_region'] ?? ''));

            if ($isQabili) {
                if ($tribeName !== '') {
                    $stepIndex++;
                    $user->questionnaireAnswers()->updateOrCreate(
                        ['question_key' => 'q_asl_open', 'user_id' => $user->id],
                        [
                            'questionnaire_id' => $questionnaire->id,
                            'question_id' => null,
                            'answer' => $tribeName,
                            'open_answer' => $tribeName,
                            'step_index' => $stepIndex,
                            'is_locked' => 1,
                            'user_id' => $user->id,
                        ]
                    );
                } else {
                    $user->questionnaireAnswers()->where('question_key', 'q_asl_open')->delete();
                }

                if ($originRegion !== '') {
                    $stepIndex++;
                    $user->questionnaireAnswers()->updateOrCreate(
                        ['question_key' => 'q_origin_region', 'user_id' => $user->id],
                        [
                            'questionnaire_id' => $questionnaire->id,
                            'question_id' => null,
                            'answer' => $originRegion,
                            'origin_region' => $originRegion,
                            'step_index' => $stepIndex,
                            'is_locked' => 1,
                            'user_id' => $user->id,
                        ]
                    );
                } else {
                    $user->questionnaireAnswers()->where('question_key', 'q_origin_region')->delete();
                }
            } else {
                $user->questionnaireAnswers()->whereIn('question_key', ['q_asl_open', 'q_origin_region'])->delete();
            }

            $completion = app(ProfileCompletionService::class)->calculateForUser($user->fresh());
            $questionnaire->update(['completed' => ($completion['questionnaire_percentage'] ?? $completion['percentage'] ?? 0) >= 100 ? 1 : 0]);

            return redirect()->route('male.profile.edit')->with('success', 'تم تحديث الملف الشخصي والاستبيان بنجاح');
        } catch (\Exception $e) {
            Log::error('Error updating male profile: ' . $e->getMessage());
            return back()->withErrors('حدث خطأ أثناء تحديث الملف الشخصي. الرجاء المحاولة لاحقًا.')->withInput();
        }
    }

    public function edit(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profile;

        $onlyMissing = $request->boolean('only_missing');
        $completion = app(ProfileCompletionService::class)->calculateForUser($user);

        $questions = QuestionnaireQuestion::where('is_active', 1)
            ->where('type', 'male')
            ->orderBy('order_index')
            ->get()
            ->reject(function ($question) {
                return in_array($question->question_key, $this->hiddenQuestionKeys(), true);
            })
            ->values()
            ->map(function ($question) {
                $options = $question->options ?? [];
                if (is_string($options)) {
                    $decoded = json_decode($options, true);
                    $options = is_array($decoded) ? $decoded : [];
                }
                $question->options = $options;
                return $question;
            });

        $userAnswers = $this->getUserAnswersMap($user, $completion);
        $questions = $this->appendTribalQuestions($questions, $userAnswers);
        $questionKeys = QuestionnaireQuestion::where('type', 'male')->pluck('question_key')->toArray();
        $filteredProfileFields = $this->getFilteredProfileFields($questionKeys);
        $missingQuestionKeys = $completion['missing_question_keys'] ?? [];
        $missingProfileFields = $completion['missing_profile_fields'] ?? [];
        $completionPercent = (float) ($completion['percentage'] ?? 0);
        $questionnaireCompletionPercent = (float) ($completion['questionnaire_percentage'] ?? $completionPercent);
        $profileExtrasCompletionPercent = (float) ($completion['profile_percentage'] ?? 0);
        $questionnaireFilled = (int) ($completion['questionnaire_filled'] ?? 0);
        $questionnaireTotal = (int) ($completion['questionnaire_total'] ?? 0);
        $profileExtrasFilled = (int) ($completion['profile_filled'] ?? 0);
        $profileExtrasTotal = (int) ($completion['profile_total'] ?? 0);
        $missingQuestionItems = $completion['missing_question_items'] ?? [];
        $missingProfileItems = $completion['missing_profile_items'] ?? [];

        if (trim((string) $user->phone) === '') {
            $missingProfileFields[] = 'phone';
        }

        $missingProfileFields = array_values(array_unique($missingProfileFields));
        $sleepState = $this->normalizeSleepValue($profile->sleep_problems ?? '');

        return view('male.edit', compact(
            'user',
            'profile',
            'userAnswers',
            'completionPercent',
            'questionnaireCompletionPercent',
            'profileExtrasCompletionPercent',
            'questionnaireFilled',
            'questionnaireTotal',
            'profileExtrasFilled',
            'profileExtrasTotal',
            'filteredProfileFields',
            'questions',
            'onlyMissing',
            'missingQuestionKeys',
            'missingProfileFields',
            'sleepState',
            'missingQuestionItems',
            'missingProfileItems'
        ));
    }
}
