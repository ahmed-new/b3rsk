<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // تحقق من حالة طلب الدفع للذكور، إذا كان ضمن الأدوار المسموح بها
        if (in_array('male', $roles) && $user->role === 'male') {
            $paymentRequest = $user->paymentRequest;

            if (!$paymentRequest || $paymentRequest->status !== 'accepted') {
                Auth::logout();
                return redirect()->route('payment.request')
                    ->withErrors('يرجى انتظار قبول طلب الدفع من الإدارة قبل تسجيل الدخول.');
            }
        }

        // تحقق إذا كان الدور موجود ضمن الأدوار الممكنة الممررة للميدل وير
        if (!in_array($user->role, $roles)) {
            abort(403, 'ليس لديك صلاحية الوصول لهذه الصفحة.');
        }

        return $next($request);
    }
}

