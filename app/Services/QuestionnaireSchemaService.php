<?php

namespace App\Services;

use App\Models\QuestionnaireQuestion;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class QuestionnaireSchemaService
{
    public function canonicalKey(?string $key): string
    {
        $key = trim(Str::lower((string) $key));

        $aliases = [
            'mobile' => 'q_phone',
            'telephone' => 'q_phone',
            'phone_number' => 'q_phone',
            'phone' => 'q_phone',
            'full_name' => 'q_full_name',
            'name' => 'q_full_name',
            'username' => 'q_full_name',
            'q_birth_date' => 'q_age',
            'birth_date' => 'q_age',
            'work_nature' => 'q_job_nature',
            'work_type' => 'q_job_nature',
            'job_type' => 'q_job_nature',
            'job_nature' => 'q_job_nature',
            'work_field' => 'q_job_nature',
            'job_field' => 'q_job_nature',
            'nature_of_work' => 'q_job_nature',
            'occupation_nature' => 'q_job_nature',
            'q_work_nature' => 'q_job_nature',
            'health_status' => 'q_health_status',
            'health_condition' => 'q_health_status',
            'health_state' => 'q_health_status',
            'q_health_condition' => 'q_health_status',
            'disease' => 'q_health',
            'diseases' => 'q_health',
            'q_disease' => 'q_health',
            'q_diseases' => 'q_health',
            'health_disease' => 'q_health',
            'q_health_disease' => 'q_health',
            'disease_status' => 'q_health',
            'veil' => 'q_veil',
            'hijab' => 'q_veil',
            'hijab_status' => 'q_veil',
            'ready_to_move' => 'q_ready_to_move',
            'relocation_acceptance' => 'q_ready_to_move',
            'accept_relocation' => 'q_ready_to_move',
            'q_accept_relocation' => 'q_ready_to_move',
            'ready_for_move' => 'q_ready_to_move',
            'q_origin' => 'q_asl',
            'origin' => 'q_asl',
            'asal' => 'q_asl',
            'tribal' => 'q_asl',
            'q_tribal' => 'q_asl',
            'qabily' => 'q_asl',
            'qabile' => 'q_asl',
            'qabili' => 'q_asl',
            'tribal_affiliation' => 'q_asl',
            'origin_open' => 'q_asl_open',
            'tribe_name' => 'q_asl_open',
            'origin_region' => 'q_origin_region',
            'region_origin' => 'q_origin_region',
            'parents' => 'parents_status',
            'parent_status' => 'parents_status',
            'parents_alive' => 'parents_status',
            'sleep_problem' => 'sleep_problems',
            'sleep_problems_text' => 'sleep_problems',
            'sleep_issue' => 'sleep_problems',
            'partner_preference' => 'partner_preferences',
            'preferences' => 'partner_preferences',
            'nonnegotiables' => 'non_negotiables',
            'marital_status' => 'q_marital_status',
            'children_count' => 'q_children_count',
        ];

        return $aliases[$key] ?? $key;
    }

    public function aliasesFor(string $key): array
    {
        $key = $this->canonicalKey($key);
        $aliases = [
            'q_phone' => ['q_phone', 'phone', 'mobile', 'telephone', 'phone_number'],
            'q_full_name' => ['q_full_name', 'name', 'full_name', 'username'],
            'q_age' => ['q_age', 'birth_date', 'q_birth_date'],
            'q_job_nature' => ['q_job_nature', 'q_work_nature', 'work_nature', 'work_type', 'job_type', 'job_nature', 'work_field', 'job_field', 'nature_of_work', 'occupation_nature'],
            'q_health_status' => ['q_health_status', 'health_status', 'health_condition', 'health_state', 'q_health_condition'],
            'q_health' => ['q_health', 'disease', 'diseases', 'q_disease', 'q_diseases', 'health_disease', 'q_health_disease', 'disease_status'],
            'q_veil' => ['q_veil', 'veil', 'hijab', 'hijab_status'],
            'q_ready_to_move' => ['q_ready_to_move', 'ready_to_move', 'relocation_acceptance', 'accept_relocation', 'q_accept_relocation', 'ready_for_move'],
            'q_asl' => ['q_asl', 'q_origin', 'origin', 'asal', 'tribal', 'q_tribal', 'qabily', 'qabile', 'qabili', 'tribal_affiliation'],
            'q_asl_open' => ['q_asl_open', 'origin_open', 'tribe_name'],
            'q_region' => ['q_region'],
            'q_origin_region' => ['q_origin_region', 'origin_region', 'region_origin'],
            'q_marital_status' => ['q_marital_status', 'marital_status'],
            'q_children_count' => ['q_children_count', 'children_count'],
            'parents_status' => ['parents_status', 'parents', 'parent_status', 'parents_alive'],
            'sleep_problems' => ['sleep_problems', 'sleep_problem', 'sleep_problems_text', 'sleep_issue'],
            'partner_preferences' => ['partner_preferences', 'partner_preference', 'preferences'],
            'non_negotiables' => ['non_negotiables', 'nonnegotiables'],
        ];
        return $aliases[$key] ?? [$key];
    }

    public function allowedSurveyKeysForType(string $type): array
    {
        $type = strtolower(trim($type));
        if ($type === 'female') {
            return [
                'q_full_name', 'q_age', 'q_nationality', 'q_region', 'q_city',
                'q_marital_status', 'q_children_count', 'q_ready_to_move',
                'q_education_level', 'q_job_nature', 'q_religion',
                'q_health_status', 'q_skin_color', 'q_height', 'q_weight', 'q_veil',
            ];
        }
        return [
            'q_full_name', 'q_age', 'q_nationality', 'q_region', 'q_city',
            'q_marital_status', 'q_children_count', 'q_education_level',
            'q_asl', 'q_job_nature', 'q_health', 'q_religion',
            'q_skin_color', 'q_height', 'q_weight',
        ];
    }

    public function normalizeStoredValue($value)
    {
        if (is_array($value)) {
            return array_values(array_filter(
                array_map(fn ($item) => is_string($item) ? trim($item) : $item, $value),
                fn ($item) => $item !== null && $item !== ''
            ));
        }
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter(
                array_map(fn ($item) => is_string($item) ? trim($item) : $item, $decoded),
                fn ($item) => $item !== null && $item !== ''
            ));
        }
        return $value;
    }

    public function hasMeaningfulAnswer($value): bool
    {
        if (is_array($value)) {
            return count(array_filter($value, fn ($item) => $this->hasMeaningfulAnswer($item))) > 0;
        }
        if ($value === null) {
            return false;
        }
        return trim((string) $value) !== '';
    }

    public function isSingleAnswer($value): bool
    {
        $value = is_array($value) ? ($value[0] ?? '') : (string) $value;
        return in_array($this->normalizeArabic($value), ['اعزب', 'عزباء', 'single'], true);
    }

    public function isQabiliAnswer($value): bool
    {
        $values = is_array($value) ? $value : [$value];
        foreach ($values as $candidate) {
            if (in_array($this->normalizeArabic((string) $candidate), ['قبيلي', 'قبلي', 'قبيلى', 'قبلى', 'tribal', 'qabili', 'qabily', 'tribal_affiliation'], true)) {
                return true;
            }
        }
        return false;
    }

    public function userTypeMatchesQuestion(string $questionKey, string $userType): bool
    {
        return in_array($this->canonicalKey($questionKey), $this->allowedSurveyKeysForType($userType), true)
            || in_array($this->canonicalKey($questionKey), ['q_asl_open', 'q_origin_region'], true);
    }

    public function shouldDisplayQuestion(string $questionKey, string $userType, array $answersByKey, ?Collection $questions = null): bool
    {
        $key = $this->canonicalKey($questionKey);
        if (!$this->userTypeMatchesQuestion($key, $userType)) {
            return false;
        }
        if ($key === 'q_children_count') {
            return !$this->isSingleAnswer($answersByKey['q_marital_status'] ?? null);
        }
        if (in_array($key, ['q_asl_open', 'q_origin_region'], true)) {
            return false;
        }
        return true;
    }

    public function answerColumnsForKey(string $questionKey): array
    {
        $key = $this->canonicalKey($questionKey);
        return match ($key) {
            'q_asl_open' => ['open_answer', 'answer'],
            'q_origin_region' => ['origin_region', 'answer'],
            'q_health' => ['health_disease', 'answer', 'open_answer'],
            'q_job_nature', 'q_city', 'q_education_level', 'q_religion', 'q_skin_color', 'q_veil' => ['answer', 'open_answer'],
            default => ['answer', 'open_answer'],
        };
    }

    private function isOtherAnswer($value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if ($this->isOtherAnswer($item)) {
                    return true;
                }
            }
            return false;
        }

        $normalized = $this->normalizeArabic((string) $value);
        return in_array($normalized, ['غير ذلك', 'اخري', 'اخرى', 'other'], true);
    }

    private function combineOtherWithOpenAnswer($answer, $openAnswer)
    {
        $answer = $this->normalizeStoredValue($answer);
        $openAnswer = $this->normalizeStoredValue($openAnswer);

        if (!$this->hasMeaningfulAnswer($answer) && $this->hasMeaningfulAnswer($openAnswer)) {
            return $openAnswer;
        }

        if (is_array($answer)) {
            $combined = [];
            foreach ($answer as $item) {
                if ($this->isOtherAnswer($item) && $this->hasMeaningfulAnswer($openAnswer)) {
                    $combined[] = 'غير ذلك: ' . (is_array($openAnswer) ? implode('، ', $openAnswer) : $openAnswer);
                } else {
                    $combined[] = $item;
                }
            }
            return $combined;
        }

        if ($this->isOtherAnswer($answer) && $this->hasMeaningfulAnswer($openAnswer)) {
            return 'غير ذلك: ' . (is_array($openAnswer) ? implode('، ', $openAnswer) : $openAnswer);
        }

        return $answer;
    }

    public function extractAnswerValueFromRecord($record, ?string $questionKey = null)
    {
        if (!$record) {
            return null;
        }

        $key = $this->canonicalKey((string) ($questionKey ?: ($record->question_key ?? $record->key ?? $record->slug ?? '')));

        if ($key === 'q_health') {
            $healthDisease = $this->normalizeStoredValue($record->health_disease ?? null);
            $answer = $this->normalizeStoredValue($record->answer ?? null);
            $openAnswer = $this->normalizeStoredValue($record->open_answer ?? null);

            if ($this->hasMeaningfulAnswer($healthDisease)) {
                $base = is_array($healthDisease) ? $healthDisease : [$healthDisease];
                if ($this->hasMeaningfulAnswer($openAnswer)) {
                    $base[] = 'غير ذلك: ' . (is_array($openAnswer) ? implode('، ', $openAnswer) : $openAnswer);
                }
                return array_values(array_filter($base, fn ($item) => $this->hasMeaningfulAnswer($item)));
            }

            return $this->combineOtherWithOpenAnswer($answer, $openAnswer);
        }

        $answer = $this->normalizeStoredValue($record->answer ?? null);
        $openAnswer = $this->normalizeStoredValue($record->open_answer ?? null);
        $originRegion = $this->normalizeStoredValue($record->origin_region ?? null);

        if ($key === 'q_asl_open') {
            return $this->hasMeaningfulAnswer($openAnswer) ? $openAnswer : $answer;
        }

        if ($key === 'q_origin_region') {
            return $this->hasMeaningfulAnswer($originRegion) ? $originRegion : $answer;
        }

        $combined = $this->combineOtherWithOpenAnswer($answer, $openAnswer);
        if ($this->hasMeaningfulAnswer($combined)) {
            return $combined;
        }

        foreach ($this->answerColumnsForKey($key) as $column) {
            if (isset($record->{$column})) {
                $value = $this->normalizeStoredValue($record->{$column});
                if ($this->hasMeaningfulAnswer($value)) {
                    return $value;
                }
            }
        }

        return null;
    }

    public function answerPayloadFromRecord($record, ?string $questionKey = null): array
    {
        $key = $this->canonicalKey((string) ($questionKey ?: ($record->question_key ?? $record->key ?? $record->slug ?? '')));
        $resolved = $this->extractAnswerValueFromRecord($record, $key);
        return ['key' => $key, 'answer' => $resolved, 'resolved' => $resolved];
    }

    public function normalizeArabic(string $value): string
    {
        $value = trim(mb_strtolower($value, 'UTF-8'));
        $replace = ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ة' => 'ه', 'ى' => 'ي', 'ؤ' => 'و', 'ئ' => 'ي'];
        $value = strtr($value, $replace);
        return preg_replace('/\s+/u', ' ', $value);
    }

    public function loadQuestionsForType(string $type): Collection
    {
        return QuestionnaireQuestion::query()->where('type', $type)->where('is_active', 1)->orderBy('order_index')->orderBy('id')->get();
    }
}
