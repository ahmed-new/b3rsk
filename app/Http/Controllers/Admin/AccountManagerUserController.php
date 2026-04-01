<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireQuestion;
use App\Models\User;
use App\Services\ProfileCompletionService;
use App\Services\QuestionnaireSchemaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AccountManagerUserController extends Controller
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
        $usersQuery = User::query();

        $this->scopeToManagedPortfolio($usersQuery);
        $this->applyUserFilters($usersQuery, $request);

        $users = $usersQuery
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.account_manager.users.index', [
            'users' => $users,
            'pageMode' => 'portfolio',
            'stats' => $this->buildPageStats('portfolio'),
        ]);
    }

    public function supervisedUsers(Request $request)
    {
        $usersQuery = User::query();

        $this->scopeToSupervisedUsers($usersQuery);
        $this->applyUserFilters($usersQuery, $request);

        $users = $usersQuery
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.account_manager.users.index', [
            'users' => $users,
            'pageMode' => 'supervised',
            'stats' => $this->buildPageStats('supervised'),
        ]);
    }

    public function create(Request $request)
    {
        $data = $this->buildCreateViewData($request);

        $candidateViews = [
            'admin.account_manager.users.create',
            'admin.users.create',
            'users.create',
        ];

        foreach ($candidateViews as $view) {
            if (view()->exists($view)) {
                return view($view, $data);
            }
        }

        abort(404, 'Create view not found.');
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

    $cleanPhone = preg_replace('/[^\d+]/', '', (string) $validated['phone']);
    if (!$cleanPhone || !str_starts_with($cleanPhone, '+')) {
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
    $originRegionKey = 'q_origin_region';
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

    $isSingle = in_array($maritalNorm, ['أعزب', 'اعزب', 'عزباء'], true);
    if ($isSingle) {
        unset($answersInput[$childrenKey]);
    }

    if (!$isQabili && isset($openInput[$tribalKey])) {
        $openInput[$tribalKey] = null;
    }

    $finalName = $name ?: 'بدون اسم';
    $randomPassword = bin2hex(random_bytes(6));
    $accountManagerId = auth('admin')->id();

    DB::transaction(function () use (
        $finalName,
        $email,
        $cleanPhone,
        $type,
        $randomPassword,
        $accountManagerId,
        $answersInput,
        $openInput,
        $originRegionKey,
        $isQabili
    ) {
        $user = User::create([
            'name' => $finalName,
            'email' => $email,
            'phone' => $cleanPhone,
            'role' => $type,
            'password' => bcrypt($randomPassword),
            'account_manager_id' => $accountManagerId,
        ]);

        $questionnaireId = null;

        if (\Illuminate\Support\Facades\Schema::hasTable('questionnaires')) {
            $questionnaireId = DB::table('questionnaires')->insertGetId([
                'user_id' => $user->id,
                'type' => $type,
                'completed' => 1,
                'current_question_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (!$questionnaireId) {
            throw new \RuntimeException('تعذر إنشاء سجل questionnaire للمستخدم الجديد.');
        }

        $questions = QuestionnaireQuestion::where('type', $type)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get()
            ->keyBy('question_key');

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

            if ($qkey === $originRegionKey && !$isQabili) {
                continue;
            }

            $question = $questions[$qkey];
            $stepIndex = (int) ($question->step_index ?? $question->order_index ?? 0);

            $normalizedValue = is_array($value)
                ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE)
                : (string) $value;

            $otherAnswer = $openInput[$qkey] ?? null;
            $otherAnswer = is_string($otherAnswer) ? trim($otherAnswer) : $otherAnswer;
            if ($otherAnswer === '') {
                $otherAnswer = null;
            }

            QuestionnaireAnswer::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'questionnaire_id' => $questionnaireId,
                    'question_id' => $question->id,
                ],
                [
                    'question_key' => $question->question_key ?? $qkey,
                    'question_text' => $question->text ?? '',
                    'answer' => $normalizedValue,
                    'other_answer' => $otherAnswer,
                    'questionnaire_id' => $questionnaireId,
                    'step_index' => $stepIndex,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    });

    return redirect()
        ->route('admin.account.users')
        ->with('success', 'تم إنشاء المستخدم بنجاح وإضافته إلى قائمة الأكاونت مانجر.');
}

    public function edit($id)
    {
        $user = User::query()->findOrFail($id);
        $this->authorizeManagedUser($user);

        $flatQuestions = $this->appendVirtualSurveyQuestions($this->getSurveyQuestionsFlat(), $user);
        $surveyQuestions = $this->buildSurveyQuestionsForBlade($flatQuestions, $user);

        $this->cleanupLegacySurveyAnswers($user, $flatQuestions);
        $rawAnswers = $this->getUserSurveyAnswers($user);
        $answerMap = $this->buildAnswerMap($flatQuestions, $rawAnswers, $user);
        $surveyAnswers = $this->buildSurveyAnswersForBlade(
            $answerMap,
            $this->indexRawSurveyAnswersByKey($rawAnswers, $flatQuestions)
        );

        $conditionalState = $this->resolveConditionalState($answerMap, $flatQuestions);
        $completionBreakdown = $this->profileCompletionService->calculateForUser($user);
        $profileCompletion = (float) ($completionBreakdown['overall_percentage'] ?? $completionBreakdown['percentage'] ?? 0);
        $questionnaireCompletionPercent = (float) ($completionBreakdown['questionnaire_percentage'] ?? 0);
        $profileExtrasCompletionPercent = (float) ($completionBreakdown['profile_percentage'] ?? 0);

        $profile = null;
        try {
            $profile = $user->profile ?? null;
        } catch (\Throwable $e) {
            $profile = null;
        }

        return view('admin.account_manager.users.edit', [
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
        $this->authorizeManagedUser($user);

        $flatQuestions = $this->appendVirtualSurveyQuestions($this->getSurveyQuestionsFlat(), $user);
        $this->cleanupLegacySurveyAnswers($user, $flatQuestions);
        $rawAnswers = $this->getUserSurveyAnswers($user);
        $indexedRawAnswers = $this->indexRawSurveyAnswersByKey($rawAnswers, $flatQuestions);
        $existingAnswerMap = $this->buildAnswerMap($flatQuestions, $rawAnswers, $user);

        $submittedAnswers = $request->input('survey_answers', $request->input('answers', []));
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        $submittedOtherAnswers = $request->input('survey_other_answers', []);
        if (!is_array($submittedOtherAnswers)) {
            $submittedOtherAnswers = [];
        }

        $submittedOriginRegions = $request->input('survey_origin_regions', []);
        if (!is_array($submittedOriginRegions)) {
            $submittedOriginRegions = [];
        }

        $mergedAnswerMap = $existingAnswerMap;

        foreach ($submittedAnswers as $key => $value) {
            $mergedAnswerMap[$key] = $this->normalizeSubmittedValue($value);
        }

        $conditionalState = $this->resolveConditionalState($mergedAnswerMap, $flatQuestions);
        $userType = $this->resolveUserType($user);

        DB::transaction(function () use ($request, $user, $flatQuestions, $submittedAnswers, $submittedOtherAnswers, $submittedOriginRegions, $conditionalState, $userType, $indexedRawAnswers) {
            $this->updateBasicProfileData($request, $user);
            $this->purgeHiddenConditionalAnswers($user, $conditionalState, $userType);

            foreach ($flatQuestions as $question) {
                $key = $question['key'];

                if ($this->shouldHideQuestion($key, $conditionalState, $userType)) {
                    continue;
                }

                $canonicalKey = $this->normalizeQuestionKey((string) $key);
                $hasExistingRecord = $indexedRawAnswers->has($canonicalKey);

                if ($hasExistingRecord) {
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
                $otherAnswer = $this->normalizeSubmittedValue($submittedOtherAnswers[$key] ?? null);
                $originRegion = $this->normalizeSubmittedValue($submittedOriginRegions[$key] ?? null);
                $this->storeUserSurveyAnswer($user, $question, $normalized, $otherAnswer, $originRegion);
            }
        });

        return redirect()
            ->back()
            ->with('success', 'تم تحديث بيانات المستخدم والاستبيان بنجاح.');
    }

    public function downloadImportTemplate(string $role = 'male')
    {
        $role = $this->normalizeImportRole($role);
        $columns = $this->buildImportTemplateColumns($role);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $dataSheet = $spreadsheet->getActiveSheet();
        $dataSheet->setTitle('البيانات');

        foreach ($columns as $index => $column) {
            $columnIndex = $index + 1;
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex);
            $cell = $columnLetter . '1';

            $dataSheet->setCellValue($cell, $column['label']);
            $dataSheet->getStyle($cell)->getFont()->setBold(true);
            $dataSheet->getStyle($cell)->getAlignment()->setWrapText(true);
            $dataSheet->getColumnDimension($columnLetter)->setWidth(max(18, min(42, mb_strlen((string) $column['label']) + 6)));
        }

        if (!empty($columns)) {
            $lastColumnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($columns));
            $dataSheet->freezePane('A2');
            $dataSheet->setAutoFilter('A1:' . $lastColumnLetter . '1');
        }

        $instructionsSheet = $spreadsheet->createSheet();
        $instructionsSheet->setTitle('التعليمات');
        $instructionsSheet->setCellValue('A1', 'تعليمات استيراد المستخدمين - ' . ($role === 'female' ? 'النساء' : 'الرجال'));
        $instructionsSheet->setCellValue('A3', '1) املأ البيانات داخل شيت "البيانات" فقط.');
        $instructionsSheet->setCellValue('A4', '2) لكل نوع قالب مختلف، لذلك استخدم قالب الرجال للرجال وقالب النساء للنساء فقط.');
        $instructionsSheet->setCellValue('A5', '3) رقم الجوال يجب أن يكون بصيغة دولية مثل +201001234567 أو 201001234567.');
        $instructionsSheet->setCellValue('A6', '4) إذا كان السؤال يسمح بأكثر من اختيار، افصل القيم بفاصلة عربية أو إنجليزية.');
        $instructionsSheet->setCellValue('A7', '5) عند وجود عمود "تفصيل غير ذلك" املأه فقط إذا اخترت "غير ذلك" في السؤال الأساسي.');
        $instructionsSheet->setCellValue('A8', '6) للرجال: إذا كانت إجابة الأصل "قبيلي" املأ أيضًا اسم القبيلة ومنطقة الأصل.');
        $instructionsSheet->setCellValue('A10', 'العمود');
        $instructionsSheet->setCellValue('B10', 'الوصف');
        $instructionsSheet->setCellValue('C10', 'النوع');
        $instructionsSheet->setCellValue('D10', 'الخيارات المتاحة / الملاحظات');

        foreach (['A10', 'B10', 'C10', 'D10'] as $headerCell) {
            $instructionsSheet->getStyle($headerCell)->getFont()->setBold(true);
        }

        $instructionRow = 11;
        foreach ($columns as $column) {
            $instructionsSheet->setCellValue('A' . $instructionRow, $column['label']);
            $instructionsSheet->setCellValue('B' . $instructionRow, $column['description'] ?? '');
            $instructionsSheet->setCellValue('C' . $instructionRow, $column['input_type'] ?? 'text');
            $instructionsSheet->setCellValue('D' . $instructionRow, $column['options_text'] ?? '');
            $instructionRow++;
        }

        foreach (range('A', 'D') as $letter) {
            $instructionsSheet->getColumnDimension($letter)->setWidth($letter === 'D' ? 60 : 34);
        }
        $instructionsSheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $instructionsSheet->getStyle('A1:D' . max(10, $instructionRow))->getAlignment()->setWrapText(true);

        $fileName = 'users_import_template_' . $role . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importUsers(Request $request, string $role = 'male')
    {
        $role = $this->normalizeImportRole($role);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls'],
        ], [
            'file.required' => 'من فضلك اختر ملفًا للاستيراد.',
            'file.mimes' => 'صيغة الملف غير مدعومة. استخدم CSV أو Excel.',
        ]);

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->file('file')->getRealPath());
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.account.users')
                ->with('error', 'تعذر قراءة ملف Excel. تأكد أن الملف سليم ولم يتم حفظه بصيغة غير مدعومة.');
        }

        $sheet = $spreadsheet->getSheetByName('البيانات') ?: $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) < 2) {
            return redirect()
                ->route('admin.account.users')
                ->with('error', 'الملف لا يحتوي على أي صفوف بيانات قابلة للاستيراد.');
        }

        $headerRow = array_shift($rows);
        $headerMap = $this->buildImportHeaderAliasMap($role);
        $resolvedColumns = [];

        foreach ($headerRow as $columnLetter => $heading) {
            $resolvedColumns[$columnLetter] = $this->resolveImportColumnKey((string) $heading, $headerMap);
        }

        if (!in_array('phone', $resolvedColumns, true)) {
            return redirect()
                ->route('admin.account.users')
                ->with('error', 'لم أتعرف على عمود رقم الجوال داخل الملف. استخدم القالب الرسمي ثم أعد الرفع.');
        }

        $successCount = 0;
        $errors = [];

        foreach ($rows as $excelRowNumber => $row) {
            $payload = [];
            $hasAnyValue = false;

            foreach ($resolvedColumns as $columnLetter => $resolvedKey) {
                if (!$resolvedKey) {
                    continue;
                }

                $value = $row[$columnLetter] ?? null;
                if (is_string($value)) {
                    $value = trim($value);
                }

                if ($value === null || $value === '') {
                    continue;
                }

                $hasAnyValue = true;
                $payload[$resolvedKey] = $value;
            }

            if (!$hasAnyValue) {
                continue;
            }

            try {
                $this->createManagedUserFromImportPayload($role, $payload);
                $successCount++;
            } catch (\Throwable $e) {
                $errors[] = 'الصف ' . ($excelRowNumber + 1) . ': ' . $e->getMessage();
            }
        }

        if ($successCount === 0 && empty($errors)) {
            return redirect()
                ->route('admin.account.users')
                ->with('error', 'لم يتم العثور على أي صفوف بيانات فعلية داخل الملف.');
        }

        $message = $successCount > 0
            ? 'تم استيراد ' . $successCount . ' مستخدم بنجاح.'
            : 'لم يتم استيراد أي مستخدم من الملف.';

        $redirect = redirect()->route('admin.account.users');

        if (!empty($errors)) {
            $redirect = $redirect->with('import_errors', $errors);
            if ($successCount === 0) {
                $redirect = $redirect->with('error', 'فشل استيراد كل الصفوف. راجع تفاصيل الأخطاء بالأسفل.');
            }
        }

        if ($successCount > 0) {
            $redirect = $redirect->with('success', $message . (!empty($errors) ? ' وبعض الصفوف تم تجاوزها لوجود أخطاء.' : ''));
        }

        return $redirect;
    }

    protected function normalizeImportRole(string $role): string
    {
        $role = strtolower(trim($role));
        return in_array($role, ['male', 'female'], true) ? $role : 'male';
    }

    protected function getImportQuestionsForRole(string $role): Collection
    {
        return QuestionnaireQuestion::query()
            ->where('type', $role)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();
    }

    protected function buildImportTemplateColumns(string $role): array
    {
        $columns = [
            [
                'key' => 'name',
                'label' => 'الاسم الكامل [name]',
                'description' => 'اسم المستخدم الذي سيتم إنشاؤه داخل النظام.',
                'input_type' => 'text',
                'options_text' => 'مطلوب',
            ],
            [
                'key' => 'phone',
                'label' => 'رقم الجوال الدولي [phone]',
                'description' => 'يجب أن يكون فريدًا، ويفضل بصيغة +201001234567.',
                'input_type' => 'tel',
                'options_text' => 'مطلوب',
            ],
            [
                'key' => 'email',
                'label' => 'البريد الإلكتروني [email]',
                'description' => 'اختياري، لكن إذا تم إدخاله يجب أن يكون فريدًا.',
                'input_type' => 'email',
                'options_text' => 'اختياري',
            ],
        ];

        foreach ($this->getImportQuestionsForRole($role) as $question) {
            $key = $this->normalizeQuestionKey((string) ($question->question_key ?? ''));
            if (in_array($key, ['q_full_name'], true)) {
                continue;
            }

            $options = $this->decodeImportQuestionOptions($question->options ?? null);
            $inputType = (string) ($question->input_type ?? 'text');
            $optionsText = empty($options) ? '' : implode(' | ', array_map(fn ($item) => (string) $item, $options));

            if ($inputType === 'checkbox' || (bool) ($question->allow_multiple ?? false)) {
                $optionsText = trim($optionsText . ' | يمكن كتابة أكثر من اختيار مفصولًا بفاصلة');
            }

            $columns[] = [
                'key' => $key,
                'label' => ($question->text ?? $key) . ' [' . $key . ']',
                'description' => 'سؤال الاستبيان الأساسي.',
                'input_type' => $inputType,
                'options_text' => $optionsText,
            ];

            if ($this->questionNeedsImportOtherColumn($key, $options)) {
                $columns[] = [
                    'key' => $key . '__other',
                    'label' => ($question->text ?? $key) . ' - تفصيل غير ذلك [' . $key . '__other]',
                    'description' => 'اكتب التفصيل فقط عند اختيار "غير ذلك" في السؤال الأساسي.',
                    'input_type' => 'text',
                    'options_text' => 'اختياري حسب الإجابة',
                ];
            }

            if ($key === 'q_asl') {
                $columns[] = [
                    'key' => 'q_asl_open',
                    'label' => 'اسم القبيلة [q_asl_open]',
                    'description' => 'يُملأ فقط إذا كانت إجابة الأصل "قبيلي".',
                    'input_type' => 'text',
                    'options_text' => 'اختياري حسب الإجابة',
                ];
                $columns[] = [
                    'key' => 'q_origin_region',
                    'label' => 'منطقة الأصل / القبيلة [q_origin_region]',
                    'description' => 'يُملأ فقط إذا كانت إجابة الأصل "قبيلي".',
                    'input_type' => 'select',
                    'options_text' => 'منطقة الرياض | منطقة مكة المكرمة | منطقة المدينة المنورة | منطقة القصيم | المنطقة الشرقية | منطقة عسير | منطقة تبوك | منطقة حائل | منطقة الحدود الشمالية | منطقة جازان | منطقة نجران | منطقة الباحة | منطقة الجوف',
                ];
            }
        }

        return $columns;
    }

    protected function buildImportHeaderAliasMap(string $role): array
    {
        $map = [];
        $questions = $this->getImportQuestionsForRole($role)->keyBy('question_key');

        foreach ($this->buildImportTemplateColumns($role) as $column) {
            $key = (string) $column['key'];
            $aliases = [$key, (string) ($column['label'] ?? '')];

            if ($key === 'name') {
                $aliases = array_merge($aliases, ['الاسم', 'الاسم الكامل', 'اسم المستخدم', 'full name', 'name']);
            } elseif ($key === 'phone') {
                $aliases = array_merge($aliases, ['رقم الجوال', 'الجوال', 'رقم الهاتف', 'phone', 'mobile', 'telephone']);
            } elseif ($key === 'email') {
                $aliases = array_merge($aliases, ['البريد الإلكتروني', 'الايميل', 'الإيميل', 'email']);
            } elseif (str_ends_with($key, '__other')) {
                $baseKey = substr($key, 0, -7);
                $question = $questions[$baseKey] ?? null;
                $aliases = array_merge($aliases, [
                    $baseKey . '_other',
                    $baseKey . ' other',
                    'تفصيل غير ذلك ' . $baseKey,
                    (($question->text ?? $baseKey) . ' - تفصيل غير ذلك'),
                ]);
            } elseif ($key === 'q_asl_open') {
                $aliases = array_merge($aliases, ['اسم القبيلة', 'القبيلة', 'tribe name', 'qabile', 'qabily']);
            } elseif ($key === 'q_origin_region') {
                $aliases = array_merge($aliases, ['منطقة الأصل', 'منطقة القبيلة', 'origin region', 'region origin']);
            } else {
                $question = $questions[$key] ?? null;
                if ($question) {
                    $aliases[] = (string) $question->text;
                }
                foreach ($this->importAliasesForQuestionKey($key) as $alias) {
                    $aliases[] = $alias;
                }
            }

            foreach ($aliases as $alias) {
                $normalized = $this->normalizeImportHeading((string) $alias);
                if ($normalized !== '') {
                    $map[$normalized] = $key;
                }
            }
        }

        return $map;
    }

    protected function resolveImportColumnKey(string $heading, array $headerMap): ?string
    {
        $normalized = $this->normalizeImportHeading($heading);
        return $headerMap[$normalized] ?? null;
    }

    protected function normalizeImportHeading(string $heading): string
    {
        $heading = trim($heading);
        if ($heading === '') {
            return '';
        }

        if (preg_match('/\[([^\]]+)\]/u', $heading, $match)) {
            $heading = trim((string) ($match[1] ?? $heading));
        }

        $heading = mb_strtolower($heading, 'UTF-8');
        $heading = str_replace(['أ', 'إ', 'آ', 'ة', 'ى', 'ؤ', 'ئ'], ['ا', 'ا', 'ا', 'ه', 'ي', 'و', 'ي'], $heading);
        $heading = preg_replace('/[^\p{L}\p{N}_]+/u', ' ', $heading) ?? $heading;
        return trim(preg_replace('/\s+/u', ' ', $heading) ?? $heading);
    }

    protected function decodeImportQuestionOptions($options): array
    {
        if (is_array($options)) {
            return array_values(array_filter($options, fn ($value) => $value !== null && $value !== ''));
        }

        if ($options === null) {
            return [];
        }

        $raw = trim((string) $options);
        if ($raw === '' || strtolower($raw) === 'null') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            if (is_array($decoded)) {
                return array_values(array_filter($decoded, fn ($value) => $value !== null && $value !== ''));
            }
        }

        return [];
    }

    protected function questionNeedsImportOtherColumn(string $key, array $options): bool
    {
        if ($key === 'q_asl') {
            return false;
        }

        foreach ($options as $option) {
            $normalized = $this->schemaService->normalizeArabic((string) $option);
            if (in_array($normalized, ['غير ذلك', 'اخري', 'اخرى', 'other'], true)) {
                return true;
            }
        }

        return false;
    }

    protected function importAliasesForQuestionKey(string $key): array
    {
        $aliases = [];
        foreach ($this->schemaService->aliasesFor($key) as $alias) {
            $aliases[] = $alias;
        }
        return array_unique($aliases);
    }

    protected function createManagedUserFromImportPayload(string $role, array $payload): User
    {
        $name = trim((string) ($payload['name'] ?? $payload['q_full_name'] ?? ''));
        $phone = trim((string) ($payload['phone'] ?? $payload['q_phone'] ?? ''));
        $email = trim((string) ($payload['email'] ?? $payload['q_email'] ?? ''));
        $email = $email === '' ? null : $email;

        if ($name === '') {
            throw new \RuntimeException('الاسم مطلوب.');
        }

        if ($phone === '') {
            throw new \RuntimeException('رقم الجوال مطلوب.');
        }

        $normalizedPhone = preg_replace('/\s+/u', '', $phone);
        $normalizedPhone = preg_replace('/^00/', '+', (string) $normalizedPhone);
        if ($normalizedPhone !== '' && !str_starts_with($normalizedPhone, '+')) {
            $normalizedPhone = '+' . ltrim($normalizedPhone, '+');
        }
        $normalizedPhone = preg_replace('/[^\d+]/', '', (string) $normalizedPhone);

        if ($normalizedPhone === '' || !preg_match('/^\+\d{8,20}$/', $normalizedPhone)) {
            throw new \RuntimeException('رقم الجوال غير صحيح. استخدم صيغة دولية مثل +201001234567.');
        }

        if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('البريد الإلكتروني غير صحيح.');
        }

        if (User::query()->where('phone', $normalizedPhone)->exists()) {
            throw new \RuntimeException('رقم الجوال موجود بالفعل داخل النظام.');
        }

        if ($email !== null && User::query()->where('email', $email)->exists()) {
            throw new \RuntimeException('البريد الإلكتروني موجود بالفعل داخل النظام.');
        }

        $questions = $this->getImportQuestionsForRole($role)->keyBy('question_key');
        $answersInput = [];
        $openInput = [];
        $originRegion = trim((string) ($payload['q_origin_region'] ?? ''));

        foreach ($questions as $questionKey => $question) {
            $canonicalKey = $this->normalizeQuestionKey((string) $questionKey);
            if ($canonicalKey === 'q_full_name') {
                $answersInput[$canonicalKey] = $name;
                continue;
            }

            $rawValue = $payload[$canonicalKey] ?? $payload[$questionKey] ?? null;
            $rawOther = $payload[$canonicalKey . '__other'] ?? null;

            if (($question->input_type ?? null) === 'checkbox' || (bool) ($question->allow_multiple ?? false)) {
                $parsedValue = $this->parseImportedMultiValue($rawValue);
            } else {
                $parsedValue = is_string($rawValue) ? trim($rawValue) : $rawValue;
                if ($parsedValue === '') {
                    $parsedValue = null;
                }
            }

            if ($parsedValue !== null && $parsedValue !== [] && $parsedValue !== '') {
                $answersInput[$canonicalKey] = $parsedValue;
            }

            $rawOther = is_string($rawOther) ? trim($rawOther) : $rawOther;
            if ($rawOther !== null && $rawOther !== '') {
                $openInput[$canonicalKey] = $rawOther;
            }
        }

        if ($originRegion !== '') {
            $answersInput['q_origin_region'] = $originRegion;
        }

        $userPayload = [
            'name' => $name,
            'email' => $email,
            'phone' => $normalizedPhone,
            'role' => $role,
            'password' => bcrypt(bin2hex(random_bytes(6))),
        ];

        $accountManagerId = $this->resolveCurrentAccountManagerId();
        if (Schema::hasColumn('users', 'account_manager_id')) {
            $userPayload['account_manager_id'] = $accountManagerId;
        }
        if (Schema::hasColumn('users', 'created_by')) {
            $userPayload['created_by'] = $accountManagerId;
        }
        if (Schema::hasColumn('users', 'source')) {
            $userPayload['source'] = 'account_manager_import';
        }

        return DB::transaction(function () use ($userPayload, $role, $questions, $answersInput, $openInput) {
            $user = User::query()->create($userPayload);

            $questionnairePayload = [
                'user_id' => $user->id,
                'type' => $role,
                'completed' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('questionnaires', 'current_question_id')) {
                $questionnairePayload['current_question_id'] = null;
            }

            $questionnaireId = DB::table('questionnaires')->insertGetId($questionnairePayload);

            foreach ($answersInput as $questionKey => $value) {
                if ($questionKey === 'q_origin_region') {
                    continue;
                }

                $question = $questions[$questionKey] ?? null;
                if (!$question) {
                    continue;
                }

                $primaryRecord = $this->storeImportedQuestionnaireAnswer(
                    $user,
                    $questionnaireId,
                    $question,
                    $value,
                    $openInput[$questionKey] ?? null,
                    $answersInput['q_origin_region'] ?? null
                );

                if ($this->normalizeQuestionKey((string) $question->question_key) === 'q_asl') {
                    $this->syncOriginCompanionAnswersFromAccountManager(
                        $user,
                        ['id' => $question->id, 'key' => $question->question_key],
                        $value,
                        $openInput[$questionKey] ?? null,
                        $answersInput['q_origin_region'] ?? null,
                        $primaryRecord
                    );
                }
            }

            return $user;
        });
    }

    protected function parseImportedMultiValue($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(fn ($item) => trim((string) $item), $value), fn ($item) => $item !== ''));
        }

        $value = trim((string) $value);
        if ($value === '') {
            return [];
        }

        $parts = preg_split('/[,،;\|\n\r]+/u', $value) ?: [];
        return array_values(array_filter(array_map(fn ($item) => trim((string) $item), $parts), fn ($item) => $item !== ''));
    }

    protected function storeImportedQuestionnaireAnswer(User $user, int $questionnaireId, $question, $value, $otherAnswer = null, $originRegion = null)
    {
        $table = (new QuestionnaireAnswer())->getTable();
        $canonicalKey = $this->normalizeQuestionKey((string) ($question->question_key ?? ''));
        $stepIndex = (int) ($question->step_index ?? $question->order_index ?? 0);
        $storedValue = is_array($value)
            ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE)
            : (string) $value;

        $attributes = [
            'user_id' => $user->id,
            'questionnaire_id' => $questionnaireId,
            'question_id' => $question->id,
        ];

        $payload = [
            'question_key' => $question->question_key,
            'answer' => $storedValue,
            'questionnaire_id' => $questionnaireId,
            'step_index' => $stepIndex,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn($table, 'created_at')) {
            $payload['created_at'] = now();
        } else {
            unset($payload['updated_at']);
        }

        if (Schema::hasColumn($table, 'question_text')) {
            $payload['question_text'] = $question->text ?? '';
        }
        if (Schema::hasColumn($table, 'is_locked')) {
            $payload['is_locked'] = true;
        }
        if (Schema::hasColumn($table, 'open_answer')) {
            $payload['open_answer'] = $otherAnswer !== '' ? $otherAnswer : null;
        } elseif (Schema::hasColumn($table, 'other_answer')) {
            $payload['other_answer'] = $otherAnswer !== '' ? $otherAnswer : null;
        }
        if (Schema::hasColumn($table, 'origin_region')) {
            $payload['origin_region'] = $originRegion !== '' ? $originRegion : null;
        }
        if (Schema::hasColumn($table, 'health_disease')) {
            $payload['health_disease'] = $canonicalKey === 'q_health' ? $storedValue : null;
        }

        return QuestionnaireAnswer::query()->updateOrCreate($attributes, $payload);
    }

    protected function buildPageStats(string $mode): array
    {
        $portfolioQuery = User::query();
        $this->scopeToManagedPortfolio($portfolioQuery);

        $assignedQuery = User::query();
        $this->scopeToDirectAssignments($assignedQuery);

        $selfCreatedQuery = null;
        if (Schema::hasColumn('users', 'created_by')) {
            $selfCreatedQuery = User::query()->where('created_by', $this->resolveCurrentAccountManagerId());
        }

        $supervisedQuery = User::query();
        $this->scopeToSupervisedUsers($supervisedQuery);

        return [
            'portfolio_total' => (clone $portfolioQuery)->count(),
            'assigned_total' => (clone $assignedQuery)->count(),
            'self_created_total' => $selfCreatedQuery ? (clone $selfCreatedQuery)->count() : 0,
            'supervised_total' => (clone $supervisedQuery)->count(),
            'active_filters' => collect([
                request('search_name'),
                request('search_phone'),
                request('search_email'),
                request('search_role'),
            ])->filter(fn ($value) => filled($value))->count(),
            'mode' => $mode,
        ];
    }

    protected function applyUserFilters(Builder $usersQuery, Request $request): void
    {
        if ($request->filled('search_name')) {
            $usersQuery->where('name', 'like', '%' . trim((string) $request->search_name) . '%');
        }

        if ($request->filled('search_phone') && Schema::hasColumn('users', 'phone')) {
            $usersQuery->where('phone', 'like', '%' . trim((string) $request->search_phone) . '%');
        }

        if ($request->filled('search_email') && Schema::hasColumn('users', 'email')) {
            $usersQuery->where('email', 'like', '%' . trim((string) $request->search_email) . '%');
        }

        if ($request->filled('search_role') && Schema::hasColumn('users', 'role')) {
            $usersQuery->where('role', $request->search_role);
        }
    }

    protected function authorizeManagedUser(User $user): void
    {
        $query = User::query()->whereKey($user->getKey());
        $this->scopeToManagedPortfolio($query);

        if (!$query->exists()) {
            abort(403, 'غير مسموح لك بالوصول إلى هذا المستخدم.');
        }
    }

    protected function scopeToManagedPortfolio(Builder $usersQuery): void
    {
        $accountManagerId = $this->resolveCurrentAccountManagerId();

        if (!$accountManagerId) {
            $usersQuery->whereRaw('1 = 0');
            return;
        }

        $hasAccountManagerColumn = Schema::hasColumn('users', 'account_manager_id');
        $hasCreatedByColumn = Schema::hasColumn('users', 'created_by');

        if (!$hasAccountManagerColumn && !$hasCreatedByColumn) {
            $usersQuery->whereRaw('1 = 0');
            return;
        }

        $usersQuery->where(function (Builder $query) use ($accountManagerId, $hasAccountManagerColumn, $hasCreatedByColumn) {
            if ($hasAccountManagerColumn) {
                $query->where('account_manager_id', $accountManagerId);
            }

            if ($hasCreatedByColumn) {
                $method = $hasAccountManagerColumn ? 'orWhere' : 'where';
                $query->{$method}('created_by', $accountManagerId);
            }
        });
    }

    protected function scopeToDirectAssignments(Builder $usersQuery): void
    {
        $accountManagerId = $this->resolveCurrentAccountManagerId();

        if (!$accountManagerId || !Schema::hasColumn('users', 'account_manager_id')) {
            $usersQuery->whereRaw('1 = 0');
            return;
        }

        $usersQuery->where('account_manager_id', $accountManagerId);
    }

    protected function scopeToSupervisedUsers(Builder $usersQuery): void
    {
        $this->scopeToManagedPortfolio($usersQuery);

        if (Schema::hasColumn('users', 'restricted')) {
            $usersQuery->where('restricted', 1);
        }
    }

    protected function resolveCurrentAccountManagerId(): ?int
    {
        try {
            if (function_exists('auth')) {
                if (auth()->guard('admin')->check()) {
                    return (int) auth()->guard('admin')->id();
                }

                if (auth()->check()) {
                    return (int) auth()->id();
                }
            }
        } catch (\Throwable $e) {
        }

        return null;
    }

    protected function buildCreateViewData(Request $request): array
    {
        $type = strtolower((string) $request->query('type', 'male'));
        if (!in_array($type, ['male', 'female'], true)) {
            $type = 'male';
        }

        session(['questionnaire_type' => $type]);

        return [
            'type' => $type,
            'accountManagers' => Admin::query()->orderBy('name')->get(),
            'questionsByType' => collect([
                'male' => QuestionnaireQuestion::query()
                    ->whereRaw('LOWER(type) = ?', ['male'])
                    ->where('is_active', true)
                    ->orderBy('order_index')
                    ->orderBy('id')
                    ->get(),
                'female' => QuestionnaireQuestion::query()
                    ->whereRaw('LOWER(type) = ?', ['female'])
                    ->where('is_active', true)
                    ->orderBy('order_index')
                    ->orderBy('id')
                    ->get(),
            ]),
        ];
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

        return collect($flatQuestions)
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

    protected function buildSurveyAnswersForBlade(array $answerMap, Collection|array $rawAnswers = []): Collection
    {
        $rawAnswers = $rawAnswers instanceof Collection ? $rawAnswers : collect($rawAnswers);

        return collect($answerMap)->mapWithKeys(function ($value, $key) use ($rawAnswers) {
            $record = $rawAnswers->get($key);
            $resolved = $value;
            $normalized = $value;

            if (is_array($normalized)) {
                $normalized = json_encode(array_values($normalized), JSON_UNESCAPED_UNICODE);
            }

            if (is_string($resolved)) {
                $decoded = json_decode($resolved, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $resolved = array_values($decoded);
                }
            }

            $payload = [
                'question_key' => $key,
                'answer' => $normalized,
                'resolved' => $resolved,
                'open_answer' => null,
                'other_answer' => null,
                'job_nature' => null,
                'origin_region' => null,
                'health_disease' => null,
                'has_record' => false,
                'is_locked' => false,
                'legacy_missing_other' => false,
            ];

            if ($record) {
                $payload['has_record'] = true;
                $payload['is_locked'] = (bool) ($record->is_locked ?? true);

                $openAnswer = $this->schemaService->normalizeStoredValue($record->open_answer ?? null);
                if ($this->schemaService->hasMeaningfulAnswer($openAnswer)) {
                    $payload['open_answer'] = $openAnswer;
                    $payload['other_answer'] = $openAnswer;
                }

                $originRegion = $this->schemaService->normalizeStoredValue($record->origin_region ?? ($record->region ?? null));
                if ($this->schemaService->hasMeaningfulAnswer($originRegion)) {
                    $payload['origin_region'] = $originRegion;
                }

                $healthDisease = $this->schemaService->normalizeStoredValue($record->health_disease ?? null);
                if ($this->schemaService->hasMeaningfulAnswer($healthDisease)) {
                    $payload['health_disease'] = $healthDisease;
                }

                if (($payload['open_answer'] === null || $payload['open_answer'] === '')
                    && is_string($normalized)
                    && in_array($this->schemaService->normalizeArabic($normalized), $this->normalizedOtherWords(), true)) {
                    $payload['legacy_missing_other'] = true;
                }

                if ($key === 'q_health' && !$this->schemaService->hasMeaningfulAnswer($payload['health_disease']) && !$this->schemaService->hasMeaningfulAnswer($resolved)) {
                    $payload['health_disease'] = [];
                }
            }

            if ($key === 'q_asl') {
                $payload['open_answer'] = $answerMap['q_asl_open'] ?? $payload['open_answer'];
                $payload['other_answer'] = $payload['open_answer'];
                $payload['origin_region'] = $answerMap['q_origin_region'] ?? $payload['origin_region'];
            }

            if ($key === 'q_asl_open') {
                $payload['open_answer'] = $value;
                $payload['other_answer'] = $value;
            }

            if ($key === 'q_job_nature') {
                $payload['job_nature'] = $payload['open_answer'] ?? $value;
            }

            if ($key === 'q_origin_region') {
                $payload['origin_region'] = $value;
            }

            if ($key === 'q_health') {
                $payload['health_disease'] = is_array($resolved)
                    ? array_values($resolved)
                    : ($payload['health_disease'] ?? $resolved);
            }

            return [$key => (object) $payload];
        });
    }

    protected function indexRawSurveyAnswersByKey(Collection $rawAnswers, array $questions = []): Collection
    {
        $questionIdMap = collect($questions)
            ->filter(fn ($question) => !empty($question['id']))
            ->mapWithKeys(fn ($question) => [
                (int) $question['id'] => $this->normalizeQuestionKey((string) ($question['key'] ?? '')),
            ])
            ->all();

        $questionsByKey = collect($questions)->keyBy(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')));

        $indexed = collect();

        foreach ($rawAnswers as $record) {
            $recordKey = null;

            foreach (['question_key', 'key', 'slug'] as $field) {
                $candidate = isset($record->{$field}) ? trim((string) $record->{$field}) : '';
                if ($candidate !== '') {
                    $recordKey = $this->normalizeQuestionKey($candidate);
                    break;
                }
            }

            if ($recordKey === null) {
                foreach (['question_id', 'survey_question_id'] as $field) {
                    $candidateId = isset($record->{$field}) ? (int) $record->{$field} : 0;
                    if ($candidateId > 0 && isset($questionIdMap[$candidateId])) {
                        $recordKey = $questionIdMap[$candidateId];
                        break;
                    }
                }
            }

            if (!$recordKey || $indexed->has($recordKey)) {
                continue;
            }

            $indexed->put($recordKey, $record);
        }

        return $indexed;
    }


    protected function cleanupLegacySurveyAnswers(User $user, array $questions): void
    {
        static $alreadyRun = [];

        $cacheKey = $user->getKey() . ':' . md5(json_encode(array_column($questions, 'key')));
        if (isset($alreadyRun[$cacheKey])) {
            return;
        }

        $alreadyRun[$cacheKey] = true;

        try {
            $indexedQuestions = collect($questions)->keyBy(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')));

            QuestionnaireAnswer::query()
                ->where('user_id', $user->id)
                ->orderBy('id')
                ->get()
                ->each(function (QuestionnaireAnswer $record) use ($indexedQuestions) {
                    $key = $this->normalizeQuestionKey((string) ($record->question_key ?? ''));
                    $question = $indexedQuestions->get($key);
                    $dirty = false;

                    if ($question && $this->questionSupportsOtherOption($question)) {
                        $normalizedAnswer = $this->schemaService->normalizeStoredValue($record->answer ?? null);
                        $normalizedOpen = $this->schemaService->normalizeStoredValue($record->open_answer ?? null);

                        if (is_array($normalizedAnswer)) {
                            $normalizedValues = array_values(array_filter(array_map(fn ($item) => trim((string) $item), $normalizedAnswer), fn ($item) => $item !== ''));
                            $optionLabels = $this->normalizedQuestionOptionLabels($question);
                            $hasOther = false;

                            foreach ($normalizedValues as $index => $value) {
                                [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($value);
                                if ($isExplicitOther) {
                                    $normalizedValues[$index] = 'غير ذلك';
                                    $hasOther = true;
                                    if (!$normalizedOpen && $explicitOtherText !== '') {
                                        $normalizedOpen = $explicitOtherText;
                                    }
                                    continue;
                                }

                                if (!in_array($this->schemaService->normalizeArabic($value), $optionLabels, true)) {
                                    $normalizedValues[$index] = 'غير ذلك';
                                    $hasOther = true;
                                    if (!$normalizedOpen) {
                                        $normalizedOpen = $value;
                                    }
                                }
                            }

                            $normalizedValues = array_values(array_unique($normalizedValues));
                            $serialized = json_encode($normalizedValues, JSON_UNESCAPED_UNICODE);
                            if (($record->answer ?? null) !== $serialized) {
                                $record->answer = $serialized;
                                $dirty = true;
                            }

                            $newOpen = $hasOther ? $normalizedOpen : null;
                            if (($record->open_answer ?? null) !== $newOpen) {
                                $record->open_answer = $newOpen;
                                $dirty = true;
                            }
                        } elseif (is_string($normalizedAnswer) && trim($normalizedAnswer) !== '') {
                            $scalar = trim($normalizedAnswer);
                            [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($scalar);
                            $optionLabels = $this->normalizedQuestionOptionLabels($question);

                            if ($isExplicitOther) {
                                if (($record->answer ?? null) !== 'غير ذلك') {
                                    $record->answer = 'غير ذلك';
                                    $dirty = true;
                                }
                                $newOpen = $normalizedOpen ?: ($explicitOtherText !== '' ? $explicitOtherText : null);
                                if (($record->open_answer ?? null) !== $newOpen) {
                                    $record->open_answer = $newOpen;
                                    $dirty = true;
                                }
                            } elseif (!in_array($this->schemaService->normalizeArabic($scalar), $optionLabels, true)) {
                                if (($record->answer ?? null) !== 'غير ذلك') {
                                    $record->answer = 'غير ذلك';
                                    $dirty = true;
                                }
                                $newOpen = $normalizedOpen ?: $scalar;
                                if (($record->open_answer ?? null) !== $newOpen) {
                                    $record->open_answer = $newOpen;
                                    $dirty = true;
                                }
                            }
                        }
                    }

                    if ($key === 'q_health') {
                        $health = $this->schemaService->normalizeStoredValue($record->health_disease ?? null);
                        $answer = $this->schemaService->normalizeStoredValue($record->answer ?? null);

                        if (!$this->schemaService->hasMeaningfulAnswer($health) && $this->schemaService->hasMeaningfulAnswer($answer)) {
                            $record->health_disease = is_array($answer)
                                ? json_encode(array_values($answer), JSON_UNESCAPED_UNICODE)
                                : (string) $answer;
                            $dirty = true;
                        }
                    }

                    if ($dirty) {
                        $record->save();
                    }
                });
        } catch (\Throwable $e) {
        }
    }

    protected function questionSupportsOtherOption(array $question): bool
    {
        return in_array($this->schemaService->normalizeArabic('غير ذلك'), $this->normalizedQuestionOptionLabels($question), true);
    }

    protected function normalizedQuestionOptionLabels(array $question): array
    {
        $labels = [];
        foreach (($question['options'] ?? []) as $option) {
            if (is_array($option)) {
                foreach (['label', 'text', 'name', 'value'] as $field) {
                    if (!empty($option[$field])) {
                        $labels[] = $this->schemaService->normalizeArabic((string) $option[$field]);
                    }
                }
                continue;
            }

            if ($option !== null && $option !== '') {
                $labels[] = $this->schemaService->normalizeArabic((string) $option);
            }
        }

        return array_values(array_unique(array_filter($labels)));
    }

    protected function splitOtherAnswer(?string $value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [false, ''];
        }

        if (preg_match('/^غير\s*ذلك\s*[:：-]\s*(.+)$/u', $value, $matches)) {
            return [true, trim((string) ($matches[1] ?? ''))];
        }

        if (in_array($this->schemaService->normalizeArabic($value), $this->normalizedOtherWords(), true)) {
            return [true, ''];
        }

        return [false, ''];
    }

    protected function normalizedOtherWords(): array
    {
        static $words = null;
        if ($words !== null) {
            return $words;
        }

        $words = array_map(fn ($item) => $this->schemaService->normalizeArabic($item), ['غير ذلك', 'غير ذالك', 'أخرى', 'اخرى', 'other']);
        return $words;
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

        $questionIdMap = collect($questions)
            ->filter(fn ($question) => !empty($question['id']))
            ->mapWithKeys(fn ($question) => [
                (int) $question['id'] => $this->normalizeQuestionKey((string) ($question['key'] ?? '')),
            ])
            ->all();

        $questionsByKey = collect($questions)->keyBy(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')));

        $aslPayload = [
            'answer' => null,
            'open' => null,
            'region' => null,
        ];

        $healthPayload = [
            'answer' => null,
            'details' => null,
        ];

        foreach ($rawAnswers as $record) {
            $recordKey = null;

            foreach (['question_key', 'key', 'slug'] as $field) {
                $candidate = isset($record->{$field}) ? trim((string) $record->{$field}) : '';
                if ($candidate !== '') {
                    $recordKey = $this->normalizeQuestionKey($candidate);
                    break;
                }
            }

            if ($recordKey === null) {
                foreach (['question_id', 'survey_question_id'] as $field) {
                    $candidateId = isset($record->{$field}) ? (int) $record->{$field} : 0;
                    if ($candidateId > 0 && isset($questionIdMap[$candidateId])) {
                        $recordKey = $questionIdMap[$candidateId];
                        break;
                    }
                }
            }

            if (!$recordKey) {
                continue;
            }

            $questionMeta = $questionsByKey->get($recordKey, [
                'key' => $recordKey,
                'type' => $this->resolveQuestionInputType($questions, $recordKey),
                'options' => [],
            ]);

            if ($recordKey === 'q_asl') {
                $primaryAnswer = $this->schemaService->normalizeStoredValue($record->answer ?? null);
                $openAnswer = $this->schemaService->normalizeStoredValue($record->open_answer ?? null);
                $originRegion = $this->schemaService->normalizeStoredValue($record->origin_region ?? ($record->region ?? null));

                $legacyOrigin = $this->parseLegacyOriginAnswerPayload($primaryAnswer);
                if ($legacyOrigin['answer'] !== null) {
                    $primaryAnswer = $legacyOrigin['answer'];
                }
                if (!$this->schemaService->hasMeaningfulAnswer($openAnswer) && $legacyOrigin['open_answer'] !== null) {
                    $openAnswer = $legacyOrigin['open_answer'];
                }
                if (!$this->schemaService->hasMeaningfulAnswer($originRegion) && $legacyOrigin['origin_region'] !== null) {
                    $originRegion = $legacyOrigin['origin_region'];
                }

                if ($this->schemaService->hasMeaningfulAnswer($primaryAnswer)) {
                    $aslPayload['answer'] = $this->normalizeStoredAnswer($primaryAnswer, 'radio');
                }

                if ($this->schemaService->hasMeaningfulAnswer($openAnswer)) {
                    $aslPayload['open'] = $this->normalizeStoredAnswer($openAnswer, 'text');
                }

                if ($this->schemaService->hasMeaningfulAnswer($originRegion)) {
                    $aslPayload['region'] = $this->normalizeStoredAnswer($originRegion, 'select');
                }
            }

            if ($recordKey === 'q_asl_open') {
                $openAnswer = $this->schemaService->normalizeStoredValue($record->open_answer ?? ($record->answer ?? null));
                if ($this->schemaService->hasMeaningfulAnswer($openAnswer)) {
                    $aslPayload['open'] = $this->normalizeStoredAnswer($openAnswer, 'text');
                }
            }

            if ($recordKey === 'q_origin_region') {
                $originRegion = $this->schemaService->normalizeStoredValue($record->origin_region ?? ($record->region ?? ($record->answer ?? null)));
                if ($this->schemaService->hasMeaningfulAnswer($originRegion)) {
                    $aslPayload['region'] = $this->normalizeStoredAnswer($originRegion, 'select');
                }
            }

            if ($recordKey === 'q_health') {
                $healthDetails = $this->schemaService->normalizeStoredValue($record->health_disease ?? ($record->open_answer ?? null));
                $healthAnswer = $this->schemaService->normalizeStoredValue($record->answer ?? null);

                if ($this->schemaService->hasMeaningfulAnswer($healthDetails)) {
                    $healthPayload['details'] = $this->normalizeHealthDisplayValue($this->normalizeStoredAnswer($healthDetails, 'checkbox'));
                }

                if ($this->schemaService->hasMeaningfulAnswer($healthAnswer)) {
                    $healthPayload['answer'] = $this->normalizeHealthDisplayValue($this->normalizeStoredAnswer($healthAnswer, 'checkbox'));
                }
            }

            $rawValue = $this->schemaService->extractAnswerValueFromRecord($record, $recordKey);
            $inputType = $this->resolveQuestionInputType($questions, $recordKey);
            $normalized = $this->normalizeStoredAnswer($rawValue, $inputType);
            $normalized = $this->normalizeDisplayValueAgainstQuestion($questionMeta, $normalized, $record);

            if ($normalized !== null && $normalized !== [] && $normalized !== '') {
                $map[$recordKey] = $normalized;
            }
        }

        if ($aslPayload['answer'] !== null && $aslPayload['answer'] !== '' && $aslPayload['answer'] !== []) {
            $map['q_asl'] = $aslPayload['answer'];
        }

        if ($aslPayload['open'] !== null && $aslPayload['open'] !== '' && $aslPayload['open'] !== []) {
            $map['q_asl_open'] = $aslPayload['open'];
        }

        if ($aslPayload['region'] !== null && $aslPayload['region'] !== '' && $aslPayload['region'] !== []) {
            $map['q_origin_region'] = $aslPayload['region'];
        }

        if ($healthPayload['details'] !== null && $healthPayload['details'] !== '' && $healthPayload['details'] !== []) {
            $map['q_health'] = $this->normalizeHealthDisplayValue($healthPayload['details']);
        } elseif ($healthPayload['answer'] !== null && $healthPayload['answer'] !== '' && $healthPayload['answer'] !== []) {
            $map['q_health'] = $this->normalizeHealthDisplayValue($healthPayload['answer']);
        }

        foreach ($questions as $question) {
            $key = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));

            if (array_key_exists($key, $map)) {
                continue;
            }

            $profileFallback = $this->getProfileFallbackValue($user, $key);
            if ($profileFallback !== null && $profileFallback !== '' && $profileFallback !== []) {
                $map[$key] = $profileFallback;
                continue;
            }

            $map[$key] = (($question['type'] ?? 'text') === 'checkbox') ? [] : null;
        }

        return $map;
    }

    protected function resolveQuestionInputType(array $questions, string $key): string
    {
        $normalizedKey = $this->normalizeQuestionKey($key);

        foreach ($questions as $question) {
            if ($this->normalizeQuestionKey((string) ($question['key'] ?? '')) === $normalizedKey) {
                return (string) ($question['type'] ?? 'text');
            }
        }

        return match ($normalizedKey) {
            'q_health' => 'checkbox',
            'q_asl' => 'radio',
            'q_origin_region' => 'select',
            default => 'text',
        };
    }

    protected function appendVirtualSurveyQuestions(array $flatQuestions, ?User $user = null): array
    {
        $questions = collect($flatQuestions);
        $userType = $user ? $this->resolveUserType($user) : null;

        $hasOrigin = $questions->contains(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')) === 'q_asl');
        $hasTribeName = $questions->contains(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')) === 'q_asl_open');
        $hasOriginRegion = $questions->contains(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')) === 'q_origin_region');

        if (($userType === null || $userType === 'male') && $hasOrigin && !$hasTribeName) {
            $questions->push([
                'id' => null,
                'key' => 'q_asl_open',
                'label' => 'اسم القبيلة',
                'type' => 'text',
                'options' => [],
                'question_type' => 'male',
                'is_required' => false,
            ]);
        }

        if (($userType === null || $userType === 'male') && $hasOrigin && !$hasOriginRegion) {
            $questions->push([
                'id' => null,
                'key' => 'q_origin_region',
                'label' => 'منطقة الأصل',
                'type' => 'select',
                'options' => array_map(fn ($value) => ['value' => $value, 'label' => $value], [
                    'المنطقة الشرقية', 'الرياض', 'مكة المكرمة', 'المدينة المنورة', 'القصيم', 'عسير', 'تبوك', 'حائل', 'الحدود الشمالية', 'جازان', 'نجران', 'الباحة', 'الجوف',
                ]),
                'question_type' => 'male',
                'is_required' => false,
            ]);
        }

        return $questions
            ->unique(fn ($question) => $this->normalizeQuestionKey((string) ($question['key'] ?? '')))
            ->values()
            ->all();
    }

    protected function parseLegacyOriginAnswerPayload($value): array
    {
        $payload = [
            'answer' => null,
            'open_answer' => null,
            'origin_region' => null,
        ];

        if (!is_string($value)) {
            return $payload;
        }

        $text = trim($value);
        if ($text === '') {
            return $payload;
        }

        if (preg_match('/^(قبيلي|قبيلى|قبلي|قبلى|غير\s*قبيلي|غير\s*قبيلى|غير\s*قبلي|غير\s*قبلى)/u', $text, $match)) {
            $payload['answer'] = trim($match[1]);
        }

        if (preg_match('/القبيل(?:ة|ه)\s*[:：-]\s*([^\-

]+)/u', $text, $match)) {
            $payload['open_answer'] = trim((string) ($match[1] ?? ''));
        }

        if (preg_match('/المنطق(?:ة|ه)\s*[:：-]\s*([^\-

]+)/u', $text, $match)) {
            $payload['origin_region'] = trim((string) ($match[1] ?? ''));
        }

        return $payload;
    }

    protected function normalizeDisplayValueAgainstQuestion(array $question, $normalizedValue, $record = null)
    {
        $canonicalKey = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));

        if ($canonicalKey === 'q_asl') {
            $legacy = $this->parseLegacyOriginAnswerPayload(is_string($normalizedValue) ? $normalizedValue : null);
            if ($legacy['answer'] !== null) {
                $normalizedValue = $legacy['answer'];
            }
        }

        if ($canonicalKey === 'q_religion') {
            $normalizedReligion = $this->normalizeReligionAnswerValue($normalizedValue, $record->open_answer ?? null);
            if ($normalizedReligion !== null) {
                return $normalizedReligion;
            }
        }

        if ($canonicalKey === 'q_health') {
            return $this->normalizeHealthDisplayValue($normalizedValue);
        }

        if (!$this->questionSupportsOtherOption($question)) {
            return $normalizedValue;
        }

        $openAnswer = $this->schemaService->normalizeStoredValue($record->open_answer ?? null);
        if (!$this->schemaService->hasMeaningfulAnswer($openAnswer)) {
            return $normalizedValue;
        }

        $optionPairs = $question['options'] ?? [];
        $optionLabels = [];
        foreach ($optionPairs as $option) {
            if (is_array($option)) {
                $label = (string) ($option['label'] ?? $option['value'] ?? '');
                $value = (string) ($option['value'] ?? $option['label'] ?? '');
            } else {
                $label = (string) $option;
                $value = (string) $option;
            }

            if ($label !== '') {
                $optionLabels[$this->schemaService->normalizeArabic($label)] = $label;
            }
            if ($value !== '') {
                $optionLabels[$this->schemaService->normalizeArabic($value)] = $label !== '' ? $label : $value;
            }
        }

        $normalizedOpen = $this->schemaService->normalizeArabic((string) $openAnswer);
        $knownOption = $optionLabels[$normalizedOpen] ?? null;

        if ($knownOption === null) {
            return $normalizedValue;
        }

        $otherWords = $this->normalizedOtherWords();

        if (is_array($normalizedValue)) {
            $values = array_values(array_map('strval', $normalizedValue));
            $containsOnlyOther = count($values) === 1 && in_array($this->schemaService->normalizeArabic((string) $values[0]), $otherWords, true);
            return $containsOnlyOther ? [$knownOption] : $normalizedValue;
        }

        if (is_string($normalizedValue) && in_array($this->schemaService->normalizeArabic($normalizedValue), $otherWords, true)) {
            return $knownOption;
        }

        return $normalizedValue;
    }


    protected function normalizeReligionAnswerValue($value, $openAnswer = null)
    {
        $knownMap = [
            $this->schemaService->normalizeArabic('محافظ على الصلوات في وقتها') => 'محافظ على الصلوات في وقتها',
            $this->schemaService->normalizeArabic('محافظة على الصلوات في وقتها') => 'محافظة على الصلوات في وقتها',
            $this->schemaService->normalizeArabic('أصلي أغلب الفروض') => 'أصلي أغلب الفروض',
            $this->schemaService->normalizeArabic('اصلي اغلب الفروض') => 'أصلي أغلب الفروض',
            $this->schemaService->normalizeArabic('أصلي بعض الفروض') => 'أصلي بعض الفروض',
            $this->schemaService->normalizeArabic('اصلي بعض الفروض') => 'أصلي بعض الفروض',
            $this->schemaService->normalizeArabic('لا أصلي') => 'لا أصلي',
            $this->schemaService->normalizeArabic('لا اصلي') => 'لا أصلي',
        ];

        foreach ([$value, $openAnswer] as $candidate) {
            if (!is_string($candidate)) {
                continue;
            }
            $normalized = $this->schemaService->normalizeArabic($candidate);
            if (isset($knownMap[$normalized])) {
                return $knownMap[$normalized];
            }
        }

        return null;
    }

    protected function normalizeHealthDisplayValue($value)
    {
        $map = [
            'مريض ضغط' => 'ضغط',
            'ضغط' => 'ضغط',
            'مريض سكر' => 'سكر',
            'سكر' => 'سكر',
            'امراض القلب' => 'قلب',
            'أمراض القلب' => 'قلب',
            'قلب' => 'قلب',
            'سليم' => 'سليم',
            'سليمة' => 'سليم',
            'لا يوجد' => 'لا يوجد',
            'غير ذلك' => 'غير ذلك',
        ];

        if (is_array($value)) {
            $result = [];
            foreach ($value as $item) {
                $item = trim((string) $item);
                if ($item === '') {
                    continue;
                }

                [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($item);
                if ($isExplicitOther) {
                    $result[] = $explicitOtherText !== '' ? ('غير ذلك: ' . $explicitOtherText) : 'غير ذلك';
                    continue;
                }

                $result[] = $map[$item] ?? $item;
            }

            return array_values(array_unique($result));
        }

        return $value;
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

    protected function storeUserSurveyAnswer(User $user, array $question, $normalizedValue, $otherAnswer = null, $originRegion = null): void
    {
        $normalizedSubmission = $this->normalizeQuestionSubmissionForStorage($question, $normalizedValue, $otherAnswer, $originRegion);
        $normalizedAnswer = $normalizedSubmission['answer'];
        $openAnswer = $normalizedSubmission['open_answer'];
        $originRegion = $normalizedSubmission['origin_region'];
        $canonicalKey = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));

        $answerModels = [
            '\App\Models\QuestionnaireAnswer',
            '\App\Models\SurveyAnswer',
            '\App\Models\UserAnswer',
        ];

        foreach ($answerModels as $class) {
            if (!class_exists($class)) {
                continue;
            }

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

                $storedValue = is_array($normalizedAnswer)
                    ? json_encode(array_values($normalizedAnswer), JSON_UNESCAPED_UNICODE)
                    : $normalizedAnswer;

                $payload = [];
                if (Schema::hasColumn($table, 'answer')) {
                    $payload['answer'] = $storedValue;
                } elseif (Schema::hasColumn($table, 'value')) {
                    $payload['value'] = $storedValue;
                } elseif (Schema::hasColumn($table, 'response')) {
                    $payload['response'] = $storedValue;
                }

                if (Schema::hasColumn($table, 'question_key')) {
                    $payload['question_key'] = $question['key'];
                }

                if (Schema::hasColumn($table, 'open_answer')) {
                    $payload['open_answer'] = $openAnswer;
                }

                if (Schema::hasColumn($table, 'origin_region')) {
                    $payload['origin_region'] = $originRegion;
                } elseif (Schema::hasColumn($table, 'region')) {
                    $payload['region'] = $originRegion;
                }

                if (Schema::hasColumn($table, 'health_disease')) {
                    $payload['health_disease'] = $canonicalKey === 'q_health'
                        ? (is_array($normalizedAnswer)
                            ? json_encode(array_values($normalizedAnswer), JSON_UNESCAPED_UNICODE)
                            : ($normalizedAnswer !== null && $normalizedAnswer !== '' ? (string) $normalizedAnswer : null))
                        : null;
                }

                $record = $class::query()->updateOrCreate($attributes, $payload);

                if ($class === '\App\Models\QuestionnaireAnswer' && $canonicalKey === 'q_asl') {
                    $this->syncOriginCompanionAnswersFromAccountManager($user, $question, $normalizedAnswer, $openAnswer, $originRegion, $record);
                }

                return;
            } catch (\Throwable $e) {
            }
        }
    }

    protected function normalizeQuestionSubmissionForStorage(array $question, $value, $otherAnswer = null, $originRegion = null): array
    {
        $inputType = (string) ($question['type'] ?? 'text');
        $options = $question['options'] ?? [];
        $canonicalKey = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));
        $normalizedOther = is_string($otherAnswer) ? trim($otherAnswer) : $otherAnswer;
        $normalizedRegion = is_string($originRegion) ? trim($originRegion) : $originRegion;

        if ($normalizedOther === '') {
            $normalizedOther = null;
        }

        if ($normalizedRegion === '') {
            $normalizedRegion = null;
        }

        $supportsOther = $this->questionSupportsOtherOption($question);

        if ($canonicalKey === 'q_religion') {
            $normalizedReligion = $this->normalizeReligionAnswerValue($value, $normalizedOther);
            if ($normalizedReligion !== null) {
                return [
                    'answer' => $normalizedReligion,
                    'open_answer' => null,
                    'origin_region' => null,
                ];
            }
        }

        if ($inputType === 'checkbox') {
            $values = is_array($value) ? array_values(array_filter(array_map(fn ($item) => is_string($item) ? trim($item) : $item, $value), fn ($item) => $item !== null && $item !== '')) : [];

            if ($supportsOther) {
                $optionLabels = $this->normalizedQuestionOptionLabels($question);
                $containsOther = false;

                foreach ($values as $index => $item) {
                    $item = trim((string) $item);
                    [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer($item);

                    if ($isExplicitOther) {
                        $values[$index] = 'غير ذلك';
                        $containsOther = true;
                        if (!$normalizedOther && $explicitOtherText !== '') {
                            $normalizedOther = $explicitOtherText;
                        }
                        continue;
                    }

                    if (!in_array($this->schemaService->normalizeArabic($item), $optionLabels, true)) {
                        $values[$index] = 'غير ذلك';
                        $containsOther = true;
                        if (!$normalizedOther) {
                            $normalizedOther = $item;
                        }
                    }
                }

                $values = array_values(array_unique($values));
                if (!$containsOther) {
                    $normalizedOther = null;
                }
            } else {
                $normalizedOther = null;
            }

            if ($canonicalKey !== 'q_asl') {
                $normalizedRegion = null;
            }

            return [
                'answer' => $values,
                'open_answer' => $normalizedOther,
                'origin_region' => $normalizedRegion,
            ];
        }

        $scalar = is_string($value) ? trim($value) : $value;
        if ($scalar === '') {
            $scalar = null;
        }

        if ($supportsOther && $scalar !== null) {
            [$isExplicitOther, $explicitOtherText] = $this->splitOtherAnswer((string) $scalar);
            $optionLabels = $this->normalizedQuestionOptionLabels($question);

            if ($isExplicitOther) {
                $scalar = 'غير ذلك';
                if (!$normalizedOther && $explicitOtherText !== '') {
                    $normalizedOther = $explicitOtherText;
                }
            } elseif (!in_array($this->schemaService->normalizeArabic((string) $scalar), $optionLabels, true)) {
                $normalizedOther = $normalizedOther ?: (string) $scalar;
                $scalar = 'غير ذلك';
            } elseif ($this->schemaService->normalizeArabic((string) $scalar) !== $this->schemaService->normalizeArabic('غير ذلك')) {
                $normalizedOther = null;
            }
        } else {
            $normalizedOther = $canonicalKey === 'q_asl' ? $normalizedOther : null;
        }

        if ($canonicalKey === 'q_asl' && !$this->schemaService->isQabiliAnswer($scalar)) {
            $normalizedOther = null;
            $normalizedRegion = null;
        }

        if ($canonicalKey !== 'q_asl') {
            $normalizedRegion = null;
        }

        return [
            'answer' => $scalar,
            'open_answer' => $normalizedOther,
            'origin_region' => $normalizedRegion,
        ];
    }

    protected function syncOriginCompanionAnswersFromAccountManager(User $user, array $question, $answerValue, $openAnswer, $originRegion, $primaryRecord = null): void
    {
        $isQabili = $this->schemaService->isQabiliAnswer($answerValue);

        $aslOpenQuery = QuestionnaireAnswer::query()
            ->where('user_id', $user->id)
            ->where('question_key', 'q_asl_open');

        $originRegionQuery = QuestionnaireAnswer::query()
            ->where('user_id', $user->id)
            ->where('question_key', 'q_origin_region');

        if (!$isQabili) {
            $aslOpenQuery->delete();
            $originRegionQuery->delete();
            return;
        }

        $basePayload = [
            'user_id' => $user->id,
            'questionnaire_id' => $primaryRecord->questionnaire_id ?? null,
            'step_index' => $primaryRecord->step_index ?? ($question['id'] ?? 0),
            'is_locked' => true,
        ];

        if ($openAnswer !== null && $openAnswer !== '') {
            QuestionnaireAnswer::updateOrCreate(
                ['user_id' => $user->id, 'question_key' => 'q_asl_open'],
                array_merge($basePayload, [
                    'question_id' => $primaryRecord->question_id ?? ($question['id'] ?? null),
                    'answer' => (string) $openAnswer,
                ])
            );
        } else {
            $aslOpenQuery->delete();
        }

        if ($originRegion !== null && $originRegion !== '') {
            QuestionnaireAnswer::updateOrCreate(
                ['user_id' => $user->id, 'question_key' => 'q_origin_region'],
                array_merge($basePayload, [
                    'question_id' => $primaryRecord->question_id ?? ($question['id'] ?? null),
                    'answer' => (string) $originRegion,
                ])
            );
        } else {
            $originRegionQuery->delete();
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
            return (int) round($this->profileCompletionService->percentageForUser($user));
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function resolveConditionalState(array $answerMap, array $questions): array
    {
        $state = [];

        foreach ($questions as $question) {
            $key = $this->normalizeQuestionKey((string) ($question['key'] ?? ''));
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

        if (in_array($questionKey, ['q_children_count', 'children_count', 'q_children', 'children'], true)
            && $this->schemaService->isSingleAnswer($conditionalState['q_marital_status'] ?? $conditionalState['marital_status'] ?? null)) {
            return true;
        }

        if (in_array($questionKey, ['q_asl_open', 'q_origin_region'], true)
            && !$this->schemaService->isQabiliAnswer($conditionalState['q_asl'] ?? $conditionalState['origin'] ?? null)) {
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

    protected function normalizeQuestionKeyLegacy(string $key): string
    {
        $key = trim(Str::lower($key));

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

            'partner_preference' => 'partner_preferences',
            'preferences' => 'partner_preferences',
            'nonnegotiables' => 'non_negotiables',

            'ready_to_move' => 'q_ready_to_move',
            'relocation_acceptance' => 'q_ready_to_move',
            'accept_relocation' => 'q_ready_to_move',
            'q_accept_relocation' => 'q_ready_to_move',
            'ready_for_move' => 'q_ready_to_move',

            'veil' => 'q_veil',
            'hijab_status' => 'q_veil',
            'marital_status' => 'q_marital_status',
            'children_count' => 'q_children_count',
        ];

        return $aliases[$key] ?? $key;
    }

    protected function getAnswerAliasesLegacy(string $key): array
    {
        $aliases = [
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

            'partner_preferences' => ['partner_preferences', 'partner_preference', 'preferences'],
            'non_negotiables' => ['non_negotiables', 'nonnegotiables'],

            'q_ready_to_move' => ['q_ready_to_move', 'ready_to_move', 'relocation_acceptance', 'accept_relocation', 'q_accept_relocation', 'ready_for_move'],
            'q_veil' => ['q_veil', 'veil', 'hijab_status'],
            'q_marital_status' => ['q_marital_status', 'marital_status'],
            'q_children_count' => ['q_children_count', 'children_count'],
        ];

        return $aliases[$key] ?? [$key];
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

    protected function isMaleOnlyQuestion(string $key): bool
    {
        return in_array($this->normalizeQuestionKey($key), [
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
}
