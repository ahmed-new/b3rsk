<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactRequest;
use App\Models\User;   // موديل المستخدمين
use App\Models\Admin;  // موديل المشرفين
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class AccountRequestController extends Controller
{
    // عرض قائمة طلبات التواصل لمدير الحساب
    public function show()
    {
        $admin = auth()->guard('admin')->user();

        // جلب كل الطلبات التي تخص المستخدمين الذين تحت إدارة مدير الحساب
    $sentRequests = ContactRequest::with(['female.profile', 'female.questionnaires.questionnaireAnswers', 'maleUser'])
    ->whereHas('maleUser', function ($q) use ($admin) {
        $q->where('account_manager_id', $admin->id);
    })
    ->get();

        // جهز ترجمة الحقول كما في السابق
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
            'q_city' => 'المدينة',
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

        foreach ($sentRequests as $request) {
            if ($request->female && $request->female->profile) {
                $translatedProfile = [];
                foreach ($request->female->profile->toArray() as $field => $value) {
                    if (isset($profileFieldsMap[$field])) {
                        $translatedProfile[$profileFieldsMap[$field]] = $value;
                    }
                }
                $femaleProfilesTranslated[$request->id] = $translatedProfile;
            }

            if ($request->female && $request->female->questionnaires) {
                $answers = [];
                foreach ($request->female->questionnaires as $questionnaire) {
                    foreach ($questionnaire->questionnaireAnswers as $answer) {
                        $label = $profileFieldsMap[$answer->question_key] ?? $answer->question_key;
                        $answers[$label] = $answer->answer;
                    }
                }
                $femaleQuestionnaireAnswers[$request->id] = $answers;
            }
        }

        return view('admin.account_manager.requests.show', compact('sentRequests', 'femaleProfilesTranslated', 'femaleQuestionnaireAnswers'));
    }

    // تحديث حالة الطلب
    public function updateStatus(Request $request, $id)
    {
        $this->validate($request, [
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $contactRequest = ContactRequest::findOrFail($id);

        // تحقق أن الطلب مرتبط بمدير الحساب الحالي (اختياري)
        $admin = auth()->guard('admin')->user();
        if ($contactRequest->maleUser->account_manager_id !== $admin->id) {
            abort(403, 'غير مسموح لك بتعديل هذا الطلب');
        }

        $contactRequest->status = $request->status;
        $contactRequest->save();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تحديث حالة طلب تواصل (مدير حساب)',
            'تم تحديث حالة طلب التواصل بواسطة مدير حساب: ' . ($admin->name ?? $admin->email),
            route('admin.account.requests'),
            ['request_id' => $contactRequest->id, 'status' => $contactRequest->status, 'by' => $admin->email ?? null],
            true
        ));

        return redirect()->route('admin.account.requests')->with('success', 'تم تحديث حالة الطلب بنجاح');
    }


  public function index()
{
    $admin = auth()->guard('admin')->user();

    $sentRequests = ContactRequest::whereHas('maleUser', function ($query) use ($admin) {
        $query->where('account_manager_id', $admin->id);
    })
    ->with(['female', 'maleUser'])
    ->orderBy('created_at', 'desc')
    ->get();

    return view('admin.account_manager.requests.index', compact('sentRequests'));
}

}
