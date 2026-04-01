<?php

namespace App\Services;

use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireQuestion;
use App\Models\User;

class ProfileCompletionService
{
    public function __construct(
        protected QuestionnaireSchemaService $schema
    ) {
    }

    public function percentageForUser(User $user): float
    {
        return (float) ($this->calculateForUser($user)['percentage'] ?? 0);
    }

    public function calculate(User $user): float
    {
        return $this->percentageForUser($user);
    }

    public function calculateForUser(User $user): array
    {
        $type = in_array($user->type ?? $user->role, ['male', 'female'], true)
            ? ($user->type ?? $user->role)
            : 'male';

        $visibleQuestions = $this->getVisibleQuestions($user);
        $questionAnswers = $this->getAnswerMap($user);
        $answeredKeys = $this->getAnsweredQuestionKeys($user);

        $requiredQuestionKeys = $visibleQuestions
            ->filter(fn ($q) => (int) ($q->is_required ?? 1) === 1)
            ->map(fn ($q) => $this->schema->canonicalKey((string) ($q->question_key ?? '')))
            ->filter(fn ($key) => $key !== '' && in_array($key, $this->schema->allowedSurveyKeysForType($type), true))
            ->unique()
            ->values()
            ->all();

        $filledQuestionKeys = [];
        $missingQuestionKeys = [];

        foreach ($requiredQuestionKeys as $key) {
            if (in_array($key, $answeredKeys, true) || $this->schema->hasMeaningfulAnswer($questionAnswers[$key] ?? null)) {
                $filledQuestionKeys[] = $key;
            } else {
                $missingQuestionKeys[] = $key;
            }
        }

        $profile = $user->profile;
        $profileFields = $this->getVisibleProfileFields($user);
        $requiredProfileFields = array_values(array_unique(array_keys($profileFields)));
        $filledProfileFields = [];
        $missingProfileFields = [];

        foreach ($requiredProfileFields as $field) {
            $value = match ($field) {
                'phone' => $user->phone,
                'full_name' => $profile?->full_name ?: $user->name,
                default => $profile?->{$field} ?? null,
            };

            if ($this->schema->hasMeaningfulAnswer($value)) {
                $filledProfileFields[] = $field;
            } else {
                $missingProfileFields[] = $field;
            }
        }

        $questionnaireTotal = count($requiredQuestionKeys);
        $questionnaireFilled = count($filledQuestionKeys);
        $profileTotal = count($requiredProfileFields);
        $profileFilled = count($filledProfileFields);
        $overallTotal = $questionnaireTotal + $profileTotal;
        $overallFilled = $questionnaireFilled + $profileFilled;

        $questionnairePercentage = $questionnaireTotal > 0 ? round(($questionnaireFilled / $questionnaireTotal) * 100, 2) : 100.0;
        $profilePercentage = $profileTotal > 0 ? round(($profileFilled / $profileTotal) * 100, 2) : 100.0;
        $overallPercentage = $overallTotal > 0 ? round(($overallFilled / $overallTotal) * 100, 2) : 100.0;

        return [
            'percentage' => $overallPercentage,
            'overall_percentage' => $overallPercentage,
            'questionnaire_percentage' => $questionnairePercentage,
            'profile_percentage' => $profilePercentage,
            'filled' => $overallFilled,
            'total' => $overallTotal,
            'questionnaire_filled' => $questionnaireFilled,
            'questionnaire_total' => $questionnaireTotal,
            'profile_filled' => $profileFilled,
            'profile_total' => $profileTotal,
            'required_question_keys' => $requiredQuestionKeys,
            'filled_question_keys' => $filledQuestionKeys,
            'missing_question_keys' => $missingQuestionKeys,
            'required_profile_fields' => $requiredProfileFields,
            'filled_profile_fields' => $filledProfileFields,
            'missing_profile_fields' => $missingProfileFields,
            'visible_questions' => $visibleQuestions,
            'visible_profile_fields' => $profileFields,
            'answer_map' => $questionAnswers,
        ];
    }

    public function getVisibleQuestions(User $user)
    {
        $type = in_array($user->type ?? $user->role, ['male', 'female'], true) ? ($user->type ?? $user->role) : 'male';
        $questions = QuestionnaireQuestion::query()
            ->where('type', $type)
            ->where('is_active', 1)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get()
            ->map(function ($question) {
                $options = $question->options ?? [];
                if (is_string($options)) {
                    $decoded = json_decode($options, true);
                    $options = is_array($decoded) ? $decoded : [];
                }
                $question->options = is_array($options) ? $options : [];
                return $question;
            });

        $answers = $this->getAnswerMap($user);

        return $questions->filter(function ($question) use ($answers, $type, $questions) {
            $key = $this->schema->canonicalKey((string) ($question->question_key ?? ''));
            return $this->schema->shouldDisplayQuestion($key, $type, $answers, $questions);
        })->values();
    }

    public function getAnswerMap(User $user): array
    {
        $rows = QuestionnaireAnswer::query()->forUser($user->id)->orderByDesc('id')->get();
        $map = [];

        foreach ($rows as $row) {
            $questionKey = $this->schema->canonicalKey((string) ($row->question_key ?? ''));
            if ($questionKey === '' || array_key_exists($questionKey, $map)) {
                continue;
            }
            $map[$questionKey] = $this->schema->extractAnswerValueFromRecord($row, $questionKey);
        }

        return $map;
    }

    public function getVisibleProfileFields(User $user): array
    {
        $role = in_array($user->type ?? $user->role, ['male', 'female'], true) ? ($user->type ?? $user->role) : 'male';
        $all = $this->profileFieldsMap($role);
        $questionKeys = QuestionnaireQuestion::query()
            ->where('type', $role)
            ->pluck('question_key')
            ->map(fn ($key) => $this->schema->canonicalKey((string) $key))
            ->filter()
            ->toArray();

        foreach ($questionKeys as $questionKey) {
            if (array_key_exists($questionKey, $all)) {
                unset($all[$questionKey]);
            }
        }

        foreach ($this->removedProfileFields() as $field) {
            unset($all[$field]);
        }

        return $all;
    }

    private function getAnsweredQuestionKeys(User $user): array
    {
        return QuestionnaireAnswer::query()->forUser($user->id)->orderByDesc('id')->get()
            ->map(fn ($row) => $this->schema->canonicalKey((string) ($row->question_key ?? '')))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function profileFieldsMap(string $role): array
    {
        if ($role === 'female') {
            return [
                'full_name' => 'الاسم الكامل',
                'phone' => 'رقم الهاتف',
                'hair_type' => 'طبيعة الشعر',
                'health_details' => 'الحالة الصحية بالتفصيل',
                'sleep_problems' => 'هل لديك مشاكل بالنوم؟',
                'non_negotiables' => 'أمور غير قابلة للتنازل',
                'partner_preferences' => 'ما تبحثين عنه في الزوج',
                'parents_status' => 'حالة الوالدين',
                'personal_view' => 'كيف تصفين نفسك',
                'self_description' => 'عن نفسك',
            ];
        }

        return [
            'full_name' => 'الاسم الكامل',
            'phone' => 'رقم الهاتف',
            'hair_type' => 'طبيعة الشعر',
            'health_details' => 'الحالة الصحية بالتفصيل',
            'sleep_problems' => 'هل لديك مشاكل بالنوم؟',
            'parents_status' => 'حالة الوالدين',
            'non_negotiables' => 'أمور غير قابلة للتنازل',
            'personal_view' => 'كيف تصف نفسك',
            'self_description' => 'عن نفسك',
            'partner_preferences' => 'ما تبحث عنه في الزوجة',
        ];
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
}
