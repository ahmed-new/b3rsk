<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

 public function register(Request $request)
{
    $request->validate([
        'username' => 'required|unique:users',
        'phone' => 'required|unique:users',
        'email' => 'required|email|unique:users',
        'birthdate' => 'required|date',
    ]);

    $otp = '123456'; // كود ثابت للاختبار

    $user = User::create([
        'username' => $request->username,
        'phone' => $request->phone,
        'email' => $request->email,
        'birthdate' => $request->birthdate,
        'mediator_id' => auth()->guard('mediator')->id(),
        'otp' => $otp,
        'otp_verified' => false,
        'payment_completed' => false,
    ]);

    // إرسال كود OTP عبر البريد
    Mail::raw("كود التحقق الخاص بك هو: $otp", function ($message) use ($user) {
        $message->to($user->email)->subject('كود التحقق - منصة التعارف');
    });

    // حفظ البريد في الجلسة لاستخدامه في صفحة التحقق
    session(['email' => $user->email]);

    return redirect()->route('verify-otp')->with('message', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
}

}
