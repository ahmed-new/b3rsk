<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use App\Models\QuestionnaireQuestion;
use App\Models\QuestionnaireAnswer;
use Illuminate\Support\Carbon;
use App\Models\ContactRequest;
use App\Exports\AssignedUsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class AccountManagerController extends Controller
{
    /**
     * لوحة تحكم مديرة الحساب الرئيسية
     */
    public function dashboard()
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $assignedUsersQuery = User::query()->where('account_manager_id', $admin->id);

        $assignedUsersCount = (clone $assignedUsersQuery)->count();

        $supervisedUsersCount = (clone $assignedUsersQuery)
            ->where('restricted', 1)
            ->count();

        $requestsCount = ContactRequest::query()
            ->where(function ($query) use ($admin) {
                $query->whereHas('maleUser', function ($q) use ($admin) {
                    $q->where('account_manager_id', $admin->id);
                })->orWhereHas('femaleUser', function ($q) use ($admin) {
                    $q->where('account_manager_id', $admin->id);
                });
            })
            ->count();

        $men = User::query()
            ->where('account_manager_id', $admin->id)
            ->where('role', 'male')
            ->where('restricted', 0)
            ->with(['profile', 'questionnaireAnswers'])
            ->get();

        $women = User::query()
            ->where('account_manager_id', $admin->id)
            ->where('role', 'female')
            ->where('restricted', 0)
            ->with(['profile', 'questionnaireAnswers'])
            ->get();

        if ($men->isEmpty() || $women->isEmpty()) {
            $men = User::query()
                ->where('account_manager_id', $admin->id)
                ->where('role', 'male')
                ->with(['profile', 'questionnaireAnswers'])
                ->get();

            $women = User::query()
                ->where('account_manager_id', $admin->id)
                ->where('role', 'female')
                ->with(['profile', 'questionnaireAnswers'])
                ->get();
        }

        $compatibilityScores = [];

        foreach ($men as $man) {
            foreach ($women as $woman) {
                if ((int) $man->id === (int) $woman->id) {
                    continue;
                }

                $score = (float) $man->calculateCompatibilityWith($woman);

                $details = method_exists($man, 'getCompatibilityDetails')
                    ? $man->getCompatibilityDetails($woman)
                    : ['matched' => [], 'unmatched' => []];

                $compatibilityScores[] = [
                    'man' => $man,
                    'woman' => $woman,
                    'score' => round($score, 2),
                    'matched' => $details['matched'] ?? [],
                    'unmatched' => $details['unmatched'] ?? [],
                ];
            }
        }

        usort($compatibilityScores, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $topCompatiblePairs = array_slice($compatibilityScores, 0, 10);

        $averageCompatibility = count($compatibilityScores) > 0
            ? round(array_sum(array_column($compatibilityScores, 'score')) / count($compatibilityScores), 2)
            : 0;

        return view('admin.account_manager.dashboard', compact(
            'admin',
            'assignedUsersCount',
            'supervisedUsersCount',
            'requestsCount',
            'averageCompatibility',
            'topCompatiblePairs'
        ));
    }

    /**
     * عرض قائمة المستخدمين المُسنّدين لهذه المديرة
     */
    public function listUsers(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $query = User::where('account_manager_id', $admin->id)
            ->where('restricted', 0);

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

        $users = $query->paginate(20)->appends($request->query());

        return view('admin.account_manager.users.index', compact('users'));
    }

    public function showUser($userId)
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $user = User::with(['profile', 'questionnaires.questionnaireAnswers', 'contactRequests', 'supervisedWomen'])
            ->findOrFail($userId);

        if ($user->account_manager_id !== $admin->id) {
            abort(403, 'غير مسموح بالدخول لهذا المستخدم');
        }

        $response = ['user' => $user];
        $userRole = $user->role ?: $user->questionnaires()->latest('id')->value('type');

        $profileFieldsByRole = [
            'male' => [
                'full_name' => 'الاسم الكامل',
                'birth_date_hijri' => 'تاريخ الميلاد (هجري)',
                'birth_date_gregorian' => 'تاريخ الميلاد (ميلادي)',
                'hair_type' => 'نوع الشعر',
                'hair_color' => 'لون الشعر',
                'eye_color' => 'لون العين',
                'origin' => 'الأصل',
                'education_details' => 'التعليم',
                'religion_details' => 'الدين',
                'health_details' => 'الحالة الصحية',
                'sleep_problems' => 'مشاكل النوم',
                'parents_status' => 'حالة الوالدين',
                'self_description' => 'عن نفسه',
                'non_negotiables' => 'أمور غير قابلة للتنازل',
                'negotiables' => 'أمور قابلة للتنازل',
                'personal_view' => 'كيف يصف نفسه',
                'partner_preferences' => 'ما يبحث عنه في الزوجة',
            ],
            'female' => [
                'full_name' => 'الاسم الكامل',
                'birth_date_hijri' => 'تاريخ الميلاد (هجري)',
                'birth_date_gregorian' => 'تاريخ الميلاد (ميلادي)',
                'hair_type' => 'نوع الشعر',
                'hair_color' => 'لون الشعر',
                'eye_color' => 'لون العين',
                'origin' => 'الأصل',
                'education_details' => 'التعليم',
                'religion_details' => 'الدين',
                'health_details' => 'الحالة الصحية',
                'sleep_problems' => 'مشاكل النوم',
                'parents_status' => 'حالة الوالدين',
                'self_description' => 'عن نفسها',
                'non_negotiables' => 'أمور غير قابلة للتنازل',
                'negotiables' => 'أمور قابلة للتنازل',
                'personal_view' => 'كيف تصف نفسها',
                'partner_preferences' => 'ما تبحث عنه في الزوج',
            ],
        ];

        if ($userRole !== 'mediator') {
            $activeQuestions = QuestionnaireQuestion::where('is_active', 1)
                ->where('type', $userRole)
                ->get(['question_key', 'text']);

            $questionnaireIds = $user->questionnaires->pluck('id')->toArray();
            $userAnswers = QuestionnaireAnswer::query()
                ->where(function ($query) use ($user, $questionnaireIds) {
                    $query->where('user_id', $user->id);
                    if (!empty($questionnaireIds)) {
                        $query->orWhereIn('questionnaire_id', $questionnaireIds);
                    }
                })
                ->orderByDesc('id')
                ->get()
                ->unique('question_key')
                ->pluck('answer', 'question_key')
                ->toArray();

            $profileData = [];
            foreach (($profileFieldsByRole[$userRole] ?? []) as $field => $label) {
                $profileData[$label] = $user->profile->$field ?? '---';
            }

            $response['activeQuestions'] = $activeQuestions;
            $response['userAnswers'] = $userAnswers;
            $response['profileData'] = $profileData;
        } else {
            $response['supervisedWomenCount'] = $user->supervisedWomen->count();
        }

        $compatibleUsers = collect();
        $compatibilityPercentages = [];

        if ($user->role == 'male') {
            $women = User::where('role', 'female')->get();

            foreach ($women as $woman) {
                $score = $user->calculateCompatibilityWith($woman);
                $compatibilityPercentages[$woman->id] = $score;
            }

            $compatibleUsers = $women->filter(fn($woman) => $user->calculateCompatibilityWith($woman) >= 50)
                ->sortByDesc(fn($woman) => $user->calculateCompatibilityWith($woman));
        } elseif ($user->role == 'female') {
            $men = User::where('role', 'male')->get();

            foreach ($men as $man) {
                $score = $user->calculateCompatibilityWith($man);
                $compatibilityPercentages[$man->id] = $score;
            }

            $compatibleUsers = $men->filter(fn($man) => $user->calculateCompatibilityWith($man) >= 50)
                ->sortByDesc(fn($man) => $user->calculateCompatibilityWith($man));
        }

        $sentRequests = $user->sentRequests()
            ->with(['female.profile', 'female.questionnaires.questionnaireAnswers'])
            ->get();

        $profileFieldsMap = [
            'full_name' => 'الاسم الكامل',
            'birth_date_hijri' => 'تاريخ الميلاد (هجري)',
            'birth_date_gregorian' => 'تاريخ الميلاد (ميلادي)',
            'hair_type' => 'نوع الشعر',
            'hair_color' => 'لون الشعر',
            'eye_color' => 'لون العين',
            'origin' => 'الأصل',
            'education_details' => 'التعليم',
            'religion_details' => 'الدين',
            'health_details' => 'الحالة الصحية',
            'sleep_problems' => 'مشاكل النوم',
            'parents_status' => 'حالة الوالدين',
            'self_description' => 'عن نفسها',
            'non_negotiables' => 'أمور غير قابلة للتنازل',
            'negotiables' => 'أمور قابلة للتنازل',
            'personal_view' => 'كيف تصف نفسها',
            'partner_preferences' => 'ما تبحث عنه في الزوج',
            'q_nationality' => 'الجنسية',
            'q_marital_status' => 'الحالة الاجتماعية',
            'q_children_count' => 'عدد الاطفال',
            'q_city' => 'المدينة',
            'q_veil' => 'الحجاب',
            'q_residence' => 'مكان الإقامة',
            'q_age' => 'العمر',
            'q_education_level' => 'المستوى التعليمي',
            'q_job_nature' => 'طبيعة العمل',
            'q_religion' => 'الدين',
            'q_health_status' => 'الحالة الصحية',
            'q_skin_color' => 'لون البشرة',
            'q_height' => 'الطول (سم)',
            'q_weight' => 'الوزن (كجم)',
        ];

        $femaleProfilesTranslated = [];
        $femaleQuestionnaireAnswers = [];

        $userIds = $compatibleUsers->pluck('id')->toArray();

        $answers = QuestionnaireAnswer::whereIn('user_id', $userIds)->get();

        foreach ($answers as $answer) {
            $label = $profileFieldsMap[$answer->question_key] ?? $answer->question_key;
            $femaleQuestionnaireAnswers[$answer->user_id][$label] = $answer->answer;
        }

        $response['femaleQuestionnaireAnswers'] = $femaleQuestionnaireAnswers;
        $response['sentRequests'] = $sentRequests;
        $response['femaleProfilesTranslated'] = $femaleProfilesTranslated;
        $response['femaleQuestionnaireAnswers'] = $femaleQuestionnaireAnswers;
        $response['compatibleUsers'] = $compatibleUsers;
        $response['compatibilityPercentages'] = $compatibilityPercentages;

        $compatibilityDetails = [];
        foreach ($compatibleUsers as $compatibleUser) {
            $compatibilityDetails[$compatibleUser->id] = $user->getCompatibilityDetails($compatibleUser);
        }

        return view('admin.account_manager.users.show', array_merge($response, [
            'compatibleUsers' => $compatibleUsers,
            'compatibilityPercentages' => $compatibilityPercentages,
            'compatibilityDetails' => $compatibilityDetails,
        ]));
    }

    /**
     * تحديث حالة الطلب لمستخدم
     */
    public function updateUserStatus(Request $request, $userId)
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $user = User::findOrFail($userId);

        if ($user->account_manager_id !== $admin->id) {
            abort(403, 'غير مسموح بتعديل حالة هذا المستخدم');
        }

        $request->validate([
            'status' => 'required|string',
        ]);

        $user->status = $request->input('status');
        $user->save();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تحديث حالة مستخدم',
            'تم تحديث حالة المستخدم بواسطة مدير حساب: ' . ($admin->name ?? $admin->email),
            route('admin.account_manager.users.show', $userId),
            ['user_id' => $user->id, 'email' => $user->email ?? null, 'status' => $user->status, 'by' => $admin->email ?? null],
            true
        ));

        return redirect()->route('admin.account_manager.users.show', $userId)
            ->with('success', 'تم تحديث الحالة بنجاح');
    }

    public function reports(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $assignedUsers = User::where('account_manager_id', $admin->id)->get();
        $supervisedUsers = User::where('account_manager_id', $admin->id)->where('restricted', 1)->get();

        $activeUsersCount = User::where('account_manager_id', $admin->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $pendingRequestsCount = ContactRequest::whereHas('maleUser', function ($q) use ($admin) {
            $q->where('account_manager_id', $admin->id);
        })
            ->where('status', 'pending')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $mediatorsPerformance = User::where('role', 'mediator')
            ->withCount(['mediatedRequests' => function ($query) use ($admin, $startDate, $endDate) {
                $query->whereHas('maleUser', function ($q) use ($admin) {
                    $q->where('account_manager_id', $admin->id);
                })->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->get();

        return view('admin.account_manager.reports', compact(
            'admin',
            'assignedUsers',
            'supervisedUsers',
            'activeUsersCount',
            'pendingRequestsCount',
            'mediatorsPerformance',
            'startDate',
            'endDate'
        ));
    }

    public function exportAssignedUsers(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تصدير مستخدمين موكلين',
            'تم تصدير المستخدمين الموكلين بواسطة مدير حساب: ' . ($admin->name ?? $admin->email),
            route('admin.account.reports'),
            ['export' => 'assigned_users', 'by' => $admin->email ?? null],
            true
        ));

        return Excel::download(new AssignedUsersExport($admin->id, 0), 'assigned_users.xlsx');
    }

    public function exportSupervisedUsers(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تصدير مستخدمين تحت الإشراف',
            'تم تصدير المستخدمين تحت الإشراف بواسطة مدير حساب: ' . ($admin->name ?? $admin->email),
            route('admin.account.reports'),
            ['export' => 'supervised_users', 'by' => $admin->email ?? null],
            true
        ));

        return Excel::download(new AssignedUsersExport($admin->id, 1), 'supervised_users.xlsx');
    }

    public function topCompatiblePairs()
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $men = User::where('account_manager_id', $admin->id)
            ->where('role', 'male')
            ->where('restricted', 0)
            ->with('profile')
            ->get();

        $women = User::where('account_manager_id', $admin->id)
            ->where('role', 'female')
            ->where('restricted', 0)
            ->with('profile')
            ->get();

        $pairs = [];

        foreach ($men as $man) {
            foreach ($women as $woman) {
                $score = $man->calculateCompatibilityWith($woman);
                if ($score > 0) {
                    $pairs[] = [
                        'man' => $man,
                        'woman' => $woman,
                        'score' => $score,
                    ];
                }
            }
        }

        usort($pairs, fn($a, $b) => $b['score'] <=> $a['score']);

        $topPairs = array_slice($pairs, 0, 10);

        return view('admin.account_manager.top_compatible_pairs', compact('topPairs'));
    }

    public function getCompatibilityDetails(User $otherUser)
    {
        $criteria = \App\Models\QuestionnaireCriterion::all();
        $myAnswers = $this->questionnaireAnswers->keyBy('question_key');
        $otherAnswers = $otherUser->questionnaireAnswers->keyBy('question_key');

        $matchedCriteria = [];
        $unmatchedCriteria = [];

        foreach ($criteria as $criterion) {
            $myAnswer = $myAnswers[$criterion->question_key]->answer ?? null;
            $otherAnswer = $otherAnswers[$criterion->question_key]->answer ?? null;

            if ($myAnswer === null || $otherAnswer === null) {
                continue;
            }

            $isMatch = false;

            if ($isMatch) {
                $matchedCriteria[] = "{$criterion->criterion_name}: أنت ({$myAnswer}), الآخر ({$otherAnswer})";
            } else {
                $unmatchedCriteria[] = "{$criterion->criterion_name}: أنت ({$myAnswer}), الآخر ({$otherAnswer})";
            }
        }

        return [
            'matched' => $matchedCriteria,
            'unmatched' => $unmatchedCriteria,
        ];
    }

    public function hideCompatibleUser($userId)
    {
        $hiddenCompatibleIds = session()->get('hidden_compatible_user_ids', []);
        if (!in_array($userId, $hiddenCompatibleIds)) {
            $hiddenCompatibleIds[] = $userId;
            session()->put('hidden_compatible_user_ids', $hiddenCompatibleIds);
        }
        return response()->json(['success' => true]);
    }
}