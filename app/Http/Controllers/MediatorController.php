<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class MediatorController extends Controller
{
    public function showVerifyCodeForm()
    {
        return view('mediator.verify_code');
    }
public function showVerifyEmailForm()
{
    return view('mediator.verify_email'); // تأكد أن ملف view هذا موجود
}

  public function verifyCode(Request $request)
{
    $request->validate([
        'verification_code' => 'required|string',
    ]);

    $enteredCode = $request->input('verification_code');
    $sessionCode = session('mediator_verification_code');
    $email = session('mediator_email');
    $password = session('mediator_password'); // خزِّنها مسبقاً أثناء خطوات الاستبيان
    $name = session('mediator_full_name'); // خزِّنها مسبقاً

    if ($enteredCode === (string)$sessionCode) {

        // تحقق من وجود نفس المستخدم مسبقاً
        $user = \App\Models\User::where('email', $email)->first();

        if (!$user) {
            // أنشئ حساب جديد للوسيطه
            $user = \App\Models\User::create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt($password),
                'role' => 'mediator', // إذا لديك حقول type/role
            ]);

            $superAdmins = Admin::superAdmins();
            Notification::send($superAdmins, new AdminPanelNotification(
                'Mediator created',
                'Mediator account created via verification: ' . ($user->name ?? $user->email),
                route('admin.mediators.index'),
                ['email' => $user->email, 'user_id' => $user->id],
                true
            ));

        }

        // سجل دخول الوسيطه
        auth()->login($user);

        // انتقل مباشر للداشبورد الوسيطه
        return redirect()->route('mediator.dashboard');
    } else {
        return redirect()->back()->withErrors('كود التحقق غير صحيح، يرجى المحاولة مرة أخرى.');
    }
}



    protected function getMediatorUserIdByEmail($email)
    {
        return \App\Models\User::where('email', $email)->value('id');
    }

    public function dashboard()
    {
        // صفحة الداشبورد الخاصة بالوسيطة
        return view('mediator.dashboard');
    }


   public function sendVerificationCode(Request $request)
{
    $request->validate(['email' => 'required|email']);
    $email = $request->input('email');
    $verificationCode = rand(100000, 999999);

    // Store code AND email in session!
    session(['mediator_verification_code' => $verificationCode]);
    session(['mediator_email' => $email]);

    \Mail::raw("كود التحقق الخاص بك هو: $verificationCode", function ($message) use ($email) {
        $message->to($email)->subject('كود التحقق');
    });

    return redirect()->route('mediator.showVerifyCode')->with('success', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
}


}
