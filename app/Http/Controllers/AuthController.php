<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Notifications\SendOtpNotification;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function __construct(protected WhatsAppService $whatsappService)
    {
    }

    public function showStart()
    {
        $settings = $this->getOtpSettings();

        if (!$settings['email_enabled'] && !$settings['whatsapp_enabled']) {
            return view('auth.start', ['settings' => $settings['raw']])
                ->withErrors(['otp_method' => 'طرق تسجيل الدخول غير متاحة حالياً. برجاء التواصل مع إدارة الموقع.']);
        }

        return view('auth.start', ['settings' => $settings['raw']]);
    }

    public function sendOtp(Request $request)
    {
        $settings = $this->getOtpSettings();
        $allowed = [];

        if ($settings['email_enabled']) {
            $allowed[] = 'email';
        }
        if ($settings['whatsapp_enabled']) {
            $allowed[] = 'whatsapp';
        }

        if (empty($allowed)) {
            return back()->withErrors(['otp_method' => 'طرق تسجيل الدخول غير متاحة حالياً.'])->withInput();
        }

        $rules = [
            'otp_method' => 'required|in:' . implode(',', $allowed),
        ];

        if ($request->input('otp_method') === 'email') {
            $rules['email'] = 'required|email';
        }

        if ($request->input('otp_method') === 'whatsapp') {
            $rules['phone'] = 'required|string';
        }

        $validated = $request->validate($rules);

        if ($validated['otp_method'] === 'email') {
            $user = User::where('email', trim((string) $validated['email']))->first();

            if (!$user) {
                return back()->withErrors(['email' => 'لا يوجد حساب بهذا البريد الإلكتروني.'])->withInput();
            }
        } else {
            $cleanPhone = $this->cleanPhoneNumber((string) $validated['phone']);

            if (!$cleanPhone) {
                return back()->withErrors(['phone' => 'رقم الهاتف غير صحيح.'])->withInput(['phone_display' => $request->phone_display]);
            }

            $user = $this->findUserByPhone($cleanPhone);

            if (!$user) {
                Log::warning('User not found with phone', ['phone' => $cleanPhone]);

                return back()->withErrors(['phone' => 'لا يوجد حساب بهذا الرقم.'])->withInput(['phone_display' => $request->phone_display]);
            }
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->storeOtpForUser($user, $otp, $validated['otp_method']);

        try {
            if ($validated['otp_method'] === 'whatsapp') {
                $sent = $this->whatsappService->sendOtp($user->phone, $otp, $user->name);

                if (!$sent) {
                    return back()->withErrors(['phone' => ' تعذر إرسال كود التحقق عبر الواتساب حالياً وجاري العمل على حل المشكلة.'])->withInput(['phone_display' => $request->phone_display]);
                }
            } else {
                $user->notify(new SendOtpNotification($otp));
            }
        } catch (\Throwable $e) {
            Log::error('OTP send failed', [
                'user_id' => $user->id,
                'method' => $validated['otp_method'],
                'error' => $e->getMessage(),
            ]);

            $key = $validated['otp_method'] === 'email' ? 'email' : 'phone';
            $msg = $validated['otp_method'] === 'email'
                ? 'تعذر إرسال كود التحقق عبر البريد حالياً.'
                : 'تعذر إرسال كود التحقق عبر الواتساب حالياً.';

            return back()->withErrors([$key => $msg])->withInput();
        }

        session([
            'login_user_id' => $user->id,
            'otp_method' => $validated['otp_method'],
        ]);

        return redirect()->route('auth.verifyOtp')->with('success', 'تم إرسال كود التحقق.');
    }

    public function showVerifyOtp()
    {
        if (!session('login_user_id')) {
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        return view('auth.verify_otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'nullable|string|min:4|max:6',
            'otp_code' => 'nullable|string|min:4|max:6',
        ], [], [
            'otp' => 'رمز التحقق',
            'otp_code' => 'رمز التحقق',
        ]);

        $submittedOtp = trim((string) ($request->input('otp') ?: $request->input('otp_code')));

        if ($submittedOtp === '') {
            return back()->withErrors(['otp' => 'رمز التحقق مطلوب.']);
        }

        $userId = session('login_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        $user = User::find($userId);
        if (!$user) {
            session()->forget(['login_user_id', 'otp_method']);
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        $storedOtp = $this->getStoredOtpForUser($user);

        if (!$storedOtp || !$user->otp_expires_at) {
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($user->otp_expires_at))) {
            $this->clearOtpForUser($user);
            return redirect()->route('login')->withErrors(['otp' => 'انتهت صلاحية رمز التحقق.']);
        }

        if ($storedOtp !== $submittedOtp) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح.']);
        }

        $this->clearOtpForUser($user, true);

        session()->forget(['login_user_id', 'otp_method']);

        Auth::login($user, true);

        return redirect()->route($this->resolvePostOtpRoute($user));
    }

    public function resendOtp(Request $request)
    {
        $userId = session('login_user_id');
        $method = session('otp_method', 'whatsapp');

        if (!$userId) {
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        $user = User::find($userId);

        if (!$user) {
            session()->forget(['login_user_id', 'otp_method']);
            return redirect()->route('login')->withErrors(['otp' => 'لا توجد محاولة تحقق نشطة.']);
        }

        $settings = $this->getOtpSettings();

        if ($method === 'email' && !$settings['email_enabled']) {
            return back()->withErrors(['otp' => 'إرسال البريد الإلكتروني غير مفعل حالياً.']);
        }

        if ($method === 'whatsapp' && !$settings['whatsapp_enabled']) {
            return back()->withErrors(['otp' => 'إرسال الواتساب غير مفعل حالياً.']);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->storeOtpForUser($user, $otp, $method);

        try {
            if ($method === 'whatsapp') {
                $sent = $this->whatsappService->sendOtp($user->phone, $otp, $user->name);

                if (!$sent) {
                    return back()->withErrors(['otp' => 'تعذر إعادة إرسال الكود عبر الواتساب حالياً.']);
                }
            } else {
                $user->notify(new SendOtpNotification($otp));
            }
        } catch (\Throwable $e) {
            Log::error('OTP resend failed', [
                'user_id' => $user->id,
                'method' => $method,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['otp' => 'تعذر إعادة إرسال الكود حالياً.']);
        }

        return back()->with('success', 'تم إرسال كود تحقق جديد.');
    }

    private function getOtpSettings(): array
    {
        $raw = Setting::pluck('value', 'key')->toArray();

        return [
            'raw' => $raw,
            'email_enabled' => (int) ($raw['otp_email_enabled'] ?? 0) === 1,
            'whatsapp_enabled' => (int) ($raw['otp_whatsapp_enabled'] ?? 0) === 1,
        ];
    }

    private function cleanPhoneNumber(string $phone): ?string
    {
        $normalized = $this->whatsappService->normalizePhoneNumber($phone);

        if (!$normalized['valid']) {
            return null;
        }

        return $normalized['display_number'];
    }

    private function findUserByPhone(string $phone): ?User
    {
        $digits = ltrim($phone, '+');
        $last10 = substr($digits, -10);

        return User::where(function ($query) use ($phone, $digits, $last10) {
            $query->where('phone', $phone)
                ->orWhere('phone', $digits)
                ->orWhere('phone', '+' . $digits);

            if ($last10) {
                $query->orWhere('phone', 'LIKE', '%' . $last10);
            }
        })->first();
    }

    private function storeOtpForUser(User $user, string $otp, string $method): void
    {
        $expiryMinutes = (int) config('services.otp.expiry_minutes', 10);

        if (Schema::hasColumn($user->getTable(), 'otp')) {
            $user->otp = $otp;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_code')) {
            $user->otp_code = $otp;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_expires_at')) {
            $user->otp_expires_at = Carbon::now()->addMinutes($expiryMinutes);
        }

        if (Schema::hasColumn($user->getTable(), 'otp_method')) {
            $user->otp_method = $method;
        }

        $user->save();
    }

    private function getStoredOtpForUser(User $user): ?string
    {
        if (Schema::hasColumn($user->getTable(), 'otp') && !empty($user->otp)) {
            return (string) $user->otp;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_code') && !empty($user->otp_code)) {
            return (string) $user->otp_code;
        }

        return null;
    }

    private function clearOtpForUser(User $user, bool $markVerified = false): void
    {
        if (Schema::hasColumn($user->getTable(), 'otp')) {
            $user->otp = null;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_code')) {
            $user->otp_code = null;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_expires_at')) {
            $user->otp_expires_at = null;
        }

        if (Schema::hasColumn($user->getTable(), 'otp_verified_at') && $markVerified) {
            $user->otp_verified_at = Carbon::now();
        }

        $user->save();
    }

    private function resolvePostOtpRoute(User $user): string
    {
        $type = $user->type ?? $user->role ?? 'male';

        return $type === 'female' ? 'female.profile.edit' : 'male.profile.edit';
    }
}
