@extends('layouts.admin')

@section('title', 'تعديل المستخدم')

@section('content')
<style>
    .am-lock-page{max-width:1180px;margin:0 auto}
    .am-lock-shell{background:rgba(255,255,255,.76);border:1px solid rgba(255,255,255,.65);border-radius:28px;box-shadow:0 28px 80px rgba(15,23,42,.12);backdrop-filter:blur(12px);padding:24px}
    .am-lock-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .am-lock-title{margin:0;color:#0f172a;font-size:1.65rem;font-weight:950}
    .am-lock-sub{margin:8px 0 0;color:#64748b;font-weight:700;line-height:1.8}
    .am-lock-back{min-height:46px;padding:0 16px;border-radius:15px;display:inline-flex;align-items:center;gap:8px;text-decoration:none;font-weight:900;background:#fff;color:var(--brand-green-dark);border:1px solid rgba(90,147,107,.2)}
    .am-lock-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}
    .am-lock-card{background:linear-gradient(180deg,rgba(255,255,255,.96),rgba(248,250,252,.92));border:1px solid rgba(15,23,42,.08);border-radius:20px;padding:16px;box-shadow:0 16px 36px rgba(15,23,42,.08)}
    .am-lock-card-label{color:#64748b;font-size:.84rem;font-weight:800;margin-bottom:8px}
    .am-lock-card-value{color:#0f172a;font-size:1rem;font-weight:950;line-height:1.7;word-break:break-word}
    .am-pill{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:rgba(34,197,94,.10);border:1px solid rgba(34,197,94,.20);color:#166534;font-weight:950}
    .am-alert{border-radius:16px;padding:14px 16px;margin-bottom:18px;font-weight:800}
    .am-ok{background:rgba(34,197,94,.10);border:1px solid rgba(34,197,94,.22);color:#166534}
    .am-bad{background:rgba(239,68,68,.10);border:1px solid rgba(239,68,68,.22);color:#991b1b}
    .am-section{background:rgba(255,255,255,.82);border:1px solid rgba(255,255,255,.55);border-radius:24px;box-shadow:0 20px 48px rgba(15,23,42,.10);overflow:hidden;margin-bottom:20px}
    .am-section-head{padding:16px 18px;border-bottom:1px solid rgba(15,23,42,.08);background:linear-gradient(180deg,rgba(90,147,107,.10),rgba(90,147,107,.04));display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
    .am-section-title{margin:0;color:#0f172a;font-size:1.06rem;font-weight:950;display:flex;align-items:center;gap:10px}
    .am-section-note{color:#64748b;font-size:.88rem;font-weight:700}
    .am-section-body{padding:18px}
    .am-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:16px}
    .am-field{grid-column:span 6;background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(248,250,252,.92));border:1px solid rgba(15,23,42,.08);border-radius:20px;padding:16px}
    .am-field.full{grid-column:1/-1}
    .am-label{display:flex;justify-content:space-between;align-items:center;gap:10px;margin:0 0 10px;color:#0f172a;font-weight:900;font-size:.95rem}
    .am-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:rgba(90,147,107,.10);color:#166534;border:1px solid rgba(90,147,107,.16);font-size:.78rem;font-weight:900}
    .am-input,.am-select,.am-textarea{width:100%;border:1px solid rgba(15,23,42,.10);background:#fff;color:#0f172a;border-radius:16px;padding:13px 14px;font-size:1rem;outline:none}
    .am-textarea{min-height:120px;resize:vertical}
    .am-display{width:100%;min-height:52px;border:1px dashed rgba(15,23,42,.12);background:rgba(148,163,184,.08);border-radius:16px;padding:13px 14px;color:#0f172a;font-weight:800;line-height:1.9;display:flex;align-items:center}
    .am-help{color:#64748b;font-size:.86rem;font-weight:700;margin-top:8px;line-height:1.8}
    .am-error{color:#b91c1c;font-size:.85rem;font-weight:800;margin-top:8px}
    .am-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .am-check{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:16px;border:1px solid rgba(15,23,42,.08);background:#fff;font-weight:800}
    .am-actions{display:flex;gap:10px;justify-content:flex-start;flex-wrap:wrap}
    .am-btn{min-height:46px;padding:0 18px;border:none;border-radius:14px;font-weight:900;display:inline-flex;align-items:center;gap:8px;text-decoration:none}
    .am-btn-primary{background:linear-gradient(135deg,var(--brand-green),var(--accent-green));color:#fff}
    .am-btn-light{background:#fff;color:var(--brand-green-dark);border:1px solid rgba(90,147,107,.18)}
    @media (max-width:992px){.am-lock-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.am-field{grid-column:1/-1}.am-options{grid-template-columns:1fr}}
    @media (max-width:640px){.am-lock-shell{padding:16px}.am-lock-summary{grid-template-columns:1fr}}
</style>

@php
    $rawProfileCompletion = (float) ($profileCompletion ?? 0);
    if ($rawProfileCompletion < 0) $rawProfileCompletion = 0;
    if ($rawProfileCompletion > 100) $rawProfileCompletion = 100;

    $questionnaireCompletionPercent = (float) ($questionnaireCompletionPercent ?? $rawProfileCompletion);
    if ($questionnaireCompletionPercent < 0) $questionnaireCompletionPercent = 0;
    if ($questionnaireCompletionPercent > 100) $questionnaireCompletionPercent = 100;

    $profileExtrasCompletionPercent = (float) ($profileExtrasCompletionPercent ?? 0);
    if ($profileExtrasCompletionPercent < 0) $profileExtrasCompletionPercent = 0;
    if ($profileExtrasCompletionPercent > 100) $profileExtrasCompletionPercent = 100;

    $userType = strtolower((string) ($type ?? $user->type ?? $user->role ?? 'male'));
    if (!in_array($userType, ['male', 'female'], true)) {
        $userType = 'male';
    }

    $roleLabel = match($userType) {
        'male' => 'عريس',
        'female' => 'عروسة',
        default => 'مستخدم',
    };

    $allowedSurveyKeys = $userType === 'female'
        ? [
            'q_full_name', 'q_age', 'q_nationality', 'q_region', 'q_city',
            'q_marital_status', 'q_children_count', 'q_education_level',
            'q_job_nature', 'q_health_status', 'q_religion',
            'q_skin_color', 'q_height', 'q_weight', 'q_veil', 'q_ready_to_move',
        ]
        : [
            'q_full_name', 'q_age', 'q_nationality', 'q_region', 'q_city',
            'q_marital_status', 'q_children_count', 'q_education_level',
            'q_asl', 'q_job_nature', 'q_health', 'q_religion',
            'q_skin_color', 'q_height', 'q_weight',
        ];

    $sleepOptions = ['لا يوجد', 'الشخير', 'المشي أثناء النوم', 'الكلام أثناء النوم', 'غير ذلك'];
    $parentsOptions = ['كلا الوالدين على قيد الحياة', 'أحد الوالدين متوفى', 'كلا الوالدين متوفيان'];

    $surveyAnswers = $surveyAnswers ?? collect();
    $surveyQuestions = $surveyQuestions ?? collect();

    $normalizeKey = function ($key) {
        $key = \Illuminate\Support\Str::lower(trim((string) $key));

        $aliases = [
            'mobile' => 'phone',
            'telephone' => 'phone',
            'phone_number' => 'phone',
            'full_name' => 'name',
            'username' => 'name',

            'parents' => 'parents_status',
            'parent_status' => 'parents_status',
            'parents_alive' => 'parents_status',

            'sleep_problem' => 'sleep_problems',
            'sleep_problems_text' => 'sleep_problems',
            'sleep_issue' => 'sleep_problems',

            'tribal' => 'q_asl',
            'q_tribal' => 'q_asl',
            'qabily' => 'q_asl',
            'qabile' => 'q_asl',
            'qabili' => 'q_asl',
            'origin' => 'q_asl',
            'q_origin' => 'q_asl',
            'asal' => 'q_asl',

            'origin_open' => 'q_asl_open',
            'tribe_name' => 'q_asl_open',

            'origin_region' => 'q_origin_region',
            'region_origin' => 'q_origin_region',

            'work_nature' => 'q_job_nature',
            'work_type' => 'q_job_nature',
            'job_type' => 'q_job_nature',
            'work_field' => 'q_job_nature',
            'job_field' => 'q_job_nature',
            'nature_of_work' => 'q_job_nature',
            'job_nature' => 'q_job_nature',
            'occupation_nature' => 'q_job_nature',
            'q_work_nature' => 'q_job_nature',

            'health_state' => 'q_health_status',
            'health_status' => 'q_health_status',
            'health_condition' => 'q_health_status',

            'diseases' => 'q_health',
            'disease' => 'q_health',
            'disease_status' => 'q_health',
            'q_diseases' => 'q_health',
            'q_disease' => 'q_health',
            'health_disease' => 'q_health',
            'q_health_disease' => 'q_health',

            'ready_to_move' => 'q_ready_to_move',
            'relocation_acceptance' => 'q_ready_to_move',
            'accept_relocation' => 'q_ready_to_move',
            'q_accept_relocation' => 'q_ready_to_move',
            'ready_for_move' => 'q_ready_to_move',

            'veil' => 'q_veil',
            'hijab_status' => 'q_veil',
            'marital_status' => 'q_marital_status',
            'children_count' => 'q_children_count',

            'partner_preference' => 'partner_preferences',
            'preferences' => 'partner_preferences',
            'nonnegotiables' => 'non_negotiables',
        ];

        return $aliases[$key] ?? $key;
    };

    $answerAliases = function ($key) {
        $map = [
            'phone' => ['phone', 'mobile', 'telephone', 'phone_number'],
            'name' => ['name', 'full_name', 'username'],
            'parents_status' => ['parents_status', 'parent_status', 'parents', 'parents_alive'],
            'sleep_problems' => ['sleep_problems', 'sleep_problem', 'sleep_problems_text', 'sleep_issue'],

            'q_asl' => ['q_asl', 'origin', 'q_origin', 'asal', 'tribal_affiliation', 'tribal', 'q_tribal', 'qabily', 'qabile', 'qabili'],
            'q_asl_open' => ['q_asl_open', 'origin_open', 'tribe_name'],
            'q_region' => ['q_region'],
            'q_origin_region' => ['q_origin_region', 'origin_region', 'region_origin'],

            'q_job_nature' => ['q_job_nature', 'work_nature', 'work_type', 'job_type', 'work_field', 'job_field', 'nature_of_work', 'job_nature', 'occupation_nature', 'q_work_nature'],

            'q_health_status' => ['q_health_status', 'health_state', 'health_status', 'health_condition'],
            'q_health' => ['q_health', 'diseases', 'disease', 'disease_status', 'q_diseases', 'q_disease', 'health_disease', 'q_health_disease'],

            'q_ready_to_move' => ['q_ready_to_move', 'ready_to_move', 'relocation_acceptance', 'accept_relocation', 'q_accept_relocation', 'ready_for_move'],
            'q_veil' => ['q_veil', 'veil', 'hijab_status'],
            'q_marital_status' => ['q_marital_status', 'marital_status'],
            'q_children_count' => ['q_children_count', 'children_count'],

            'partner_preferences' => ['partner_preferences', 'partner_preference', 'preferences'],
            'non_negotiables' => ['non_negotiables', 'nonnegotiables'],
        ];

        return $map[$key] ?? [$key];
    };

    $normalizeAnswer = function ($raw) {
        if ($raw === null) return ['text' => '—', 'array' => []];

        if (is_object($raw) && isset($raw->answer)) {
            $raw = $raw->answer;
        }

        if (is_array($raw)) {
            $vals = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $raw), fn ($v) => $v !== ''));
            return ['text' => count($vals) ? implode('، ', $vals) : '—', 'array' => $vals];
        }

        $raw = trim((string) $raw);
        if ($raw === '' || $raw === '[]' || $raw === 'null') return ['text' => '—', 'array' => []];

        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $vals = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $decoded), fn ($v) => $v !== ''));
            return ['text' => count($vals) ? implode('، ', $vals) : '—', 'array' => $vals];
        }

        return ['text' => $raw, 'array' => [$raw]];
    };


    $normalizeDisplayArabic = function ($value) {
        return preg_replace('/\s+/u', ' ', strtr(mb_strtolower(trim((string) $value), 'UTF-8'), [
            'أ' => 'ا',
            'إ' => 'ا',
            'آ' => 'ا',
            'ة' => 'ه',
            'ى' => 'ي',
            'ؤ' => 'و',
            'ئ' => 'ي',
        ]));
    };

    $splitOtherAnswer = function ($item) use ($normalizeDisplayArabic) {
        $value = trim((string) $item);
        if ($value === '') {
            return [false, ''];
        }

        $normalized = $normalizeDisplayArabic($value);
        if (preg_match('/^غير\s*ذلك\s*[:：-]\s*(.+)$/u', $value, $matches)) {
            return [true, trim((string) ($matches[1] ?? ''))];
        }

        if ($normalized === 'غير ذلك') {
            return [true, ''];
        }

        return [false, ''];
    };

    $resolveOtherDisplay = function ($currentArray, $currentText, $optionPairs, $record = null) use ($normalizeDisplayArabic, $splitOtherAnswer) {
    $optionLabels = [];
    foreach ((array) $optionPairs as $option) {
        $label = trim((string) ($option['label'] ?? $option['value'] ?? ''));
        $value = trim((string) ($option['value'] ?? $option['label'] ?? ''));

        if ($label !== '') {
            $optionLabels[$normalizeDisplayArabic($label)] = $label;
        }

        if ($value !== '') {
            $optionLabels[$normalizeDisplayArabic($value)] = $label !== '' ? $label : $value;
        }
    }

    $hasOtherOption = array_key_exists($normalizeDisplayArabic('غير ذلك'), $optionLabels);
    if (!$hasOtherOption) {
        return [
            'display_text' => $currentText,
            'other_text' => null,
            'has_other' => false,
        ];
    }

    $items = is_array($currentArray) && count($currentArray) > 0
        ? $currentArray
        : (($currentText !== '—' && trim((string) $currentText) !== '') ? [$currentText] : []);

    $displayItems = [];
    $otherItems = [];

    foreach ($items as $item) {
        $item = trim((string) $item);
        if ($item === '') {
            continue;
        }

        [$isExplicitOther, $explicitOtherText] = $splitOtherAnswer($item);
        if ($isExplicitOther) {
            $displayItems[] = 'غير ذلك';
            if ($explicitOtherText !== '') {
                $otherItems[] = $explicitOtherText;
            }
            continue;
        }

        $normalizedItem = $normalizeDisplayArabic($item);
        if (array_key_exists($normalizedItem, $optionLabels)) {
            $displayItems[] = $optionLabels[$normalizedItem];
            continue;
        }

        $displayItems[] = 'غير ذلك';
        $otherItems[] = $item;
    }

    $displayItems = array_values(array_unique(array_filter($displayItems, fn ($value) => trim((string) $value) !== '')));
    $otherItems = array_values(array_unique(array_filter($otherItems, fn ($value) => trim((string) $value) !== '')));

    if (is_object($record)) {
        $openAnswer = $record->open_answer ?? $record->other_answer ?? null;

        if (is_array($openAnswer)) {
            $openAnswer = implode('، ', array_values(array_filter(array_map(fn ($v) => trim((string) $v), $openAnswer), fn ($v) => $v !== '')));
        }

        $openAnswer = trim((string) $openAnswer);

        if ($openAnswer !== '' && !in_array($openAnswer, ['—', 'غير ذلك'], true)) {
            $normalizedOpen = $normalizeDisplayArabic($openAnswer);

            // أهم إصلاح:
            // لو open_answer نفسه يساوي option معروف، اعرضه كإجابة عادية بدل "غير ذلك"
            if (array_key_exists($normalizedOpen, $optionLabels)) {
                $displayItems = array_values(array_filter($displayItems, fn ($item) => $normalizeDisplayArabic($item) !== $normalizeDisplayArabic('غير ذلك')));
                $displayItems[] = $optionLabels[$normalizedOpen];
                $displayItems = array_values(array_unique($displayItems));
                $otherItems = [];
            } else {
                if (in_array('غير ذلك', $displayItems, true) && count($otherItems) === 0) {
                    $otherItems[] = $openAnswer;
                }
            }
        }
    }

    return [
        'display_text' => count($displayItems) > 0 ? implode('، ', $displayItems) : $currentText,
        'other_text' => count($otherItems) > 0 ? implode('، ', $otherItems) : null,
        'has_other' => count($otherItems) > 0,
    ];
};

$getSurveyAnswerRecord = function ($key) use ($surveyAnswers, $answerAliases, $normalizeKey, $normalizeAnswer) {
    $key = $normalizeKey($key);

    foreach ($answerAliases($key) as $alias) {
        $alias = $normalizeKey($alias);

        if ($surveyAnswers->has($alias)) {
            return $surveyAnswers->get($alias);
        }
    }

    if ($key === 'q_asl_open') {
        $aslRecord = $surveyAnswers->get('q_asl');
        $value = $aslRecord->open_answer ?? null;

        if ($normalizeAnswer($value)['text'] !== '—') {
            return (object) [
                'question_key' => 'q_asl_open',
                'answer' => $value,
                'resolved' => $value,
                'open_answer' => $value,
            ];
        }
    }

    if ($key === 'q_origin_region') {
        $aslRecord = $surveyAnswers->get('q_asl');
        $value = $aslRecord->origin_region ?? null;

        if ($normalizeAnswer($value)['text'] !== '—') {
            return (object) [
                'question_key' => 'q_origin_region',
                'answer' => $value,
                'resolved' => $value,
                'origin_region' => $value,
            ];
        }
    }

    if ($key === 'q_health') {
        $healthRecord = $surveyAnswers->get('q_health');

        if ($healthRecord) {
            $value = $healthRecord->resolved
                ?? $healthRecord->health_disease
                ?? $healthRecord->open_answer
                ?? $healthRecord->answer
                ?? null;

            return (object) [
                'question_key' => 'q_health',
                'answer' => $healthRecord->answer ?? $value,
                'resolved' => $value,
                'health_disease' => $healthRecord->health_disease ?? $healthRecord->answer ?? $value,
                'has_record' => (bool) ($healthRecord->has_record ?? true),
                'is_locked' => (bool) ($healthRecord->is_locked ?? true),
            ];
        }
    }

    return null;
};

    $getSurveyAnswerText = function ($key) use ($getSurveyAnswerRecord, $normalizeAnswer) {
        $record = $getSurveyAnswerRecord($key);
        if (!$record) {
            return '—';
        }

        $raw = $record->resolved ?? $record->answer ?? null;

        return $normalizeAnswer($raw)['text'];
    };

    $displayName = old('profile.full_name', $profile->full_name ?? $user->name ?? '');
    $displayPhone = old('phone', $user->phone ?? '');

    $parentsStored = old(
        'profile.parents_status',
        $profile->parents_status ?? ($getSurveyAnswerText('parents_status') !== '—' ? $getSurveyAnswerText('parents_status') : '')
    );

    $storedSleep = old(
        'sleep_problems_text',
        $profile->sleep_problems ?? ($getSurveyAnswerText('sleep_problems') !== '—' ? $getSurveyAnswerText('sleep_problems') : '')
    );

    $sleepParts = array_values(array_filter(array_map('trim', preg_split('/،|,/', (string) $storedSleep))));
    $sleepSelected = [];
    $sleepOther = '';

    foreach ($sleepParts as $part) {
        if (mb_strpos($part, 'غير ذلك:') === 0) {
            $sleepSelected[] = 'غير ذلك';
            $sleepOther = trim(mb_substr($part, mb_strlen('غير ذلك:')));
        } elseif ($part !== '') {
            $sleepSelected[] = $part;
        }
    }

    $maleOnlyKeys = ['q_asl', 'q_health', 'military_service', 'beard', 'prayer_in_mosque'];
    $femaleOnlyKeys = ['q_health_status', 'q_veil', 'q_ready_to_move', 'hijab', 'niqab', 'work_after_marriage'];

    $excludedQuestionKeys = [
        'name', 'phone', 'mobile', 'telephone', 'phone_number',
        'full_name', 'username',
        'email', 'q_email',
        'gender', 'sex', 'q_gender', 'q_sex',
        'birth_date', 'birth_date_gregorian', 'birth_date_hijri', 'q_birth_date',
        'parents_status', 'parents', 'parent_status', 'parents_alive',
        'sleep_problems', 'sleep_problem', 'sleep_problems_text', 'sleep_issue',
        'non_negotiables', 'nonnegotiables',
        'partner_preferences', 'partner_preference', 'preferences',
    ];

    $normalizeArabicText = function ($value) {
        $value = trim(mb_strtolower((string) $value, 'UTF-8'));
        $replace = ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ة' => 'ه', 'ى' => 'ي', 'ؤ' => 'و', 'ئ' => 'ي'];
        $value = strtr($value, $replace);
        return preg_replace('/\s+/u', ' ', $value);
    };

    $maritalStatusNorm = $normalizeArabicText($getSurveyAnswerText('q_marital_status'));
    $originNorm = $normalizeArabicText($getSurveyAnswerText('q_asl'));
    $isSingleStatus = in_array($maritalStatusNorm, ['اعزب', 'عزباء', 'single'], true);
    $isTribalOrigin = str_contains($originNorm, 'قب') || in_array($originNorm, array_map($normalizeArabicText, ['tribal', 'qabily', 'qabili', 'tribal_affiliation']), true);

    $shouldExcludeQuestion = function ($q) use ($excludedQuestionKeys, $normalizeKey, $maleOnlyKeys, $femaleOnlyKeys, $userType, $normalizeArabicText) {
        $key = $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));
        $label = $normalizeArabicText((string) ($q->text ?? $q->question ?? $q->label ?? ''));

        if ($key === '' || in_array($key, $excludedQuestionKeys, true)) {
            return true;
        }

        if (in_array($key, $maleOnlyKeys, true) && $userType !== 'male') {
            return true;
        }

        if (in_array($key, $femaleOnlyKeys, true) && $userType !== 'female') {
            return true;
        }

        $commonLabelNeedles = [
            'رقم الجوال', 'رقم الهاتف', 'الجوال', 'الهاتف',
            'البريد الالكتروني', 'الايميل',
        ];

        foreach ($commonLabelNeedles as $needle) {
            if (str_contains($label, $normalizeArabicText($needle))) {
                return true;
            }
        }

        if ($userType === 'female') {
            $femaleLabelNeedles = [
                'قبيلي', 'قبلي', 'القبيله', 'القبيلة',
                'اسم القبيله', 'اسم القبيلة',
                'المنطقه', 'المنطقة',
                'الاصل', 'الأصل',
                'هل تعاني من اي امراض اخري', 'هل تعاني من أي أمراض أخرى',
                'هل أنت محافظ على الصلوات في وقتها', 'هل انت محافظ على الصلوات في وقتها',
            ];

            foreach ($femaleLabelNeedles as $needle) {
                if (str_contains($label, $normalizeArabicText($needle))) {
                    return true;
                }
            }
        }

        if ($userType === 'male') {
            $maleLabelNeedles = [
                'الاستعداد للانتقال',
                'الحاله الصحيه', 'الحالة الصحية',
                'الحجاب', 'النقاب',
                'العمل بعد الزواج',
            ];

            foreach ($maleLabelNeedles as $needle) {
                if (str_contains($label, $normalizeArabicText($needle))) {
                    return true;
                }
            }
        }

        return false;
    };

    $shouldHideQuestionByState = function ($q) use ($normalizeKey, $isSingleStatus, $isTribalOrigin) {
        $key = $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));

        if (in_array($key, ['q_children_count', 'children_count'], true) && $isSingleStatus) {
            return true;
        }

        if (in_array($key, ['q_asl_open', 'q_origin_region'], true) && !$isTribalOrigin) {
            return true;
        }

        return false;
    };

    $surveyQuestionsList = collect($surveyQuestions)
        ->filter(function ($q) use ($shouldExcludeQuestion, $shouldHideQuestionByState, $normalizeKey, $allowedSurveyKeys) {
            $key = $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));
            if (!in_array($key, $allowedSurveyKeys, true)) {
                return false;
            }
            return !$shouldExcludeQuestion($q) && !$shouldHideQuestionByState($q);
        })
        ->unique(function ($q) use ($normalizeKey) {
            return $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));
        })
        ->values();

    $hasUnlockedQuestions = $surveyQuestionsList->contains(function ($q) use ($getSurveyAnswerRecord, $normalizeAnswer, $normalizeKey) {
        $key = $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));
        $record = $getSurveyAnswerRecord($key);
        $normalized = $normalizeAnswer(optional($record)->resolved ?? optional($record)->answer);
        $hasStoredRecord = (bool) data_get($record, 'has_record', false);

        return !($hasStoredRecord || count($normalized['array']) > 0 || ($normalized['text'] !== '—' && trim($normalized['text']) !== ''));
    });

    $basicProfileComplete = filled($displayPhone) && filled($displayName);
    $displayProfileCompletion = $rawProfileCompletion;
