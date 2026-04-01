<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Notifications\SendOtpNotification;

class AuthCustomController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.custom-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'لا يوجد حساب بهذا البريد.']);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        try {
            $user->notify(new SendOtpNotification($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'حدث خطأ في إرسال البريد. يرجى المحاولة مرة أخرى.']);
        }

        session(['login_email' => $credentials['email']]);

        return redirect()->route('otp.verify.form')->with('success', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني.');
    }

    public function showOtpForm()
    {
        if (!session('login_email')) {
            return redirect()->route('login')->withErrors(['email' => 'يرجى إدخال بريدك الإلكتروني أولاً.']);
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'numeric', 'digits:6'],
        ]);

        $email = session('login_email');
        
        if (!$email) {
            return redirect()->route('login')->withErrors(['email' => 'انتهت صلاحية الجلسة. يرجى المحاولة مرة أخرى.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'حدث خطأ. يرجى المحاولة مرة أخرى.']);
        }

        // التحقق من صحة OTP وصلاحيته
        if ($user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح.']);
        }

        if (Carbon::now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'انتهت صلاحية رمز التحقق. يرجى طلب رمز جديد.']);
        }

        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        Auth::login($user);
        
        session()->forget('login_email');

        return redirect()->intended('/')->with('success', 'تم تسجيل الدخول بنجاح!');
    }

    public function resendOtp(Request $request)
    {
        $email = session('login_email');
        
        if (!$email) {
            return redirect()->route('login')->withErrors(['email' => 'انتهت صلاحية الجلسة. يرجى المحاولة مرة أخرى.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'حدث خطأ. يرجى المحاولة مرة أخرى.']);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        try {
            $user->notify(new SendOtpNotification($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['otp' => 'حدث خطأ في إرسال البريد. يرجى المحاولة مرة أخرى.']);
        }

        return back()->with('success', 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.');
    }

    public function showRegisterForm()
    {
        return view('auth.custom-register');
    }

    public function register(Request $request)
    {
        // منطق التسجيل حسب الحاجة
    }

    public function logout(Request $request)
    {
        Session::forget([
            'questionnaire_answers',
            'current_questionnaire_step',
            'login_email',
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

         return redirect()->route('auth.start');
    }
}
