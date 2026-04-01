<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\QuestionnaireQuestion;
use App\Services\ProfileCompletionService;

class FemaleProfileAdminController extends Controller
{
    public function show($profileId)
    {
        // جلب ملف الأنثى مع بيانات المستخدم المرتبط
        $profile = UserProfile::with('user')->findOrFail($profileId);
        $user = $profile->user;

        // جلب استبيانات المستخدم مع إجابات الأسئلة ونصوص الأسئلة
        $user = User::with(['questionnaires.questionnaireAnswers.question'])->findOrFail($user->id);

        // حساب نسبة اكتمال الملف من ملف الأنثى
        $completionPercent = app(ProfileCompletionService::class)->percentageForUser($user);

        // جلب جميع الأسئلة النشطة للأنثى (يمكن استخدامها في العرض أو التحقق)
        $questions = QuestionnaireQuestion::where('type', 'female')
            ->where('is_active', 1)
            ->orderBy('order_index')
            ->get();

        // تحويل إجابات المستخدم لمصفوفة مرتبطة بالمفتاح question_key لسهولة الوصول (اختياري)
        $answers = $user->questionnaireAnswers->keyBy('question_key');

        // تمرير المتغيرات إلى القالب:
        // لاحظ أن القالب يستخدم $woman لتمثيل كائن User (المستخدم)
        return view('admin.females.show', [
            'woman' => $user,    
                'user' => $user,               // هنا تم إضافة $user
   // المستخدم في القالب باسم $woman
            'profile' => $profile,  // ملف الأنثى الشخصي
            'questions' => $questions,
            'answers' => $answers,
            'completionPercent' => $completionPercent,
        ]);
    }
}

