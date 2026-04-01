<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Questionnaire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireQuestion;
use App\Models\AccountDeletionRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
use App\Services\ProfileCompletionService;

class MediatorDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // لوحة تحكم الوسيطة مع إحصائيات وقائمة النساء
public function dashboard()
{
    $mediator = Auth::user();

    // جلب النساء المرتبطات بالوسيط مع استعلامات البروفايل والاستبيانات
    $women = $mediator->mediatedWomen()
        ->with('questionnaires', 'profile')
        ->take(10)
        ->get();

    // احصائيات عامة للواجهة
    $stats = [
        'total_women' => $mediator->mediatedWomen()->count(),
        'completed_questionnaires' => $mediator->mediatedWomen()
            ->whereHas('questionnaires', fn($q) => $q->where('completed', true))
            ->count(),
    ];

    foreach ($women as $woman) {
        $woman->completionPercent = app(ProfileCompletionService::class)->percentageForUser($woman);
    }


    // تمرير مجموعة النساء والإحصائيات إلى الواجهة
return view('mediator.dashboard', compact('women', 'stats'));
}

public function allWomen()
{
    $mediator = auth()->user();

    // جلب النساء المرتبطات بالوسيط فقط من النساء المقيدات
    $women = $mediator->mediatedWomen()
        ->where('restricted', 1)
        ->with('questionnaires', 'profile')
        ->paginate(20);

    // إعداد إحصائيات عامة
    $totalWomen = $mediator->mediatedWomen()->count();
    $completedQuestionnaires = $mediator->mediatedWomen()
        ->whereHas('questionnaires', fn($q) => $q->where('completed', true))
        ->count();

    $stats = [
        'total_women' => $totalWomen,
        'completed_questionnaires' => $completedQuestionnaires,
        'new_requests' => 0,
    ];

    foreach ($women as $woman) {
        $woman->completionPercent = app(ProfileCompletionService::class)->percentageForUser($woman);
    }

    return view('mediator.all_women', compact('women', 'stats'));
}



    // عرض نموذج إضافة امرأة جديدة
    public function createWoman()
{
    // جلب الأسئلة الخاصة بنوع female و النشط فقط ومرتبة حسب order_index
    $questions = QuestionnaireQuestion::where('type', 'female')
        ->where('is_active', true)
        ->orderBy('order_index')
        ->get();

    return view('mediator.create_woman', compact('questions'));
}

    // حفظ امرأة جديدة (تسجيل مباشر بدون OTP)



public function storeWoman(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        // 'phone' => 'nullable|string|max:20',
        'phone'  => 'nullable|string|max:20|unique:users,phone',
        'answers' => 'required|array',
        
        // يمكن إضافة تحقق أعمق لكل إجابة لاحقًا
    ]);

    $mediator = auth()->user();

    // إنشاء كلمة سر عشوائية مؤقتة
    $password = Str::random(12);

    // إنشاء المستخدم الجديد للسيدة
    $woman = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'password' => bcrypt($password),
        'role' => 'female',
        'source' => 'mediator',
        'restricted' => true,
        'mediator_id' => $mediator->id,
    ]);

    // إنشاء الاستبيان للسيدة
    $questionnaire = Questionnaire::create([
        'user_id' => $woman->id,
        'type' => 'female',
        'completed' => true,  // لأن الوسيطة ملأت البيانات
        'current_question_id' => null,
    ]);

 foreach ($data['answers'] as $questionId => $answer) {
    $question = QuestionnaireQuestion::find($questionId);
    if ($question) {
        QuestionnaireAnswer::create([
            'questionnaire_id' => $questionnaire->id,
            'question_id' => $questionId,
            'question_key' => $question->question_key,
            'answer' => $answer,
            'step_index' => $question->order_index,
        ]);
        \Log::info("Answer saved for question_id: $questionId");
    }
}

    return redirect()->route('mediator.dashboard')
                     ->with('success', 'تم إضافة المرأة واستكمال بيانات الاستبيان بنجاح.');
}

