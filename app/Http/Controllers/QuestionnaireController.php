<?php

namespace App\Http\Controllers;

use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireQuestion;
use App\Models\User;
use App\Services\QuestionnaireSchemaService;
use App\Services\WhatsAppService;
use App\Services\LocationOptionsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class QuestionnaireController extends Controller
{
    public function __construct(
        protected QuestionnaireSchemaService $schema,
        protected LocationOptionsService $locationOptions
    ) {
    }

    public function showTypeSelection()
    {
        $user = Auth::user();
        $selectedType = $this->resolveQuestionnaireType($user);

        if (view()->exists('questionnaire.select_type')) {
            return view('questionnaire.select_type', compact('user', 'selectedType'));
        }

        if (view()->exists('questionnaire.type')) {
            return view('questionnaire.type', compact('user', 'selectedType'));
        }

        return redirect()->route('home')->with('error', 'صفحة اختيار النوع غير موجودة.');
    }

    public function postTypeSelection(Request $request)
    {
        $request->validate([
            'type' => 'required|in:male,female',
        ], [
            'type.required' => 'من فضلك اختر نوع الحساب.',
            'type.in' => 'النوع المختار غير صالح.',
        ]);

        $type = $request->input('type');

        Session::put('questionnaire_type', $type);
        Session::put('questionnaire_step', 0);

        $user = Auth::user();
        if ($user) {
            try {
                if (isset($user->type)) {
                    $user->type = $type;
                    $user->save();
                } elseif (method_exists($user, 'getTable') && Schema::hasColumn($user->getTable(), 'type')) {
                    $user->type = $type;
                    $user->save();
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        return redirect()->route('questionnaire.start');
    }

    public function start(Request $request)
    {
        $user = Auth::user();
        $type = $this->resolveQuestionnaireType($user);

        if (!$type) {
            return redirect()->route('questionnaire.showTypeSelection');
        }

        Session::put('questionnaire_step', 0);

        $params = [];
        if ($request->boolean('only_missing')) {
            $params['only_missing'] = 1;
        }

        return redirect()->route('questionnaire.step', $params);
    }

    public function step(Request $request)
    {
        $user = Auth::user();
        $onlyMissing = $request->boolean('only_missing');
        $type = $this->resolveQuestionnaireType($user);

        if (!$type) {
            return redirect()->route('questionnaire.showTypeSelection');
        }

        $questions = $this->getFlowQuestions($type, $user, $onlyMissing);

        if ($questions->isEmpty()) {
            if ($user) {
                return $this->redirectAfterQuestionnaire($user)
                    ->with('success', 'تم استكمال الاستبيان بالكامل.');
            }

            return redirect()->route('home')->with('error', 'لا توجد أسئلة متاحة حاليًا لهذا النوع.');
        }

        $totalSteps = $questions->count();
        $stepIndex = (int) Session::get('questionnaire_step', 0);
        $stepIndex = max(0, min($stepIndex, max(0, $totalSteps - 1)));
        Session::put('questionnaire_step', $stepIndex);

        $question = $questions[$stepIndex];

        $answersByKey = $this->getAnswersByKey($user);

        [$savedAnswer, $savedOpenAnswer, $savedHealthDiseases, $savedOriginRegion] =
            $this->getSavedAnswerPayload($question, $user);

        $question = $this->applyDynamicLocationOptions($question, $answersByKey);
        $originRegionOptions = $this->getOriginRegionOptions($answersByKey);

        $currentStepNumber = $stepIndex + 1;
        $progressPercent = $totalSteps > 0 ? round(($currentStepNumber / $totalSteps) * 100) : 0;
        $hasPrevious = $stepIndex > 0;

        return view('questionnaire.step', compact(
            'question',
            'stepIndex',
            'currentStepNumber',
            'totalSteps',
            'progressPercent',
            'hasPrevious',
            'onlyMissing',
            'savedAnswer',
            'savedOpenAnswer',
            'savedHealthDiseases',
            'savedOriginRegion',
            'originRegionOptions'
        ));
    }

    public function postStep(Request $request, $id)
    {
        $user = Auth::user();
        $onlyMissing = $request->boolean('only_missing');
        $type = $this->resolveQuestionnaireType($user);

        if (!$type) {
            return redirect()->route('questionnaire.showTypeSelection');
        }

        $question = QuestionnaireQuestion::query()
            ->where('id', $id)
            ->where('type', $type)
            ->where('is_active', 1)
            ->firstOrFail();

        if ($request->input('nav') === 'prev') {
            return $this->goPrevious($type, $user, $onlyMissing);
        }

        $isRequired = (bool) ($question->is_required ?? true);

        $rules = [
            'open_answer' => 'nullable|string|max:1000',
            'origin_region' => 'nullable|string|max:255',
        ];

        if ($question->input_type === 'checkbox') {
            $rules['answer'] = $isRequired ? 'required|array|min:1' : 'nullable|array';
            $rules['answer.*'] = 'nullable|string|max:255';
        } else {
            $rules['answer'] = $isRequired ? 'required' : 'nullable';
        }

        $validated = $request->validate($rules, [
            'answer.required' => 'هذا السؤال مطلوب.',
            'answer.array' => 'صيغة الإجابة غير صحيحة.',
            'answer.min' => 'من فضلك اختر إجابة واحدة على الأقل.',
        ]);

        $answerValue = $validated['answer'] ?? null;
        $openAnswer = $validated['open_answer'] ?? null;
        $originRegion = $validated['origin_region'] ?? null;

        if (is_string($openAnswer)) {
            $openAnswer = trim($openAnswer);
            if ($openAnswer === '') {
                $openAnswer = null;
            }
        }

        if (is_string($originRegion)) {
            $originRegion = trim($originRegion);
            if ($originRegion === '') {
                $originRegion = null;
            }
        }

        if ($this->isCheckboxQuestion($question) && is_array($answerValue)) {
            $answerValue = array_values(array_filter($answerValue, function ($value) {
                return $value !== null && trim((string) $value) !== '';
            }));

            if ($this->containsExclusiveNone($answerValue) && count($answerValue) > 1) {
                return back()->withErrors([
                    'answer' => 'لا يمكن اختيار "لا يوجد" مع خيارات أخرى.',
                ])->withInput();
            }

            if ($this->containsSalim($answerValue)) {
                $answerValue = array_values(array_filter($answerValue, function ($value) {
                    return $this->normalizeArabic((string) $value) === 'سليم';
                }));
            }
        }

        $normalizedSubmission = $this->normalizeAnswerForStorage($question, $answerValue, $openAnswer);
        $answerValue = $normalizedSubmission['answer'];
        $openAnswer = $normalizedSubmission['open_answer'];

        if ($this->questionRequiresOtherDetails($question, $answerValue) && !$openAnswer) {
            return back()->withErrors([
                'open_answer' => 'من فضلك اكتب التفصيل الخاص بخيار غير ذلك.',
            ])->withInput();
        }

        if ($this->isOtherFreeTextNotNeeded($question, $answerValue)) {
            $openAnswer = null;
        }

        if ($this->isOriginQuestion($question)) {
            $isQabili = $this->isQabiliAnswer($answerValue);

            if ($isQabili && (!$openAnswer || trim($openAnswer) === '')) {
                return back()->withErrors([
                    'open_answer' => 'من فضلك اكتب اسم القبيلة',
                ])->withInput();
            }

            if ($isQabili && (!$originRegion || trim($originRegion) === '')) {
                return back()->withErrors([
                    'origin_region' => 'من فضلك اختر المنطقة',
                ])->withInput();
            }

            if (!$isQabili) {
                $originRegion = null;
                $openAnswer = null;
            }
        }

        $this->resetDependentLocationAnswers($question, $user, $answerValue);

        if (!$user) {
            $guestAnswers = Session::get('questionnaire_guest_answers', []);
            $guestAnswers[$question->id] = [
                'question_id' => $question->id,
                'question_key' => $question->question_key,
                'answer' => $answerValue,
                'open_answer' => $openAnswer,
                'origin_region' => $originRegion,
            ];
            Session::put('questionnaire_guest_answers', $guestAnswers);

            return $this->goNext($type, $user, $onlyMissing);
        }

        $questionnaire = Questionnaire::firstOrCreate(
            ['user_id' => $user->id],
            [
                'type' => $type,
                'completed' => 0,
                'current_question_id' => null,
            ]
        );

        if (empty($questionnaire->type)) {
            $questionnaire->type = $type;
            $questionnaire->save();
        }

        $answer = QuestionnaireAnswer::firstOrNew([
            'user_id' => $user->id,
            'question_id' => $question->id,
        ]);

        $answer->questionnaire_id = $questionnaire->id;
        $answer->question_id = $question->id;
        $answer->question_key = $question->question_key;
        $answer->step_index = $question->order_index ?? ((int) Session::get('questionnaire_step', 0) + 1);
        $answer->is_locked = true;
        $answer->user_id = $user->id;
        $answer->answer = is_array($answerValue)
            ? json_encode(array_values($answerValue), JSON_UNESCAPED_UNICODE)
            : (string) $answerValue;

        if ($this->hasAnswerColumn('open_answer')) {
            $answer->open_answer = $openAnswer;
        }

        if ($this->hasAnswerColumn('health_disease')) {
            $answer->health_disease = $this->schema->canonicalKey((string) ($question->question_key ?? '')) === 'q_health'
                ? (is_array($answerValue)
                    ? json_encode(array_values($answerValue), JSON_UNESCAPED_UNICODE)
                    : (is_string($answerValue) && trim($answerValue) !== '' ? trim($answerValue) : null))
                : null;
        }

        $answer->save();

        if ($this->isOriginQuestion($question)) {
            $this->syncOriginCompanionAnswers($user, $questionnaire, $question, $answerValue, $openAnswer, $originRegion);
        }

        return $this->goNext($type, $user, $onlyMissing);
    }

    public function complete()
    {
        if (view()->exists('questionnaire.complete')) {
            return view('questionnaire.complete');
        }

        return redirect()->route('home');
    }

    public function notSupported()
    {
        if (view()->exists('questionnaire.not-supported')) {
            return view('questionnaire.not-supported');
        }

        return redirect()->route('home')->with('error', 'غير مدعوم حالياً.');
    }

    public function showCompleteRegistration()
    {
        $type = Session::get('questionnaire_type');
        $guestAnswers = Session::get('questionnaire_guest_answers', []);

        if (!in_array($type, ['male', 'female'], true) || empty($guestAnswers)) {
            return redirect()->route('questionnaire.showTypeSelection')
                ->with('error', 'من فضلك ابدأ الاستبيان أولاً.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $emailEnabled = (int) ($settings['otp_email_enabled'] ?? 0) === 1;

        return view('questionnaire.complete_registration', compact('emailEnabled'));
    }

    public function postCompleteRegistration(Request $request)
    {
        $type = Session::get('questionnaire_type');
        $guestAnswers = Session::get('questionnaire_guest_answers', []);

        if (!in_array($type, ['male', 'female'], true) || empty($guestAnswers)) {
            return redirect()->route('questionnaire.showTypeSelection')
                ->with('error', 'من فضلك ابدأ الاستبيان أولاً.');
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        $emailEnabled = (int) ($settings['otp_email_enabled'] ?? 0) === 1;

        $rules = [
            'phone' => 'required|string|max:30|unique:users,phone',
            'email' => $emailEnabled
                ? 'required|email|max:255|unique:users,email'
                : 'nullable|email|max:255|unique:users,email',
        ];

        $messages = [
            'phone.required' => 'رقم الواتساب مطلوب.',
            'phone.unique' => 'رقم الواتساب مستخدم بالفعل.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
        ];

        $validated = $request->validate($rules, $messages);

        $phone = $this->normalizePhone((string) $validated['phone']);

        if (!$phone) {
            return back()->withErrors([
                'phone' => 'رقم الواتساب غير صحيح.',
            ])->withInput();
        }

        $email = $emailEnabled && !empty($validated['email'])
            ? trim((string) $validated['email'])
            : null;

        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes((int) config('services.otp.expiry_minutes', 10));
        $user = null;

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $this->guessGuestRegistrantName($guestAnswers),
                'email' => $email,
                'phone' => $phone,
                'type' => $type,
                'role' => $type,
                'source' => 'self',
                'password' => Hash::make(Str::random(24)),
            ]);

            $questionnaire = Questionnaire::create([
                'user_id' => $user->id,
                'type' => $type,
                'completed' => 1,
                'current_question_id' => null,
            ]);

            $questionsById = QuestionnaireQuestion::query()
                ->where('type', $type)
                ->where('is_active', 1)
                ->get()
                ->keyBy('id');

            foreach ($guestAnswers as $questionId => $payload) {
                $questionId = (int) $questionId;
                $question = $questionsById->get($questionId);

                if (!$question) {
                    continue;
                }

                $answerValue = $payload['answer'] ?? null;
                $openAnswer = $payload['open_answer'] ?? null;
                $originRegion = $payload['origin_region'] ?? null;

                $guestPayload = [
                    'questionnaire_id' => $questionnaire->id,
                    'question_key' => $question->question_key,
                    'step_index' => $question->order_index ?? 0,
                    'is_locked' => true,
                    'answer' => is_array($answerValue)
                        ? json_encode(array_values($answerValue), JSON_UNESCAPED_UNICODE)
                        : (string) $answerValue,
                ];

                if ($this->hasAnswerColumn('open_answer')) {
                    $guestPayload['open_answer'] = $openAnswer;
                }

                if ($this->hasAnswerColumn('health_disease')) {
                    $guestPayload['health_disease'] = $this->schema->canonicalKey((string) $question->question_key) === 'q_health'
                        ? (is_array($answerValue)
                            ? json_encode(array_values($answerValue), JSON_UNESCAPED_UNICODE)
                            : (is_string($answerValue) && trim($answerValue) !== '' ? trim($answerValue) : null))
                        : null;
                }

                QuestionnaireAnswer::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'question_id' => $question->id,
                    ],
                    $guestPayload
                );

                if ($this->schema->canonicalKey((string) $question->question_key) === 'q_asl') {
                    $this->syncOriginCompanionAnswers($user, $questionnaire, $question, $answerValue, $openAnswer, $originRegion);
                }
            }

            if (Schema::hasColumn($user->getTable(), 'otp')) {
                $user->otp = $otp;
            }
            if (Schema::hasColumn($user->getTable(), 'otp_code')) {
                $user->otp_code = $otp;
            }
            if (Schema::hasColumn($user->getTable(), 'otp_expires_at')) {
                $user->otp_expires_at = $expiresAt;
            }
            if (Schema::hasColumn($user->getTable(), 'otp_method')) {
                $user->otp_method = 'whatsapp';
            }
            if (Schema::hasColumn($user->getTable(), 'otp_verified_at')) {
                $user->otp_verified_at = null;
            }
            $user->save();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Guest questionnaire registration failed', [
                'type' => $type,
                'phone' => $phone,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'phone' => 'تعذر إنشاء الحساب حالياً. حاول مرة أخرى.',
            ])->withInput();
        }

        Session::forget('questionnaire_guest_answers');
        Session::forget('questionnaire_step');
        Session::put('questionnaire_type', $type);
        Session::put('login_user_id', $user->id);
        Session::put('otp_method', 'whatsapp');

        $otpSent = false;

        try {
            $otpSent = app(WhatsAppService::class)->sendOtp($phone, $otp, $user->name);
        } catch (\Throwable $e) {
            Log::error('Guest questionnaire OTP send threw exception', [
                'user_id' => $user->id,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);
        }

        if (!$otpSent) {
            Log::warning('Guest questionnaire OTP send failed after registration', [
                'user_id' => $user->id,
                'phone' => $phone,
            ]);

            return redirect()->route('auth.verifyOtp')->with([
                'warning' => 'تم إنشاء الحساب بنجاح، لكن تعذر إرسال كود التحقق عبر الواتساب حالياً. يمكنك المحاولة مرة أخرى من زر إعادة الإرسال.',
            ]);
        }

        return redirect()->route('auth.verifyOtp')->with([
            'success' => 'تم إنشاء الحساب وإرسال كود التحقق عبر الواتساب.',
        ]);
    }

    public function loadDynamicOptions(Request $request)
    {
        $type = $request->get('type') ?: $this->resolveQuestionnaireType(Auth::user());
        $key = $request->get('question_key');

        if (!$type) {
            return response()->json(['options' => []]);
        }

        $q = QuestionnaireQuestion::query()
            ->where('type', $type)
            ->where('is_active', 1);

        if ($key) {
            $q->where('question_key', $key);
        }

        $question = $q->orderBy('order_index')->orderBy('id')->first();

        if (!$question) {
            return response()->json(['options' => []]);
        }

        $options = $question->options ?? [];
        if (is_string($options)) {
            $decoded = json_decode($options, true);
            $options = is_array($decoded) ? $decoded : [];
        }

        return response()->json(['options' => $options]);
    }

    private function resolveQuestionnaireType($user): ?string
    {
        if ($user) {
            if (!empty($user->type) && in_array($user->type, ['male', 'female'], true)) {
                return $user->type;
            }

            if (!empty($user->role) && in_array($user->role, ['male', 'female'], true)) {
                return $user->role;
            }
        }

        $type = Session::get('questionnaire_type');
        if (in_array($type, ['male', 'female'], true)) {
            return $type;
        }

        return null;
    }

    private function getSavedAnswerPayload($question, $user): array
    {
        $questionId = (int) $question->id;

        if ($user) {
            $record = QuestionnaireAnswer::query()
                ->where('user_id', $user->id)
                ->where('question_id', $questionId)
                ->first();

            if (!$record) {
                return [null, '', [], ''];
            }

            $answer = $this->schema->extractAnswerValueFromRecord($record, $question->question_key);
            $openAnswer = (string) ($this->schema->normalizeStoredValue($record->open_answer ?? null) ?? '');
            $originRegion = (string) ($this->schema->normalizeStoredValue($record->origin_region ?? ($record->region ?? null)) ?? '');
            $savedHealthDiseases = [];

            if ($this->schema->canonicalKey((string) ($question->question_key ?? '')) === 'q_health') {
                $savedHealth = $this->schema->normalizeStoredValue($record->health_disease ?? null);
                if (is_array($savedHealth)) {
                    $savedHealthDiseases = $savedHealth;
                } elseif (is_string($savedHealth) && trim($savedHealth) !== '') {
                    $savedHealthDiseases = [$savedHealth];
                }
            }

            if ($this->isOriginQuestion($question)) {
                $aslOpenRecord = QuestionnaireAnswer::query()
                    ->where('user_id', $user->id)
                    ->where('question_key', 'q_asl_open')
                    ->first();

                $originRegionRecord = QuestionnaireAnswer::query()
                    ->where('user_id', $user->id)
                    ->where('question_key', 'q_origin_region')
                    ->first();

                $openAnswer = (string) ($this->schema->extractAnswerValueFromRecord($aslOpenRecord, 'q_asl_open') ?? $openAnswer);
                $originRegion = (string) ($this->schema->extractAnswerValueFromRecord($originRegionRecord, 'q_origin_region') ?? $originRegion);
            }

            return [$answer, $openAnswer, $savedHealthDiseases, $originRegion];
        }

        $guestAnswers = Session::get('questionnaire_guest_answers', []);
        $payload = $guestAnswers[$questionId] ?? null;

        if (!$payload) {
            return [null, '', [], ''];
        }

        return [
            $payload['answer'] ?? null,
            $payload['open_answer'] ?? '',
            [],
            $payload['origin_region'] ?? '',
        ];
    }

    private function goPrevious(string $type, $user, bool $onlyMissing = false)
    {
        $questions = $this->getFlowQuestions($type, $user, $onlyMissing);
        $count = $questions->count();

        if ($count <= 0) {
            Session::forget('questionnaire_step');
            return redirect()->route('questionnaire.step');
        }

        $stepIndex = (int) Session::get('questionnaire_step', 0);
        $stepIndex = max(0, $stepIndex - 1);

        if ($stepIndex >= $count) {
            $stepIndex = $count - 1;
        }

        Session::put('questionnaire_step', $stepIndex);

        $params = [];
        if ($onlyMissing) {
            $params['only_missing'] = 1;
        }

        return redirect()->route('questionnaire.step', $params);
    }

    private function goNext(string $type, $user, bool $onlyMissing = false)
    {
        $questions = $this->getFlowQuestions($type, $user, $onlyMissing);
        $count = $questions->count();
        $stepIndex = (int) Session::get('questionnaire_step', 0) + 1;

        if ($stepIndex >= $count) {
            Session::forget('questionnaire_step');

            if ($user) {
                $questionnaire = Questionnaire::where('user_id', $user->id)->first();
                if ($questionnaire) {
                    $questionnaire->completed = 1;
                    $questionnaire->current_question_id = null;
                    $questionnaire->save();
                }
            }

            if (!$user) {
                return redirect()->route('questionnaire.completeRegistration')
                    ->with('success', 'تم حفظ الإجابات. أكمل إنشاء الحساب لإرسال كود التحقق.');
            }

            return $this->redirectAfterQuestionnaire($user)
                ->with('success', 'تم استكمال الاستبيان بالكامل.');
        }

        Session::put('questionnaire_step', $stepIndex);

        if ($user) {
            $nextQuestion = $questions[$stepIndex] ?? null;
            $questionnaire = Questionnaire::where('user_id', $user->id)->first();
            if ($questionnaire && $nextQuestion) {
                $questionnaire->current_question_id = $nextQuestion->id;
                $questionnaire->completed = 0;
                $questionnaire->save();
            }
        }

        $params = [];
        if ($onlyMissing) {
            $params['only_missing'] = 1;
        }

        return redirect()->route('questionnaire.step', $params);
    }

    private function redirectAfterQuestionnaire($user)
    {
        $type = $this->resolveQuestionnaireType($user);

        if ($type === 'female') {
            return redirect()->route('female.profile.edit');
        }

        return redirect()->route('male.profile.edit');
    }

    private function getFlowQuestions(string $type, $user, bool $onlyMissing = false)
    {
        $questions = $this->schema->loadQuestionsForType($type)->values();

        if ($questions->isEmpty()) {
            return $questions;
        }

        $answersByKey = $this->getAnswersByKey($user);
        $questions = $this->applyConditionalVisibility($questions, $answersByKey);

        if ($onlyMissing && $user) {
            $questions = $questions->filter(function ($question) use ($answersByKey) {
                $required = (bool) ($question->is_required ?? true);
                if (!$required) {
                    return true;
                }

                $key = $this->schema->canonicalKey((string) ($question->question_key ?? ''));
                return !$this->schema->hasMeaningfulAnswer($answersByKey[$key] ?? null);
            })->values();
        }

        return $questions->values();
    }

    private function getAnswersByKey($user): array
    {
        $answers = [];

        if ($user) {
            $records = QuestionnaireAnswer::query()
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->get();

            foreach ($records as $record) {
                $key = $this->schema->canonicalKey((string) ($record->question_key ?? ''));
                if ($key === '' || array_key_exists($key, $answers)) {
                    continue;
                }

                $answers[$key] = $this->schema->extractAnswerValueFromRecord($record, $key);
            }

            return $answers;
        }

        $guestAnswers = Session::get('questionnaire_guest_answers', []);

        $allQuestions = QuestionnaireQuestion::query()
            ->where('is_active', 1)
            ->get(['id', 'question_key'])
            ->keyBy('id');

        foreach ($guestAnswers as $questionId => $payload) {
            if (isset($allQuestions[$questionId])) {
                $key = $this->schema->canonicalKey((string) $allQuestions[$questionId]->question_key);
                $answers[$key] = $payload['answer'] ?? null;
            }
        }

        return $answers;
    }

    private function applyConditionalVisibility($questions, array $answersByKey)
    {
        $type = $this->resolveQuestionnaireType(Auth::user()) ?: Session::get('questionnaire_type', 'male');

        return $questions->filter(function ($question) use ($answersByKey, $type, $questions) {
            $key = $this->schema->canonicalKey((string) ($question->question_key ?? ''));
            return $this->schema->shouldDisplayQuestion($key, $type, $answersByKey, $questions);
        })->values();
    }


    private function applyDynamicLocationOptions($question, array $answersByKey)
    {
        $questionKey = $this->schema->canonicalKey((string) ($question->question_key ?? ''));
        $nationality = $answersByKey['q_nationality'] ?? null;
        $region = $answersByKey['q_region'] ?? null;

        if ($questionKey === 'q_region') {
            $regions = $this->locationOptions->getRegionsForNationality($nationality);
            if (!empty($regions)) {
                $question->options = $regions;
            }
        }

        if ($questionKey === 'q_city') {
            $cities = $this->locationOptions->getCitiesForNationalityAndRegion($nationality, $region);
            if (!empty($cities)) {
                $question->options = $cities;
            }
        }

        return $question;
    }

    private function getOriginRegionOptions(array $answersByKey): array
    {
        $nationality = $answersByKey['q_nationality'] ?? null;
        $regions = $this->locationOptions->getRegionsForNationality($nationality);

        return !empty($regions) ? array_values($regions) : [];
    }

    private function resetDependentLocationAnswers($question, $user, $answerValue): void
    {
        $questionKey = $this->schema->canonicalKey((string) ($question->question_key ?? ''));

        if ($questionKey === 'q_nationality') {
            $this->clearLocationAnswers($user, ['q_region', 'q_city', 'q_origin_region']);
            return;
        }

        if ($questionKey === 'q_region') {
            $this->clearLocationAnswers($user, ['q_city']);
        }
    }

    private function clearLocationAnswers($user, array $questionKeys): void
    {
        if ($user) {
            QuestionnaireAnswer::query()
                ->where('user_id', $user->id)
                ->whereIn('question_key', $questionKeys)
                ->delete();

            return;
        }

        $guestAnswers = Session::get('questionnaire_guest_answers', []);
        if (empty($guestAnswers)) {
            return;
        }

        $allQuestions = QuestionnaireQuestion::query()
            ->whereIn('question_key', $questionKeys)
            ->get(['id', 'question_key'])
            ->keyBy('id');

        foreach ($guestAnswers as $questionId => $payload) {
            $questionRow = $allQuestions->get((int) $questionId);
            if (!$questionRow) {
                continue;
            }

            unset($guestAnswers[$questionId]);
        }

        Session::put('questionnaire_guest_answers', $guestAnswers);
    }

    private function syncOriginCompanionAnswers($user, $questionnaire, $originQuestion, $answerValue, ?string $openAnswer, ?string $originRegion): void
    {
        $isQabili = $this->isQabiliAnswer($answerValue);

        $aslOpenRecord = QuestionnaireAnswer::query()
            ->where('user_id', $user->id)
            ->where('question_key', 'q_asl_open');

        $regionRecord = QuestionnaireAnswer::query()
            ->where('user_id', $user->id)
            ->where('question_key', 'q_origin_region');

        if (!$isQabili) {
            $aslOpenRecord->delete();
            $regionRecord->delete();
            return;
        }

        if ($openAnswer && trim($openAnswer) !== '') {
            QuestionnaireAnswer::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'question_key' => 'q_asl_open',
                ],
                [
                    'questionnaire_id' => $questionnaire->id,
                    'question_id' => $originQuestion->id,
                    'answer' => trim($openAnswer),
                    'step_index' => $originQuestion->order_index ?? 0,
                    'is_locked' => true,
                    'user_id' => $user->id,
                ]
            );
        } else {
            $aslOpenRecord->delete();
        }

        if ($originRegion && trim($originRegion) !== '') {
            $regionQuestion = QuestionnaireQuestion::query()
                ->where('type', $originQuestion->type)
                ->where('question_key', 'q_origin_region')
                ->first();

            QuestionnaireAnswer::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'question_key' => 'q_origin_region',
                ],
                [
                    'questionnaire_id' => $questionnaire->id,
                    'question_id' => $regionQuestion?->id ?? $originQuestion->id,
                    'answer' => trim($originRegion),
                    'step_index' => $regionQuestion?->order_index ?? ($originQuestion->order_index ?? 0),
                    'is_locked' => true,
                    'user_id' => $user->id,
                ]
            );
        } else {
            $regionRecord->delete();
        }
    }

    private function isCheckboxQuestion($question): bool
    {
        return ($question->input_type ?? '') === 'checkbox';
    }

    private function containsExclusiveNone(array $values): bool
    {
        foreach ($values as $value) {
            if ($this->normalizeArabic((string) $value) === 'لا يوجد') {
                return true;
            }
        }

        return false;
    }

    private function containsSalim(array $values): bool
    {
        foreach ($values as $value) {
            if ($this->normalizeArabic((string) $value) === 'سليم') {
                return true;
            }
        }

        return false;
    }



    private function normalizeReligionAnswerValue($value, $openAnswer = null): ?string
    {
        $knownMap = [
            $this->normalizeArabic('محافظ على الصلوات في وقتها') => 'محافظ على الصلوات في وقتها',
            $this->normalizeArabic('محافظة على الصلوات في وقتها') => 'محافظة على الصلوات في وقتها',
            $this->normalizeArabic('أصلي أغلب الفروض') => 'أصلي أغلب الفروض',
            $this->normalizeArabic('اصلي اغلب الفروض') => 'أصلي أغلب الفروض',
            $this->normalizeArabic('أصلي بعض الفروض') => 'أصلي بعض الفروض',
            $this->normalizeArabic('اصلي بعض الفروض') => 'أصلي بعض الفروض',
            $this->normalizeArabic('لا أصلي') => 'لا أصلي',
            $this->normalizeArabic('لا اصلي') => 'لا أصلي',
        ];

        foreach ([$value, $openAnswer] as $candidate) {
            if (!is_string($candidate)) {
                continue;
            }
            $normalized = $this->normalizeArabic($candidate);
            if (isset($knownMap[$normalized])) {
                return $knownMap[$normalized];
            }
        }

        return null;
    }

    private function normalizeAnswerForStorage($question, $answerValue, ?string $openAnswer): array
    {
        $normalizedOpen = $openAnswer !== null ? trim((string) $openAnswer) : null;
        if ($normalizedOpen === '') {
            $normalizedOpen = null;
        }

        $supportsOther = $this->questionSupportsOtherOption($question);
        $canonicalKey = $this->schema->canonicalKey((string) ($question->question_key ?? ''));

        if ($canonicalKey === 'q_religion') {
            $normalizedReligion = $this->normalizeReligionAnswerValue($answerValue, $normalizedOpen);
            if ($normalizedReligion !== null) {
                return [
                    'answer' => $normalizedReligion,
                    'open_answer' => null,
                ];
            }
        }

        if (!$supportsOther) {
            return [
                'answer' => $answerValue,
                'open_answer' => $normalizedOpen,
            ];
        }

        if (is_array($answerValue)) {
            $answerValue = array_values(array_filter(array_map(function ($item) {
                return trim((string) $item);
            }, $answerValue), fn ($item) => $item !== ''));

            $optionLabels = $this->normalizedQuestionOptionLabels($question);
            $containsOther = false;

            foreach ($answerValue as $index => $item) {
                [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($item);
                if ($isExplicitOther) {
                    $answerValue[$index] = 'غير ذلك';
                    $containsOther = true;
                    if (!$normalizedOpen && $explicitOtherText !== '') {
                        $normalizedOpen = $explicitOtherText;
                    }
                    continue;
                }

                if (!in_array($this->normalizeArabic($item), $optionLabels, true)) {
                    $answerValue[$index] = 'غير ذلك';
                    $containsOther = true;
                    if (!$normalizedOpen) {
                        $normalizedOpen = $item;
                    }
                }
            }

            $answerValue = array_values(array_unique($answerValue));

            if (!$containsOther) {
                $normalizedOpen = null;
            }

            return [
                'answer' => $answerValue,
                'open_answer' => $normalizedOpen,
            ];
        }

        $scalar = $answerValue !== null ? trim((string) $answerValue) : null;
        if ($scalar === '') {
            $scalar = null;
        }

        if ($scalar === null) {
            return [
                'answer' => null,
                'open_answer' => null,
            ];
        }

        [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($scalar);
        $optionLabels = $this->normalizedQuestionOptionLabels($question);

        if ($isExplicitOther) {
            return [
                'answer' => 'غير ذلك',
                'open_answer' => $normalizedOpen ?: ($explicitOtherText !== '' ? $explicitOtherText : null),
            ];
        }

        if (in_array($this->normalizeArabic($scalar), $optionLabels, true)) {
            return [
                'answer' => $scalar,
                'open_answer' => null,
            ];
        }

        return [
            'answer' => 'غير ذلك',
            'open_answer' => $normalizedOpen ?: $scalar,
        ];
    }

    private function questionRequiresOtherDetails($question, $answerValue): bool
    {
        if (!$this->questionSupportsOtherOption($question)) {
            return false;
        }

        $values = is_array($answerValue) ? $answerValue : [$answerValue];
        foreach ($values as $value) {
            if (in_array($this->normalizeArabic((string) $value), $this->normalizedOtherWords(), true)) {
                return true;
            }
        }

        return false;
    }

    private function questionSupportsOtherOption($question): bool
    {
        return in_array($this->normalizeArabic('غير ذلك'), $this->normalizedQuestionOptionLabels($question), true);
    }

    private function normalizedQuestionOptionLabels($question): array
    {
        $options = $question->options ?? [];

        if (is_string($options)) {
            $decoded = json_decode($options, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $options = $decoded;
            }
        }

        if (!is_array($options)) {
            return [];
        }

        $labels = [];
        foreach ($options as $option) {
            if (is_array($option)) {
                foreach (['label', 'text', 'name', 'value'] as $field) {
                    if (!empty($option[$field])) {
                        $labels[] = $this->normalizeArabic((string) $option[$field]);
                    }
                }
                continue;
            }

            $labels[] = $this->normalizeArabic((string) $option);
        }

        return array_values(array_unique(array_filter($labels)));
    }

    private function splitOtherAnswer(?string $value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [false, ''];
        }

        if (preg_match('/^غير\s*ذلك\s*[:：-]\s*(.+)$/u', $value, $matches)) {
            return [true, trim((string) ($matches[1] ?? ''))];
        }

        if (in_array($this->normalizeArabic($value), $this->normalizedOtherWords(), true)) {
            return [true, ''];
        }

        return [false, ''];
    }

    private function normalizedOtherWords(): array
    {
        static $words = null;
        if ($words !== null) {
            return $words;
        }

        $words = array_map([$this, 'normalizeArabic'], ['غير ذلك', 'غير ذالك', 'أخرى', 'اخرى', 'other']);
        return $words;
    }

    private function isOtherFreeTextNotNeeded($question, $answerValue): bool
    {
        if ($this->isOriginQuestion($question) && $this->isQabiliAnswer($answerValue)) {
            return false;
        }

        $otherWords = ['غير ذلك', 'غير ذالك', 'أخرى', 'اخرى', 'other'];
        $normalizedOtherWords = array_map([$this, 'normalizeArabic'], $otherWords);

        if (is_array($answerValue)) {
            foreach ($answerValue as $value) {
                if (in_array($this->normalizeArabic((string) $value), $normalizedOtherWords, true)) {
                    return false;
                }
            }
            return true;
        }

        return !in_array($this->normalizeArabic((string) $answerValue), $normalizedOtherWords, true);
    }

    private function isOriginQuestion($question): bool
    {
        $key = $this->schema->canonicalKey((string) ($question->question_key ?? ''));
        return $key === 'q_asl';
    }

    private function isQabiliAnswer($answerValue): bool
    {
        return $this->schema->isQabiliAnswer($answerValue);
    }

    private function hasAnswerColumn(string $column): bool
    {
        try {
            return Schema::hasColumn((new QuestionnaireAnswer())->getTable(), $column);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function normalizeArabic(string $value): string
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

    private function guessGuestRegistrantName(array $guestAnswers): string
    {
        $questionIds = array_keys($guestAnswers);

        $questions = QuestionnaireQuestion::query()
            ->whereIn('id', $questionIds)
            ->get(['id', 'question_key'])
            ->keyBy('id');

        foreach ($guestAnswers as $questionId => $payload) {
            $question = $questions->get((int) $questionId);
            $canonicalKey = $this->schema->canonicalKey((string) ($question->question_key ?? ($payload['question_key'] ?? '')));

            if ($canonicalKey !== 'q_full_name') {
                continue;
            }

            $answer = $payload['answer'] ?? null;
            $name = is_array($answer) ? implode(' ', array_filter($answer)) : trim((string) $answer);

            if ($name !== '') {
                return mb_substr($name, 0, 255);
            }
        }

        return $type = Session::get('questionnaire_type') === 'female' ? 'مستخدمة جديدة' : 'مستخدم جديد';
    }

    private function normalizePhone(string $phone): ?string
    {
        $normalized = app(WhatsAppService::class)->normalizePhoneNumber($phone);

        if (!$normalized['valid']) {
            return null;
        }

        return $normalized['display_number'];
    }
}
