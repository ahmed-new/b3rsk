<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class UserLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');  // صفحة تسجيل الدخول الخاصة بالمستخدمين الذكر والأنثى
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    // البحث عن المستخدم حسب البريد
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->withErrors(['email' => 'البريد غير مسجل']);
    }

    // التحقق من أن المستخدم غير مرتبط بوسيط
    if ($user->mediator_id) {
        return back()->withErrors(['email' => 'هذا البريد مرتبط بوسيط ولا يمكن استخدامه لتسجيل مباشر']);
    }

    // توليد كود OTP عشوائي
    $otp = rand(100000, 999999);

    // تحديث OTP في قاعدة البيانات وحالة التحقق
    $user->update(['otp' => $otp, 'otp_verified' => false]);

    // إرسال كود OTP عبر البريد
    Mail::raw("كود التسجيل الخاص بك هو: $otp", function ($message) use ($user) {
        $message->to($user->email)->subject('كود تسجيل الدخول');
    });

    // حفظ البريد في الجلسة للاستخدام بصفحة التحقق
    session(['email' => $user->email]);

    // إعادة توجيه لصفحة التحقق من OTP
    return redirect()->route('verify-otp')->with('message', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
}

public function logout(Request $request)
{
    auth()->logout();
    $request->session()->invalidate();

    return redirect(route('login'));
}

}