public function showWoman($userId)
{
    $mediator = auth()->user();

    // جلب الانثى مع اسئلة الاستبيان و الاجابات وملف الملف الشخصي
    $woman = User::where('id', $userId)
        ->where('mediator_id', $mediator->id)
        ->where('role', 'female')
        ->with(['questionnaires.questionnaireAnswers.question', 'profile'])
        ->firstOrFail();

    $completionPercent = app(ProfileCompletionService::class)->percentageForUser($woman);

    // تمرير المتغيرات لقالب العرض
    return view('mediator.show_woman', compact('woman', 'completionPercent'));
}


    // تعديل بيانات المرأة (غير استبيان)
   public function editWoman($userId)
{
    $mediator = auth()->user();

    $woman = User::where('id', $userId)
        ->where('mediator_id', $mediator->id)
        ->where('role', 'female')
        ->with('profile')
        ->firstOrFail();

    return view('mediator.edit_woman', compact('woman'));
}
public function updateWoman(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        // 'phone' => 'nullable|string|max:20',
         'phone' => 'nullable|string|max:20|unique:users,phone,' . $id,
        'veil' => 'nullable|string|max:50',
        'ready_to_move' => 'nullable|string|max:50',
        'residence' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
        'full_name' => 'nullable|string|max:255',
        'birth_date_hijri' => 'nullable|date',
        'birth_date_gregorian' => 'nullable|date',
        'hair_type' => 'nullable|string|max:50',
        'hair_color' => 'nullable|string|max:50',
        'eye_color' => 'nullable|string|max:50',
        'origin' => 'nullable|string|max:100',
        'education_details' => 'nullable|string',
        'religion_details' => 'nullable|string',
        'health_details' => 'nullable|string',
        'sleep_problems' => 'nullable|string|max:10',
        'parents_status' => 'nullable|string|max:100',
        'self_description' => 'nullable|string',
        'non_negotiables' => 'nullable|string',
        'negotiables' => 'nullable|string',
        'personal_view' => 'nullable|string',
        'partner_preferences' => 'nullable|string',
        'hajj_performed' => 'nullable|boolean',
        'multiple_marriage_acceptance' => 'nullable|string',
    ]);

    $woman = User::findOrFail($id);

    // تحديث بيانات جدول users
    $woman->name = $request->name;
    $woman->phone = $request->phone;
    $woman->save();

    // بيانات ملف البروفايل
    $profileData = $request->only([
        'veil',
        'ready_to_move',
        'residence',
        'notes',
        'full_name',
        'birth_date_hijri',
        'birth_date_gregorian',
        'hair_type',
        'hair_color',
        'eye_color',
        'origin',
        'education_details',
        'religion_details',
        'health_details',
        'sleep_problems',
        'parents_status',
        'self_description',
        'non_negotiables',
        'negotiables',
        'personal_view',
        'partner_preferences',
        'hajj_performed',
        'multiple_marriage_acceptance',
    ]);

    // تحديث أو إنشاء ملف البروفايل إذا لم يكن موجوداً
    if ($woman->profile) {
        $woman->profile->update($profileData);
    } else {
        $woman->profile()->create($profileData);
    }

    return redirect()->route('mediator.editWoman', $woman->id)
                     ->with('success', 'تم تحديث بيانات المرأة بنجاح');
}
public function contactRequests()
{

    $mediator = auth()->user();

 $requests = \App\Models\ContactRequest::whereHas('womanUser', function ($query) use ($mediator) {
    $query->where('mediator_id', $mediator->id)
          ->where('role', 'female')
          ->where('restricted', 1);
})->with('womanUser')->orderBy('created_at', 'desc')->paginate(20);

    return view('mediator.contact_requests', compact('requests'));
}



    public function requestAccountDeletion(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);
    
        $user = Auth::user();
    
        // Check if there's already a pending request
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
    
        // Create new deletion request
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


}
