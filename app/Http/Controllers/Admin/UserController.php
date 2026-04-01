<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
use App\Models\QuestionnaireQuestion;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Services\ProfileCompletionService;
use App\Services\QuestionnaireSchemaService;

class UserController extends Controller
{
    protected ProfileCompletionService $profileCompletionService;
    protected QuestionnaireSchemaService $schemaService;

    public function __construct(ProfileCompletionService $profileCompletionService, QuestionnaireSchemaService $schemaService)
    {
        $this->profileCompletionService = $profileCompletionService;
        $this->schemaService = $schemaService;
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search_name')) {
            $query->where('name', 'like', '%' . $request->search_name . '%');
        }

        if ($request->filled('search_phone')) {
            $query->where('phone', 'like', '%' . $request->search_phone . '%');
        }

        if ($request->filled('search_email')) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }

        if ($request->filled('search_role')) {
            $query->where('role', $request->search_role);
        }

        $users = $query->paginate(15)->appends($request->query());
        $accountManagers = Admin::where('role', 'Account Manager')->get();

        return view('admin.users.index', compact('users', 'accountManagers'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'male');
        if (!in_array($type, ['male', 'female'], true)) {
            $type = 'male';
        }

        session(['questionnaire_type' => $type]);

        $questionsByType = collect([
            'male' => QuestionnaireQuestion::where('type', 'male')
                ->where('is_active', true)
                ->orderBy('order_index')
                ->orderBy('id')
                ->get(),

            'female' => QuestionnaireQuestion::where('type', 'female')
                ->where('is_active', true)
                ->orderBy('order_index')
                ->orderBy('id')
                ->get(),
        ]);

        return view('admin.users.create', [
            'type' => $type,
            'questionsByType' => $questionsByType,
        ]);
    }

    private function cleanPhoneNumber($phone)
    {
        if (!$phone) {
            return null;
        }

        $phone = trim($phone);
        $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

        if (!str_starts_with($phone, '+')) {
            $phone = '+' . $phone;
        }

        if (!preg_match('/^\+\d{8,15}$/', $phone)) {
            return null;
        }

        return $phone;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'role'  => 'required|string|in:male,female',
        ]);

        $normalize = function ($v) {
            return trim(preg_replace('/\s+/u', ' ', (string) $v));
        };

        $type = $validated['role'];

        $cleanPhone = $this->cleanPhoneNumber($validated['phone']);
        if (!$cleanPhone) {
            return back()->withErrors([
                'phone' => 'رقم الهاتف غير صحيح. استخدم رقم دولي مثل +9665xxxxxxx',
            ])->withInput();
        }

        $email = $validated['email'] ?? null;
        $email = $email !== null ? trim($email) : null;
        if ($email === '') {
            $email = null;
        }

        $name = $validated['name'] ?? null;
        $name = $name !== null ? $normalize($name) : null;
        if ($name === '') {
            $name = null;
        }

        $tribalKey   = 'q_asl';
        $regionKey   = 'q_origin_region';
        $maritalKey  = 'q_marital_status';
        $childrenKey = 'q_children_count';

        $answersInput = (array) $request->input('questionnaire', []);
        $openInput    = (array) $request->input('questionnaire_open', []);

        foreach ($answersInput as $k => $v) {
            if ($v === null) {
                unset($answersInput[$k]);
                continue;
            }

            if (is_string($v) && trim($v) === '') {
                unset($answersInput[$k]);
                continue;
            }

            if (is_array($v)) {
                $vv = array_values(array_filter($v, fn ($x) => $x !== null && trim((string) $x) !== ''));
                if (count($vv) === 0) {
                    unset($answersInput[$k]);
                } else {
                    $answersInput[$k] = $vv;
                }
            }
        }

        $aslValue = $answersInput[$tribalKey] ?? null;
        $isQabili = false;

        if (is_array($aslValue)) {
            foreach ($aslValue as $v) {
                $nv = $normalize($v);
                if (in_array($nv, ['قبيلي', 'قبلي', 'قبيلى', 'قبلى'], true)) {
                    $isQabili = true;
                    break;
                }
            }
        } elseif ($aslValue !== null) {
            $nv = $normalize($aslValue);
            $isQabili = in_array($nv, ['قبيلي', 'قبلي', 'قبيلى', 'قبلى'], true);
        }

        $maritalVal = $answersInput[$maritalKey] ?? null;
        $maritalNorm = $maritalVal !== null
            ? $normalize(is_array($maritalVal) ? ($maritalVal[0] ?? '') : $maritalVal)
            : '';

        $isSingle = in_array($maritalNorm, ['أعزب', 'اعزب'], true);
        if ($isSingle) {
            unset($answersInput[$childrenKey]);
        }

        if (!$isQabili && isset($openInput[$tribalKey])) {
            $openInput[$tribalKey] = null;
        }

        $finalName = $name ?: 'بدون اسم';
        $randomPassword = bin2hex(random_bytes(6));

        $user = User::create([
            'name' => $finalName,
            'email' => $email,
            'phone' => $cleanPhone,
            'role' => $type,
            'password' => bcrypt($randomPassword),
        ]);

        try {
            $admins = Admin::superAdmins();
            Notification::send($admins, new AdminPanelNotification(
                'تم إنشاء مستخدم جديد',
                'تم إنشاء المستخدم: ' . ($user->name ?? $user->phone),
                route('admin.users.edit', $user->id),
                ['email' => $user->email, 'phone' => $user->phone, 'role' => $user->role ?? null],
                true
            ));
        } catch (\Throwable $e) {
        }

        $questions = QuestionnaireQuestion::where('type', $type)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get()
            ->keyBy('question_key');

        $questionnaire = Questionnaire::create([
            'user_id' => $user->id,
            'type' => $type,
            'completed' => true,
            'current_question_id' => null,
        ]);

        foreach ($answersInput as $qkey => $value) {
            if (!isset($questions[$qkey])) {
                continue;
            }

            if (
                $value === null ||
                (is_string($value) && trim($value) === '') ||
                (is_array($value) && count($value) === 0)
            ) {
                continue;
            }

            if ($qkey === $regionKey && !$isQabili) {
                continue;
            }

            $question = $questions[$qkey];

            $answer = QuestionnaireAnswer::firstOrNew([
                'user_id' => $user->id,
                'question_id' => $question->id,
            ]);

            $answer->questionnaire_id = $questionnaire->id;
            $answer->question_key = $question->question_key;
            $answer->step_index = $question->order_index ?? 0;
            $answer->is_locked = true;
            $answer->answer = is_array($value)
                ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE)
                : $value;

            $openValue = $openInput[$qkey] ?? null;
            $openValue = ($openValue !== null) ? trim((string) $openValue) : null;
            $answer->open_answer = ($openValue !== null && $openValue !== '') ? $openValue : null;

            $answer->save();
        }

        return redirect()->route('admin.users.index')->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    public function edit($id)
    {
        $user = User::query()->findOrFail($id);


        $flatQuestions = $this->getSurveyQuestionsFlat();
        $surveyQuestions = $this->buildSurveyQuestionsForBlade($flatQuestions, $user);

        $rawAnswers = $this->getUserSurveyAnswers($user);
        $answerMap = $this->buildAnswerMap($flatQuestions, $rawAnswers, $user);
        $surveyAnswers = $this->buildSurveyAnswersForBlade($answerMap);

        $conditionalState = $this->resolveConditionalState($answerMap, $flatQuestions);
        $completionBreakdown = $this->profileCompletionService->calculateForUser($user);
        $profileCompletion = (float) ($completionBreakdown['overall_percentage'] ?? $completionBreakdown['percentage'] ?? $this->resolveCompletionPercent($user, $flatQuestions, $answerMap));
        $questionnaireCompletionPercent = (float) ($completionBreakdown['questionnaire_percentage'] ?? 0);
        $profileExtrasCompletionPercent = (float) ($completionBreakdown['profile_percentage'] ?? 0);

        $profile = null;
        try {
            $profile = $user->profile ?? null;
        } catch (\Throwable $e) {
            $profile = null;
        }

        return view('admin.users.edit', [
            'user' => $user,
            'questions' => $surveyQuestions,
            'answerMap' => $surveyAnswers,
            'completionPercent' => $profileCompletion,
            'surveyQuestions' => $surveyQuestions,
            'surveyAnswers' => $surveyAnswers,
            'profileCompletion' => $profileCompletion,
            'questionnaireCompletionPercent' => $questionnaireCompletionPercent,
            'profileExtrasCompletionPercent' => $profileExtrasCompletionPercent,
            'profile' => $profile,
            'conditionalState' => $conditionalState,
            'type' => $this->resolveUserType($user),
        ]);
    }
    public function update(Request $request, $id)
    {
        $user = User::query()->findOrFail($id);


        $flatQuestions = $this->getSurveyQuestionsFlat();
        $rawAnswers = $this->getUserSurveyAnswers($user);
        $existingAnswerMap = $this->buildAnswerMap($flatQuestions, $rawAnswers, $user);

        $submittedAnswers = $request->input('survey_answers', $request->input('answers', []));
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        $mergedAnswerMap = $existingAnswerMap;

        foreach ($submittedAnswers as $key => $value) {
            $mergedAnswerMap[$key] = $this->normalizeSubmittedValue($value);
        }

        $conditionalState = $this->resolveConditionalState($mergedAnswerMap, $flatQuestions);
        $userType = $this->resolveUserType($user);

        DB::transaction(function () use ($request, $user, $flatQuestions, $submittedAnswers, $conditionalState, $userType) {
            $this->updateBasicProfileData($request, $user);
            $this->purgeHiddenConditionalAnswers($user, $conditionalState, $userType);

            foreach ($flatQuestions as $question) {
                $key = $question['key'];

                if ($this->shouldHideQuestion($key, $conditionalState, $userType)) {
                    continue;
                }

                if (!array_key_exists($key, $submittedAnswers)) {
                    if (($question['type'] ?? 'text') === 'checkbox') {
                        $submittedAnswers[$key] = [];
                    } else {
                        continue;
                    }
                }

                $normalized = $this->normalizeSubmittedValue($submittedAnswers[$key]);
                $this->storeUserSurveyAnswer($user, $question, $normalized);
            }
        });

        return redirect()
            ->back()
            ->with('success', 'تم تحديث بيانات المستخدم والاستبيان بنجاح.');
    }
    protected function getSurveyQuestionsFlat(): array
    {
        $records = collect();

        $modelClasses = [
            '\App\Models\SurveyQuestion',
            '\App\Models\Question',
            '\App\Models\UserQuestion',
            '\App\Models\QuestionnaireQuestion',
        ];

        foreach ($modelClasses as $class) {
            if (class_exists($class)) {
                try {
                    $query = $class::query();
                    $table = (new $class())->getTable();

                    if (Schema::hasColumn($table, 'is_active')) {
                        $query->where('is_active', 1);
                    } elseif (Schema::hasColumn($table, 'active')) {
                        $query->where('active', 1);
                    }

                    if (Schema::hasColumn($table, 'order_index')) {
                        $query->orderBy('order_index');
                    } elseif (Schema::hasColumn($table, 'sort_order')) {
                        $query->orderBy('sort_order');
                    } elseif (Schema::hasColumn($table, 'position')) {
                        $query->orderBy('position');
                    }

                    $query->orderBy('id');

                    $records = $query->get();
                    if ($records->isNotEmpty()) {
                        break;
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        return $records->map(function ($record) {
            $options = [];

            foreach (['options', 'choices', 'values', 'answer_options'] as $field) {
                if (isset($record->{$field})) {
                    $options = $this->normalizeOptions($record->{$field});
                    break;
                }
            }

            $key = $record->question_key
                ?? $record->key
                ?? $record->slug
                ?? ('question_' . $record->id);

            $key = $this->normalizeQuestionKey((string) $key);

            $label = $record->text
                ?? $record->question
                ?? $record->label
                ?? Str::headline(str_replace('_', ' ', $key));

            $inputType = strtolower((string) (
                $record->input_type
                ?? $record->field_type
                ?? $record->type
                ?? 'text'
            ));

            if (in_array($key, ['height', 'weight', 'q_height', 'q_weight'], true)) {
                $inputType = 'select';
            }

            if ($inputType === 'dropdown') {
                $inputType = 'select';
            }

            if ($inputType === 'multiselect') {
                $inputType = 'checkbox';
            }

            if (empty($options)) {
                $options = $this->guessOptionsForQuestion($key, $inputType);
            }

            return [
                'id' => $record->id,
                'key' => $key,
                'label' => $label,
                'type' => $inputType,
                'options' => $options,
                'question_type' => strtolower((string) ($record->question_type ?? $record->gender ?? $record->for_gender ?? 'all')),
                'is_required' => (bool) ($record->is_required ?? false),
            ];
        })->values()->all();
    }

    protected function buildSurveyQuestionsForBlade(array $flatQuestions, User $user): Collection
    {
        $userType = $this->resolveUserType($user);

        $questions = collect($flatQuestions)
            ->filter(function ($question) use ($userType) {
                $questionType = strtolower((string) ($question['question_type'] ?? 'all'));
                $key = (string) ($question['key'] ?? '');
                $label = (string) ($question['label'] ?? '');

                if (!in_array($questionType, ['all', '', $userType], true)) {
                    return false;
                }

                if ($this->shouldExcludeQuestionFromEdit($key, $label, $userType)) {
                    return false;
                }

                if ($this->isMaleOnlyQuestion($key) && $userType !== 'male') {
                    return false;
                }

                if ($this->isFemaleOnlyQuestion($key) && $userType !== 'female') {
                    return false;
                }

                return true;
            })
            ->unique('key')
            ->values();

        return $questions
            ->unique(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')))
            ->map(function ($question) use ($userType) {
                return (object) [
                    'id' => $question['id'] ?? null,
                    'key' => $question['key'],
                    'question_key' => $question['key'],
                    'question' => $question['label'],
                    'text' => $question['label'],
                    'label' => $question['label'],
                    'type' => $userType,
                    'input_type' => $question['type'],
                    'field_type' => $question['type'],
                    'options' => $question['options'] ?? [],
                    'choices' => $question['options'] ?? [],
                    'is_required' => $question['is_required'] ?? false,
                ];
            })
            ->values();
    }

    protected function buildSurveyAnswersForBlade(array $answerMap): Collection
    {
        return collect($answerMap)->mapWithKeys(function ($value, $key) {
            $normalized = $value;

            if (is_array($normalized)) {
                $normalized = json_encode(array_values($normalized), JSON_UNESCAPED_UNICODE);
            }

            return [
                $key => (object) [
                    'question_key' => $key,
                    'answer' => $normalized,
                    'resolved' => is_string($normalized) && $normalized !== ''
                        ? $normalized
                        : (is_array($value) ? array_values($value) : $value),
                    'open_answer' => in_array($key, ['q_asl_open', 'q_job_nature'], true) ? $normalized : null,
                    'job_nature' => $key === 'q_job_nature' ? $normalized : null,
                    'origin_region' => $key === 'q_origin_region' ? $normalized : null,
                    'health_disease' => $key === 'q_health' ? $normalized : null,
                ],
            ];
        });
    }

    protected function normalizeOptions($rawOptions): array
    {
        if (is_string($rawOptions)) {
            $decoded = json_decode($rawOptions, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $rawOptions = $decoded;
            } else {
                $rawOptions = preg_split('/\r\n|\r|\n|,/', $rawOptions);
            }
        }

        if (!is_array($rawOptions)) {
            return [];
        }

        $normalized = [];

        foreach ($rawOptions as $key => $value) {
            if (is_array($value)) {
                $optionLabel = $value['label'] ?? $value['text'] ?? $value['name'] ?? null;
                $optionValue = $value['value'] ?? $optionLabel ?? $key;
            } else {
                $optionLabel = $value;
                $optionValue = is_string($key) ? $key : $value;
            }

            if ($optionLabel === null || $optionLabel === '') {
                continue;
            }

            $normalized[] = [
                'value' => (string) $optionValue,
                'label' => (string) $optionLabel,
            ];
        }

        return $normalized;
    }

    protected function guessOptionsForQuestion(string $key, string $type): array
    {
        if (in_array($key, ['height', 'q_height'], true)) {
            return collect(range(140, 220))->map(fn ($value) => [
                'value' => (string) $value,
                'label' => $value . ' سم',
            ])->all();
        }

        if (in_array($key, ['weight', 'q_weight'], true)) {
            return collect(range(40, 180))->map(fn ($value) => [
                'value' => (string) $value,
                'label' => $value . ' كجم',
            ])->all();
        }

        return [];
    }

    protected function getUserSurveyAnswers(User $user): Collection
    {
        $answerModels = [
            '\App\Models\QuestionnaireAnswer',
            '\App\Models\SurveyAnswer',
            '\App\Models\UserAnswer',
        ];

        foreach ($answerModels as $class) {
            if (class_exists($class)) {
                try {
                    $instance = new $class();
                    $table = $instance->getTable();
                    $query = $class::query();

                    if (Schema::hasColumn($table, 'user_id')) {
                        $query->where('user_id', $user->id);
                    } elseif (Schema::hasColumn($table, 'profile_id') && optional($user->profile)->id) {
                        $query->where('profile_id', $user->profile->id);
                    } else {
                        continue;
                    }

                    if (Schema::hasColumn($table, 'id')) {
                        $query->orderByDesc('id');
                    }

                    return $query->get();
                } catch (\Throwable $e) {
                }
            }
        }

        return collect();
    }

    protected function buildAnswerMap(array $questions, Collection $rawAnswers, ?User $user = null): array
    {
        $map = [];

        $answersByKey = [];
        $answersByQuestionId = [];

        foreach ($rawAnswers as $record) {
            $recordKey = null;
            foreach (['question_key', 'key', 'slug'] as $field) {
                if (!empty($record->{$field})) {
                    $recordKey = $this->normalizeQuestionKey((string) $record->{$field});
                    break;
                }
            }

            if ($recordKey !== null && !array_key_exists($recordKey, $answersByKey)) {
                $answersByKey[$recordKey] = $record;
            }

            foreach (['question_id', 'survey_question_id'] as $field) {
                if (isset($record->{$field}) && (int) $record->{$field} > 0) {
                    $answersByQuestionId[(int) $record->{$field}][] = $record;
                }
            }
        }

        foreach ($questions as $question) {
            $key = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));
            $aliases = $this->getAnswerAliases($key);
            $answerRecord = null;

            foreach ($aliases as $alias) {
                if (array_key_exists($alias, $answersByKey)) {
                    $answerRecord = $answersByKey[$alias];
                    break;
                }
            }

            if (!$answerRecord && !empty($question['id'])) {
                $questionId = (int) $question['id'];
                $idCandidates = $answersByQuestionId[$questionId] ?? [];

                if (count($idCandidates) === 1) {
                    $candidate = $idCandidates[0];
                    $candidateKey = null;
                    foreach (['question_key', 'key', 'slug'] as $field) {
                        if (!empty($candidate->{$field})) {
                            $candidateKey = $this->normalizeQuestionKey((string) $candidate->{$field});
                            break;
                        }
                    }

                    if ($candidateKey === null || in_array($candidateKey, $aliases, true)) {
                        $answerRecord = $candidate;
                    }
                }
            }

            if ($answerRecord) {
                $rawValue = $this->schemaService->extractAnswerValueFromRecord($answerRecord, $key);
                $map[$key] = $this->normalizeStoredAnswer($rawValue, $question['type'] ?? 'text');
                continue;
            }

            $profileFallback = $this->getProfileFallbackValue($user, $key);
            if ($profileFallback !== null && $profileFallback !== '' && $profileFallback !== []) {
                $map[$key] = $profileFallback;
                continue;
            }

            $map[$key] = (($question['type'] ?? 'text') === 'checkbox') ? [] : null;
        }

        $derivedValues = [
            'q_asl_open' => null,
            'q_origin_region' => null,
            'q_health' => null,
        ];

        foreach ($rawAnswers as $record) {
            $recordKey = null;
            foreach (['question_key', 'key', 'slug'] as $field) {
                if (!empty($record->{$field})) {
                    $recordKey = $this->normalizeQuestionKey((string) $record->{$field});
                    break;
                }
            }

            if ($recordKey === 'q_asl') {
                if ($derivedValues['q_asl_open'] === null && isset($record->open_answer) && trim((string) $record->open_answer) !== '') {
                    $derivedValues['q_asl_open'] = $this->normalizeStoredAnswer($record->open_answer, 'text');
                }

                if ($derivedValues['q_origin_region'] === null) {
                    $regionValue = null;

                    if (isset($record->origin_region) && trim((string) $record->origin_region) !== '') {
                        $regionValue = $record->origin_region;
                    } elseif (isset($record->region) && trim((string) $record->region) !== '') {
                        $regionValue = $record->region;
                    }

                    if ($regionValue !== null) {
                        $derivedValues['q_origin_region'] = $this->normalizeStoredAnswer($regionValue, 'text');
                    }
                }
            }

            if ($recordKey === 'q_health' && $derivedValues['q_health'] === null) {
                $healthValue = null;

                if (isset($record->health_disease) && trim((string) $record->health_disease) !== '') {
                    $healthValue = $record->health_disease;
                } elseif (isset($record->open_answer) && trim((string) $record->open_answer) !== '') {
                    $healthValue = $record->open_answer;
                } elseif (isset($record->answer) && trim((string) $record->answer) !== '') {
                    $healthValue = $record->answer;
                }

                if ($healthValue !== null) {
                    $derivedValues['q_health'] = $this->normalizeStoredAnswer($healthValue, 'checkbox');
                }
            }

            if ($recordKey === 'q_asl_open' && $derivedValues['q_asl_open'] === null) {
                $rawValue = $this->schemaService->extractAnswerValueFromRecord($record, 'q_asl_open');
                if ($rawValue !== null && $rawValue !== '') {
                    $derivedValues['q_asl_open'] = $this->normalizeStoredAnswer($rawValue, 'text');
                }
            }

            if ($recordKey === 'q_origin_region' && $derivedValues['q_origin_region'] === null) {
                $rawValue = $this->schemaService->extractAnswerValueFromRecord($record, 'q_origin_region');
                if ($rawValue !== null && $rawValue !== '') {
                    $derivedValues['q_origin_region'] = $this->normalizeStoredAnswer($rawValue, 'text');
                }
            }
        }

        foreach ($derivedValues as $extraKey => $extraValue) {
            if ($extraValue !== null && $extraValue !== [] && $extraValue !== '') {
                $map[$extraKey] = $extraValue;
                continue;
            }

            if (array_key_exists($extraKey, $map) && $map[$extraKey] !== null && $map[$extraKey] !== [] && $map[$extraKey] !== '') {
                continue;
            }

            $extraRecord = $answersByKey[$extraKey] ?? null;
            if ($extraRecord) {
                $rawValue = $this->schemaService->extractAnswerValueFromRecord($extraRecord, $extraKey);
                $type = $extraKey === 'q_health' ? 'checkbox' : 'text';
                $map[$extraKey] = $this->normalizeStoredAnswer($rawValue, $type);
            }
        }

        return $map;
    }
    protected function normalizeStoredAnswer($value, string $type)
    {
        if ($value === null || $value === '') {
            return $type === 'checkbox' ? [] : null;
        }

        if ($type === 'checkbox') {
            if (is_array($value)) {
                return array_values(array_filter(array_map('strval', $value), fn ($item) => $item !== ''));
            }

            if (is_string($value)) {
                $decoded = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return array_values(array_filter(array_map('strval', $decoded), fn ($item) => $item !== ''));
                }

                return array_values(array_filter(array_map('trim', preg_split('/\s*,\s*|،/', $value)), fn ($item) => $item !== ''));
            }

            return [(string) $value];
        }

        if (is_array($value)) {
            return implode('، ', array_filter($value, fn ($v) => $v !== null && $v !== ''));
        }

        return trim((string) $value) === '' ? null : trim((string) $value);
    }

    protected function normalizeSubmittedValue($value)
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(function ($item) {
                return is_string($item) ? trim($item) : $item;
            }, $value), function ($item) {
                return $item !== null && $item !== '';
            }));
        }

        if (is_string($value)) {
            $value = trim($value);
        }

        return $value === '' ? null : $value;
    }

    protected function storeUserSurveyAnswer(User $user, array $question, $normalizedValue): void
    {
        $answerModels = [
            '\App\Models\QuestionnaireAnswer',
            '\App\Models\SurveyAnswer',
            '\App\Models\UserAnswer',
        ];

        foreach ($answerModels as $class) {
            if (class_exists($class)) {
                try {
                    $instance = new $class();
                    $table = $instance->getTable();

                    $attributes = [];

                    if (Schema::hasColumn($table, 'user_id')) {
                        $attributes['user_id'] = $user->id;
                    } elseif (Schema::hasColumn($table, 'profile_id') && optional($user->profile)->id) {
                        $attributes['profile_id'] = $user->profile->id;
                    } else {
                        continue;
                    }

                    if (Schema::hasColumn($table, 'question_id')) {
                        $attributes['question_id'] = $question['id'] ?? null;
                    } elseif (Schema::hasColumn($table, 'survey_question_id')) {
                        $attributes['survey_question_id'] = $question['id'] ?? null;
                    } elseif (Schema::hasColumn($table, 'question_key')) {
                        $attributes['question_key'] = $question['key'];
                    } elseif (Schema::hasColumn($table, 'key')) {
                        $attributes['key'] = $question['key'];
                    } elseif (Schema::hasColumn($table, 'slug')) {
                        $attributes['slug'] = $question['key'];
                    }

                    $storedValue = is_array($normalizedValue)
                        ? json_encode(array_values($normalizedValue), JSON_UNESCAPED_UNICODE)
                        : $normalizedValue;

                    $payload = [];
                    if (Schema::hasColumn($table, 'answer')) {
                        $payload['answer'] = $storedValue;
                    } elseif (Schema::hasColumn($table, 'value')) {
                        $payload['value'] = $storedValue;
                    } elseif (Schema::hasColumn($table, 'response')) {
                        $payload['response'] = $storedValue;
                    }

                    $class::query()->updateOrCreate($attributes, $payload);
                    return;
                } catch (\Throwable $e) {
                }
            }
        }
    }

    protected function purgeHiddenConditionalAnswers(User $user, array $conditionalState, string $userType): void
    {
        foreach (['q_children_count', 'q_asl_open', 'q_origin_region'] as $key) {
            if ($this->shouldHideQuestion($key, $conditionalState, $userType)) {
                $this->deleteUserSurveyAnswerByKey($user, $key);
            }
        }
    }

    protected function deleteUserSurveyAnswerByKey(User $user, string $questionKey): void
    {
        $canonicalKey = $this->normalizeQuestionKey($questionKey);

        QuestionnaireAnswer::query()
            ->where('user_id', $user->id)
            ->get()
            ->filter(function ($record) use ($canonicalKey) {
                return $this->normalizeQuestionKey((string) ($record->question_key ?? '')) === $canonicalKey;
            })
            ->each
            ->delete();
    }

    protected function updateBasicProfileData(Request $request, User $user): void
    {
        try {
            $dirtyUser = false;

            if (Schema::hasColumn('users', 'phone') && $request->filled('phone')) {
                $user->phone = trim((string) $request->input('phone'));
                $dirtyUser = true;
            }

            $fullName = trim((string) $request->input('profile.full_name', ''));
            if ($fullName !== '' && Schema::hasColumn('users', 'name')) {
                $user->name = $fullName;
                $dirtyUser = true;
            }

            if ($dirtyUser) {
                $user->save();
            }
        } catch (\Throwable $e) {
        }

        try {
            if (!method_exists($user, 'profile')) {
                return;
            }

            $profileRelation = $user->profile();
            $profile = $user->profile ?: $profileRelation->make();

            $profileData = $request->input('profile', []);
            if (!is_array($profileData)) {
                $profileData = [];
            }

            $sleepProblems = $request->input('sleep_problems', []);
            if (!is_array($sleepProblems)) {
                $sleepProblems = [];
            }

            $sleepProblems = array_values(array_filter(array_map(fn ($item) => trim((string) $item), $sleepProblems), fn ($item) => $item !== ''));
            $sleepOther = trim((string) $request->input('sleep_other', ''));

            if (in_array('لا يوجد', $sleepProblems, true) && count($sleepProblems) > 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'sleep_problems' => 'لا يمكن اختيار "لا يوجد" مع أي خيار آخر.',
                ]);
            }

            if (in_array('لا يوجد', $sleepProblems, true)) {
                $sleepProblems = ['لا يوجد'];
                $sleepOther = '';
            } elseif (in_array('غير ذلك', $sleepProblems, true) && $sleepOther !== '') {
                $sleepProblems = array_map(function ($item) use ($sleepOther) {
                    return $item === 'غير ذلك' ? 'غير ذلك: ' . $sleepOther : $item;
                }, $sleepProblems);
            }

            $sleepProblemsText = implode('، ', $sleepProblems);
            $table = $profile->getTable();

            foreach ($profileData as $field => $value) {
                if (Schema::hasColumn($table, $field)) {
                    $profile->{$field} = is_string($value) ? trim($value) : $value;
                }
            }

            if (Schema::hasColumn($table, 'sleep_problems')) {
                $profile->sleep_problems = $sleepProblemsText !== '' ? $sleepProblemsText : null;
            }

            if (!$profile->exists) {
                if (Schema::hasColumn($table, 'user_id')) {
                    $profile->user_id = $user->id;
                }

                $profile->save();
                return;
            }

            if ($profile->isDirty()) {
                $profile->save();
            }
        } catch (\Throwable $e) {
        }
    }

    protected function resolveCompletionPercent(User $user, array $flatQuestions = [], array $answerMap = []): int
    {
        try {
            $profile = method_exists($user, 'profile') ? ($user->profile ?? null) : null;
            $profileTable = $profile ? $profile->getTable() : 'user_profiles';

            $profileValue = function (string $field) use ($profile, $profileTable) {
                if (!$profile) {
                    return null;
                }

                if (!Schema::hasColumn($profileTable, $field)) {
                    return null;
                }

                return $profile->{$field} ?? null;
            };

            $total = 0;
            $filled = 0;

            $basicFields = [
                $user->name ?? null,
                $user->phone ?? null,
                $profileValue('parents_status'),
                $profileValue('sleep_problems'),
                $profileValue('non_negotiables'),
                $profileValue('partner_preferences'),
            ];

            foreach ($basicFields as $value) {
                $total++;

                if (is_array($value)) {
                    $hasValue = count(array_filter($value, fn ($item) => $item !== null && trim((string) $item) !== '')) > 0;
                } else {
                    $hasValue = $value !== null && trim((string) $value) !== '';
                }

                if ($hasValue) {
                    $filled++;
                }
            }

            $userType = $this->resolveUserType($user);

            foreach ($flatQuestions as $question) {
                $key = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));
                $value = $answerMap[$key] ?? null;

                if ($this->shouldHideQuestion($key, $answerMap, $userType)) {
                    continue;
                }

                $total++;

                if (is_array($value)) {
                    $hasValue = count(array_filter($value, fn ($item) => $item !== null && trim((string) $item) !== '')) > 0;
                } else {
                    $hasValue = $value !== null && trim((string) $value) !== '';
                }

                if ($hasValue) {
                    $filled++;
                }
            }

            return $total > 0 ? max(0, min(100, (int) round(($filled / $total) * 100))) : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }
    protected function resolveConditionalState(array $answerMap, array $questions): array
    {
        $state = [];

        foreach ($questions as $question) {
            $key = $this->normalizeQuestionKey((string) $question['key']);
            $value = $answerMap[$key] ?? null;

            if (is_array($value)) {
                $value = array_values($value);
            }

            $state[$key] = $value;
        }

        return $state;
    }

    protected function shouldHideQuestion(string $questionKey, array $conditionalState, ?string $userType = null): bool
    {
        $questionKey = $this->normalizeQuestionKey($questionKey);
        $userType = $userType ?: 'male';

        if (!$this->schemaService->userTypeMatchesQuestion($questionKey, $userType)) {
            return true;
        }

        if ($this->shouldExcludeQuestionFromEdit($questionKey, '', $userType)) {
            return true;
        }

        if (
            in_array($questionKey, ['q_children_count', 'children_count', 'q_children', 'children'], true) &&
            $this->schemaService->isSingleAnswer($conditionalState['q_marital_status'] ?? $conditionalState['marital_status'] ?? null)
        ) {
            return true;
        }

        if (
            in_array($questionKey, ['q_asl_open', 'q_origin_region'], true) &&
            !$this->schemaService->isQabiliAnswer($conditionalState['q_asl'] ?? $conditionalState['origin'] ?? null)
        ) {
            return true;
        }

        $sleepProblems = $conditionalState['sleep_problems'] ?? null;
        if ($questionKey === 'sleep_problems_details') {
            if (is_array($sleepProblems)) {
                return !collect($sleepProblems)->contains(function ($item) {
                    $item = trim((string) $item);
                    return !in_array($item, ['لا', 'لا يوجد', 'no', '0', ''], true);
                });
            }

            return empty($sleepProblems) || in_array(trim((string) $sleepProblems), ['لا', 'لا يوجد', 'no', '0', ''], true);
        }

        return false;
    }

    protected function shouldExcludeQuestionFromEdit(string $key, string $label = '', ?string $userType = null): bool
    {
        $normalizedKey = $this->normalizeQuestionKey($key);
        $normalizedLabel = $this->normalizeArabicText($label);
        $userType = $userType ?: 'male';

        if (in_array($normalizedKey, [
            'phone', 'name', 'email', 'gender', 'sex',
            'birth_date_gregorian', 'birth_date_hijri',
            'q_email', 'q_gender', 'q_sex',
        ], true)) {
            return true;
        }

        if ($userType === 'female' && in_array($normalizedKey, [
            'q_asl', 'q_asl_open', 'q_origin_region',
            'q_health',
            'military_service', 'beard', 'prayer_in_mosque',
        ], true)) {
            return true;
        }

        if ($userType === 'male' && in_array($normalizedKey, [
            'q_health_status', 'q_veil', 'q_ready_to_move',
            'hijab', 'niqab', 'work_after_marriage',
            'ready_to_move',
        ], true)) {
            return true;
        }

        if ($normalizedLabel !== '') {
            $commonNeedles = [
                'رقم الجوال', 'رقم الهاتف', 'الجوال', 'الهاتف',
                'البريد الالكتروني', 'البريد الاللكتروني', 'الايميل',
            ];

            foreach ($commonNeedles as $needle) {
                if (str_contains($normalizedLabel, $this->normalizeArabicText($needle))) {
                    return true;
                }
            }

            if ($userType === 'female') {
                $needles = [
                    'قبيلي', 'قبلي', 'القبيله', 'القبيلة',
                    'اسم القبيله', 'اسم القبيلة',
                    'المنطقه', 'المنطقة',
                    'الاصل', 'الأصل',
                    'هل تعاني من اي امراض اخري', 'هل تعاني من أي أمراض أخرى',
                    'هل انت محافظ على الصلوات في وقتها', 'هل أنت محافظ على الصلوات في وقتها',
                ];

                foreach ($needles as $needle) {
                    if (str_contains($normalizedLabel, $this->normalizeArabicText($needle))) {
                        return true;
                    }
                }
            }

            if ($userType === 'male') {
                $needles = [
                    'الاستعداد للانتقال', 'الحاله الصحيه', 'الحالة الصحية',
                    'الحجاب', 'النقاب', 'العمل بعد الزواج',
                ];

                foreach ($needles as $needle) {
                    if (str_contains($normalizedLabel, $this->normalizeArabicText($needle))) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    protected function normalizeArabicText(string $value): string
    {
        $value = trim(mb_strtolower($value, 'UTF-8'));

        $replace = [
            'أ' => 'ا',
            'إ' => 'ا',
            'آ' => 'ا',
            'ة' => 'ه',
            'ى' => 'ي',
            'ؤ' => 'و',
            'ئ' => 'ي',
        ];

        $value = strtr($value, $replace);
        return preg_replace('/\s+/u', ' ', $value);
    }

    protected function resolveUserType(User $user): string
    {
        $type = strtolower((string) ($user->type ?? $user->role ?? 'male'));

        if (!in_array($type, ['male', 'female'], true)) {
            $type = 'male';
        }

        return $type;
    }

    protected function normalizeQuestionKey(string $key): string
    {
        return $this->schemaService->canonicalKey($key);
    }

    protected function getAnswerAliases(string $key): array
    {
        return $this->schemaService->aliasesFor($key);
    }

    protected function isMaleOnlyQuestion(string $key): bool
    {
        $key = $this->normalizeQuestionKey($key);

        return in_array($key, [
            'q_asl',
            'q_asl_open',
            'q_origin_region',
            'q_health',
            'military_service',
            'beard',
            'prayer_in_mosque',
        ], true);
    }

    protected function isFemaleOnlyQuestion(string $key): bool
    {
        return in_array($this->normalizeQuestionKey($key), [
            'q_health_status',
            'q_veil',
            'q_ready_to_move',
            'hijab',
            'niqab',
            'work_after_marriage',
            'ready_to_move',
            'sleep_problems',
            'sleep_problems_details',
        ], true);
    }
    protected function getProfileFallbackValue(?User $user, string $key)
    {
        if (!$user) {
            return null;
        }

        $key = $this->normalizeQuestionKey($key);

        try {
            $profile = method_exists($user, 'profile') ? ($user->profile ?? null) : null;
            $profileTable = $profile ? $profile->getTable() : 'user_profiles';

            $profileValue = function (string $field) use ($profile, $profileTable) {
                if (!$profile) {
                    return null;
                }

                if (!Schema::hasColumn($profileTable, $field)) {
                    return null;
                }

                return $profile->{$field} ?? null;
            };

            return match ($key) {
                'q_full_name', 'full_name', 'name' => $user->name ?: $profileValue('full_name'),
                'q_phone', 'phone', 'mobile' => $user->phone,
                'q_email', 'email' => $user->email,
                'q_birth_date', 'birth_date', 'date_of_birth' => $profileValue('birth_date'),
                'q_nationality', 'nationality' => $profileValue('nationality'),
                'q_city', 'city' => $profileValue('city'),
                'q_marital_status', 'marital_status' => $profileValue('marital_status'),
                'q_children_count', 'children_count' => $profileValue('children_count'),
                'q_height', 'height' => $profileValue('height'),
                'q_weight', 'weight' => $profileValue('weight'),
                'parents_status', 'q_parents_status' => $profileValue('parents_status'),
                'sleep_problems', 'q_sleep_problems' => $profileValue('sleep_problems'),
                'non_negotiables', 'q_non_negotiables' => $profileValue('non_negotiables'),
                'partner_preferences', 'q_partner_preferences' => $profileValue('partner_preferences'),
                default => null,
            };
        } catch (\Throwable $e) {
            return null;
        }
    }
    public function destroy(User $user)
    {
        DB::table('users')->where('id', $user->id)->delete();

        try {
            $admins = Admin::superAdmins();
            Notification::send($admins, new AdminPanelNotification(
                'تم حذف مستخدم',
                'تم حذف المستخدم: ' . ($user->name ?? $user->phone),
                route('admin.users.index'),
                ['email' => $user->email, 'phone' => $user->phone, 'role' => $user->role ?? null],
                true
            ));
        } catch (\Throwable $e) {
        }

        return redirect()->route('admin.users.index')->with('success', 'تم حذف المستخدم');
    }

    public function assignAccountManager(Request $request, User $user)
    {
        $request->validate([
            'account_manager_id' => 'nullable|exists:admins,id',
        ]);

        $user->account_manager_id = $request->input('account_manager_id');
        $user->save();

        try {
            $admins = Admin::superAdmins();
            Notification::send($admins, new AdminPanelNotification(
                'تم تعيين مدير حساب',
                'تم تعيين مدير حساب للمستخدم: ' . ($user->name ?? $user->phone),
                route('admin.users.edit', $user->id),
                ['account_manager_id' => $user->account_manager_id],
                true
            ));
        } catch (\Throwable $e) {
        }

        return redirect()->back()->with('success', 'تم تعيين مدير الحساب بنجاح');
    }
}