@endphp

<div class="am-lock-page">
    <div class="am-lock-shell">
        <div class="am-lock-header">
            <div>
                <h1 class="am-lock-title">تعديل بيانات: {{ $user->name ?: 'بدون اسم' }}</h1>
                <p class="am-lock-sub">الاستبيان السابق مقفول للعرض فقط. لن يتم فتح أي سؤال إلا إذا كان جديدًا أو لم تتم الإجابة عليه من قبل.</p>
            </div>
            <a href="{{ route('admin.account.supervised.users') }}" class="am-lock-back">
                <i class="fa-solid fa-arrow-right"></i>
                <span>رجوع</span>
            </a>
        </div>

        <div class="am-lock-summary">
            <div class="am-lock-card">
                <div class="am-lock-card-label">اسم المستخدم</div>
                <div class="am-lock-card-value">{{ $displayName ?: '—' }}</div>
            </div>

            <div class="am-lock-card">
                <div class="am-lock-card-label">نوع الحساب</div>
                <div class="am-lock-card-value">{{ $roleLabel }}</div>
            </div>

            <div class="am-lock-card">
                <div class="am-lock-card-label">رقم الهاتف</div>
                <div class="am-lock-card-value" dir="ltr">{{ $displayPhone ?: '—' }}</div>
            </div>

            <div class="am-lock-card">
                <div class="am-lock-card-label">نسبة اكتمال الملف</div>
                <div class="am-lock-card-value">
                    <span class="am-pill">
                        <i class="fa-solid fa-chart-pie"></i>
                        {{ rtrim(rtrim(number_format($displayProfileCompletion, 2, '.', ''), '0'), '.') }}%
                    </span>
                </div>
            </div>

            <div class="am-lock-card">
                <div class="am-lock-card-label">اكتمال الاستبيان</div>
                <div class="am-lock-card-value">{{ rtrim(rtrim(number_format($questionnaireCompletionPercent, 2, '.', ''), '0'), '.') }}%</div>
            </div>

            <div class="am-lock-card">
                <div class="am-lock-card-label">اكتمال البيانات الإضافية</div>
                <div class="am-lock-card-value">{{ rtrim(rtrim(number_format($profileExtrasCompletionPercent, 2, '.', ''), '0'), '.') }}%</div>
            </div>
        </div>

        @if(session('success'))
            <div class="am-alert am-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="am-alert am-bad">
                <div style="font-weight:900;margin-bottom:8px;">حدثت أخطاء</div>
                <ul style="margin:0;padding-right:18px;">
                    @foreach ($errors->all() as $error)
                        <li style="margin-bottom:6px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.account_manager.users.update', $user->id) }}" id="amUserEditForm">
            @csrf
            @method('PUT')

            <section class="am-section">
                <div class="am-section-head">
                    <h2 class="am-section-title">
                        <i class="fa-solid fa-id-card"></i>
                        <span>الملف الشخصي</span>
                    </h2>
                    <div class="am-section-note">يمكن تعديل بيانات الملف الشخصي الأساسية فقط</div>
                </div>

                <div class="am-section-body">
                    <div class="am-grid">
                        <div class="am-field">
                            <label class="am-label" for="phone">
                                <span>رقم الهاتف</span>
                                <span class="am-badge">إجباري</span>
                            </label>
                            <input id="phone" type="text" name="phone" value="{{ $displayPhone }}" class="am-input" dir="ltr">
                            @error('phone')<div class="am-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="am-field">
                            <label class="am-label" for="full_name">
                                <span>الاسم الكامل</span>
                                <span class="am-badge">إجباري</span>
                            </label>
                            <input id="full_name" type="text" name="profile[full_name]" value="{{ $displayName }}" class="am-input">
                            @error('profile.full_name')<div class="am-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="am-field">
                            <label class="am-label" for="parents_status">
                                <span>حالة الوالدين</span>
                                <span class="am-badge">اختياري</span>
                            </label>
                            <select id="parents_status" name="profile[parents_status]" class="am-select">
                                <option value="">اختر</option>
                                @foreach($parentsOptions as $opt)
                                    <option value="{{ $opt }}" {{ $parentsStored == $opt ? 'selected' : '' }}>
                                        {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="am-field full">
                            <label class="am-label">
                                <span>مشاكل النوم</span>
                                <span class="am-badge">اختياري</span>
                            </label>

                            <div class="am-options">
                                @foreach($sleepOptions as $opt)
                                    <label class="am-check" for="sleep_{{ $loop->index }}">
                                        <span>{{ $opt }}</span>
                                        <input
                                            id="sleep_{{ $loop->index }}"
                                            type="checkbox"
                                            name="sleep_problems[]"
                                            value="{{ $opt }}"
                                            {{ in_array($opt, $sleepSelected, true) ? 'checked' : '' }}
                                            data-sleep-option="1"
                                        >
                                    </label>
                                @endforeach
                            </div>

                            <input
                                type="text"
                                name="sleep_other"
                                id="sleep_other_wrap"
                                class="am-input"
                                placeholder="اكتب المشكلة الأخرى..."
                                value="{{ old('sleep_other', $sleepOther) }}"
                                style="margin-top:12px;display:none;"
                            >
                        </div>

                        <div class="am-field full">
                            <label class="am-label" for="non_negotiables">
                                <span>أمور غير قابلة للتنازل</span>
                                <span class="am-badge">اختياري</span>
                            </label>
                            <textarea id="non_negotiables" name="profile[non_negotiables]" class="am-textarea">{{ old('profile.non_negotiables', data_get($profile, 'non_negotiables', $getSurveyAnswerText('non_negotiables') !== '—' ? $getSurveyAnswerText('non_negotiables') : '')) }}</textarea>
                        </div>

                        <div class="am-field full">
                            <label class="am-label" for="partner_preferences">
                                <span>ما يبحث عنه في الشريك</span>
                                <span class="am-badge">اختياري</span>
                            </label>
                            <textarea id="partner_preferences" name="profile[partner_preferences]" class="am-textarea">{{ old('profile.partner_preferences', data_get($profile, 'partner_preferences', $getSurveyAnswerText('partner_preferences') !== '—' ? $getSurveyAnswerText('partner_preferences') : '')) }}</textarea>
                        </div>
                    </div>
                </div>
            </section>

            <section class="am-section">
                <div class="am-section-head">
                    <h2 class="am-section-title">
                        <i class="fa-solid fa-list-check"></i>
                        <span>الاستبيان</span>
                    </h2>
                    <div class="am-section-note">الإجابات السابقة مقفولة — وتم إخفاء الحقول المكررة والحقول غير المناسبة لنوع الحساب، فقط الأسئلة الجديدة أو غير المجاب عنها ستظهر مفتوحة</div>
                </div>

                <div class="am-section-body">
                    <div class="am-grid">
                        @forelse($surveyQuestionsList as $q)
                            @php
                                $key = $normalizeKey((string) ($q->question_key ?? $q->key ?? ''));
                                $answerRecord = $getSurveyAnswerRecord($key);
                                $resolvedValue = optional($answerRecord)->resolved ?? optional($answerRecord)->answer;

                                $normalized = $normalizeAnswer($resolvedValue);
                                $currentText = $normalized['text'];
                                $currentArray = $normalized['array'];
                                if (count($currentArray) === 0 && is_array(data_get($answerRecord, 'health_disease'))) {
                                    $currentArray = data_get($answerRecord, 'health_disease');
                                }
                                $hasStoredRecord = (bool) data_get($answerRecord, 'has_record', false);
                                $isLocked = $hasStoredRecord || count($currentArray) > 0 || ($currentText !== '—' && trim($currentText) !== '');
                                if ($key === 'q_health' && $isLocked && count($currentArray) === 0 && ($currentText === '—' || trim($currentText) === '')) {
                                    $currentText = 'لا يوجد';
                                }

                                $options = is_array($q->options ?? null) ? $q->options : [];
                                $optionPairs = [];

                                foreach ($options as $option) {
                                    if (is_array($option)) {
                                        $val = (string)($option['value'] ?? $option['id'] ?? $option['key'] ?? $option['label'] ?? '');
                                        $lab = (string)($option['label'] ?? $option['text'] ?? $option['name'] ?? $val);
                                    } else {
                                        $val = (string)$option;
                                        $lab = (string)$option;
                                    }

                                    if ($val !== '') {
                                        $optionPairs[] = ['value' => $val, 'label' => $lab];
                                    }
                                }

                                $inputType = (string)($q->input_type ?? 'text');

                                if (in_array($key, ['q_height', 'q_weight', 'height', 'weight'], true)) {
                                    $inputType = 'select';
                                }

                                $renderAsSelect = $inputType === 'select';
                                $fullSpan = $inputType === 'textarea' || count($optionPairs) >= 10 || mb_strlen((string)($q->text ?? $q->question ?? '')) > 50;
                                $hasOtherOption = collect($optionPairs)->contains(function ($option) use ($normalizeDisplayArabic) {
                                    return $normalizeDisplayArabic($option['label'] ?? $option['value'] ?? '') === $normalizeDisplayArabic('غير ذلك')
                                        || $normalizeDisplayArabic($option['value'] ?? $option['label'] ?? '') === $normalizeDisplayArabic('غير ذلك');
                                });
                                $otherOldValue = old('survey_other_answers.' . $key, data_get($answerRecord, 'open_answer'));
                                $originRegionOldValue = old('survey_origin_regions.' . $key, data_get($answerRecord, 'origin_region'));
                            @endphp

                            <div class="am-field {{ $fullSpan ? 'full' : '' }}" data-question-key="{{ $key }}">
                                <label class="am-label" for="survey_{{ $key }}">
                                    <span>{{ $q->text ?? $q->question ?? $key }}</span>
                                    <span class="am-badge">
                                        @if($isLocked)
                                            <i class="fa-solid fa-lock"></i> مقفول
                                        @elseif((int)($q->is_required ?? 0) === 1)
                                            <i class="fa-solid fa-pen"></i> جديد - إجباري
                                        @else
                                            <i class="fa-solid fa-pen"></i> جديد - اختياري
                                        @endif
                                    </span>
                                </label>

                                @if($isLocked)
                                    @php
                                        $otherDisplay = $resolveOtherDisplay($currentArray, $currentText, $optionPairs, $answerRecord);
                                        $lockedDisplayText = $otherDisplay['display_text'] ?? $currentText;
                                        $lockedOtherText = $otherDisplay['other_text'] ?? null;
                                    @endphp

                                    <div class="am-display" style="display:block;">
                                        <div>{{ $lockedDisplayText }}</div>

                                        @if($lockedOtherText)
                                            <div style="margin-top:8px;"><strong>تفصيل غير ذلك:</strong> {{ $lockedOtherText }}</div>
                                        @elseif((bool) data_get($answerRecord, 'legacy_missing_other', false))
                                            <div style="margin-top:8px;color:#64748b;"><strong>ملاحظة:</strong> التفصيل النصي غير موجود في البيانات الحالية.</div>
                                        @endif

                                        @if($key === 'q_asl')
                                            @php
                                                $tribeText = $getSurveyAnswerText('q_asl_open');
                                                $originRegionText = $getSurveyAnswerText('q_origin_region');
                                            @endphp

                                            @if($tribeText !== '—')
                                                <div style="margin-top:8px;"><strong>اسم القبيلة:</strong> {{ $tribeText }}</div>
                                            @endif

                                            @if($originRegionText !== '—')
                                                <div style="margin-top:6px;"><strong>منطقة الأصل:</strong> {{ $originRegionText }}</div>
                                            @endif
                                        @endif

                                        @if($key === 'q_health' && count($currentArray) > 0)
                                            <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:8px;">
                                                @foreach($currentArray as $healthItem)
                                                    @php
                                                        [$isExplicitOtherHealth, $explicitOtherHealthText] = $splitOtherAnswer($healthItem);
                                                        $healthBadgeText = $isExplicitOtherHealth ? 'غير ذلك' : $healthItem;
                                                    @endphp
                                                    <span class="am-badge">{{ $healthBadgeText }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="am-help">تمت الإجابة على هذا السؤال مسبقًا، لذلك هو للعرض فقط.</div>

                                @elseif($inputType === 'textarea')
                                    <textarea id="survey_{{ $key }}" name="survey_answers[{{ $key }}]" class="am-textarea">{{ old('survey_answers.' . $key) }}</textarea>

                                @elseif($inputType === 'checkbox')
                                    @php
                                        $oldVals = old('survey_answers.' . $key, []);
                                        if (!is_array($oldVals)) $oldVals = [];
                                    @endphp

                                    <div class="am-options">
                                        @foreach($optionPairs as $option)
                                            <label class="am-check" for="{{ $key }}_{{ $loop->index }}">
                                                <span>{{ $option['label'] }}</span>
                                                <input
                                                    id="{{ $key }}_{{ $loop->index }}"
                                                    type="checkbox"
                                                    name="survey_answers[{{ $key }}][]"
                                                    value="{{ $option['value'] }}"
                                                    {{ in_array($option['value'], $oldVals, true) ? 'checked' : '' }}
                                                >
                                            </label>
                                        @endforeach
                                    </div>

                                @elseif($renderAsSelect)
                                    <select id="survey_{{ $key }}" name="survey_answers[{{ $key }}]" class="am-select" @if(in_array($key, ['q_asl','q_marital_status'], true)) data-conditional-controller="{{ $key }}" @endif>
                                        <option value="">اختر</option>
                                        @foreach($optionPairs as $option)
                                            <option value="{{ $option['value'] }}" {{ old('survey_answers.' . $key) == $option['value'] ? 'selected' : '' }}>
                                                {{ $option['label'] }}
                                            </option>
                                        @endforeach
                                    </select>

                                @elseif($inputType === 'radio')
                                    <div class="am-options">
                                        @foreach($optionPairs as $option)
                                            <label class="am-check" for="{{ $key }}_{{ $loop->index }}">
                                                <span>{{ $option['label'] }}</span>
                                                <input
                                                    id="{{ $key }}_{{ $loop->index }}"
                                                    type="radio"
                                                    name="survey_answers[{{ $key }}]"
                                                    @if(in_array($key, ['q_asl','q_marital_status'], true)) data-conditional-controller="{{ $key }}" @endif
                                                    value="{{ $option['value'] }}"
                                                    {{ old('survey_answers.' . $key) == $option['value'] ? 'checked' : '' }}
                                                >
                                            </label>
                                        @endforeach
                                    </div>

                                @else
                                    <input id="survey_{{ $key }}" type="text" name="survey_answers[{{ $key }}]" value="{{ old('survey_answers.' . $key) }}" class="am-input">
                                @endif

                                @if(!$isLocked && $hasOtherOption && $key !== 'q_asl')
                                    <div class="am-help am-other-wrap" data-other-wrap-for="{{ $key }}" style="display:none; margin-top:12px;">
                                        <input
                                            type="text"
                                            name="survey_other_answers[{{ $key }}]"
                                            value="{{ $otherOldValue }}"
                                            class="am-input"
                                            placeholder="اكتب تفصيل غير ذلك"
                                            data-other-input-for="{{ $key }}"
                                        >
                                    </div>
                                @endif

                                @if(!$isLocked && $key === 'q_asl')
                                    <div class="am-help am-origin-wrap" data-origin-wrap-for="{{ $key }}" style="display:none; margin-top:12px;">
                                        <input
                                            type="text"
                                            name="survey_other_answers[{{ $key }}]"
                                            value="{{ $otherOldValue }}"
                                            class="am-input"
                                            placeholder="اكتب اسم القبيلة"
                                            data-origin-name-for="{{ $key }}"
                                        >

                                        <select name="survey_origin_regions[{{ $key }}]" class="am-select" style="margin-top:10px;" data-origin-region-for="{{ $key }}">
                                            <option value="">اختر المنطقة</option>
                                            @foreach(['المنطقة الشرقية','الرياض','مكة المكرمة','المدينة المنورة','القصيم','عسير','تبوك','حائل','الحدود الشمالية','جازان','نجران','الباحة','الجوف'] as $regionOption)
                                                <option value="{{ $regionOption }}" {{ (string) $originRegionOldValue === (string) $regionOption ? 'selected' : '' }}>{{ $regionOption }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="am-field full">
                                <div class="am-display">لا توجد أسئلة جديدة أو مفتوحة حاليًا. كل أسئلة الاستبيان السابقة مقفولة.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <div class="am-actions">
                <button type="submit" class="am-btn am-btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>حفظ التعديلات</span>
                </button>

                <a href="{{ route('admin.account.supervised.users') }}" class="am-btn am-btn-light">
                    <i class="fa-solid fa-xmark"></i>
                    <span>إلغاء</span>
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sleepCheckboxes = document.querySelectorAll('[data-sleep-option="1"]');
    const sleepOtherInput = document.getElementById('sleep_other_wrap');

    function syncSleepState() {
        const noneChecked = Array.from(sleepCheckboxes).some(cb => cb.checked && cb.value === 'لا يوجد');

        sleepCheckboxes.forEach(function (checkbox) {
            if (checkbox.value !== 'لا يوجد') {
                checkbox.disabled = noneChecked;
                if (noneChecked) checkbox.checked = false;
            }
        });

        if (!sleepOtherInput) return;

        let show = false;
        sleepCheckboxes.forEach(function (checkbox) {
            if (checkbox.checked && checkbox.value === 'غير ذلك') {
                show = true;
            }
        });

        sleepOtherInput.style.display = show ? 'block' : 'none';
        if (!show) {
            sleepOtherInput.value = '';
        }
    }

    function normalizeArabic(value) {
        return String(value || '')
            .trim()
            .toLowerCase()
            .replace(/[أإآ]/g, 'ا')
            .replace(/ة/g, 'ه')
            .replace(/ى/g, 'ي')
            .replace(/ؤ/g, 'و')
            .replace(/ئ/g, 'ي')
            .replace(/\s+/g, ' ');
    }

    function getControllerValue(key) {
        const checked = document.querySelector('[data-conditional-controller="' + key + '"]:checked');
        if (checked) return checked.value;

        const select = document.querySelector('select[data-conditional-controller="' + key + '"]');
        if (select) return select.value || '';

        return '';
    }

    function hasOtherSelected(key) {
        const select = document.querySelector('select[name="survey_answers[' + key + ']"], select#survey_' + key);
        if (select) {
            return normalizeArabic(select.value) === 'غير ذلك';
        }

        const checkedRadio = document.querySelector('input[type="radio"][name="survey_answers[' + key + ']"]:checked');
        if (checkedRadio) {
            return normalizeArabic(checkedRadio.value) === 'غير ذلك';
        }

        const checkedBoxes = Array.from(document.querySelectorAll('input[type="checkbox"][name="survey_answers[' + key + '][]"]:checked'));
        return checkedBoxes.some(function (input) {
            return normalizeArabic(input.value) === 'غير ذلك';
        });
    }

    function isQabiliSelected(key) {
        const select = document.querySelector('select[name="survey_answers[' + key + ']"], select#survey_' + key);
        const checkedRadio = document.querySelector('input[type="radio"][name="survey_answers[' + key + ']"]:checked');
        const raw = checkedRadio ? checkedRadio.value : (select ? select.value : '');
        const normalized = normalizeArabic(raw);
        return ['قبيلي', 'قبلي', 'قبيلى', 'قبلى', 'tribal', 'qabili', 'qabily', 'tribal_affiliation'].includes(normalized);
    }

    function syncOtherInputs() {
        document.querySelectorAll('[data-other-wrap-for]').forEach(function (wrap) {
            const key = wrap.getAttribute('data-other-wrap-for');
            wrap.style.display = hasOtherSelected(key) ? 'block' : 'none';
            if (wrap.style.display === 'none') {
                const input = wrap.querySelector('input[data-other-input-for]');
                if (input) input.value = '';
            }
        });

        document.querySelectorAll('[data-origin-wrap-for]').forEach(function (wrap) {
            const key = wrap.getAttribute('data-origin-wrap-for');
            wrap.style.display = isQabiliSelected(key) ? 'block' : 'none';
            if (wrap.style.display === 'none') {
                const nameInput = wrap.querySelector('input[data-origin-name-for]');
                const regionSelect = wrap.querySelector('select[data-origin-region-for]');
                if (nameInput) nameInput.value = '';
                if (regionSelect) regionSelect.value = '';
            }
        });
    }

    function toggleConditionalQuestions() {
        const maritalValue = normalizeArabic(getControllerValue('q_marital_status'));
        const isSingle = ['اعزب', 'عزباء', 'single'].includes(maritalValue);

        document.querySelectorAll('[data-question-key="q_children_count"]').forEach(function (field) {
            field.style.display = isSingle ? 'none' : '';
        });

        syncOtherInputs();
    }

    sleepCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (this.value === 'لا يوجد' && this.checked) {
                sleepCheckboxes.forEach(function (cb) {
                    if (cb !== checkbox) cb.checked = false;
                });
            } else if (this.value !== 'لا يوجد' && this.checked) {
                sleepCheckboxes.forEach(function (cb) {
                    if (cb.value === 'لا يوجد') cb.checked = false;
                });
            }

            syncSleepState();
        });
    });

    document.querySelectorAll('[data-conditional-controller]').forEach(function (input) {
        input.addEventListener('change', toggleConditionalQuestions);
    });

    syncSleepState();
    toggleConditionalQuestions();
});
</script>
@endsection