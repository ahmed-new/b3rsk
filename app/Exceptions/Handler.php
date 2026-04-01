<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

class Handler extends ExceptionHandler
{
    /**
     * قائمة الأنواع التي لا تقم بتسجيلها في اللوغ.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * قائمة المدخلات التي لا تُعاد في الحالات عند التحقق من الصحة.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * تسجيل الاستثناءات.
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * عرض الاستثناءات وتحويلها إلى استجابة HTTP.
     */
   public function render($request, Throwable $exception)
{
    if ($exception instanceof \Symfony\Component\Routing\Exception\RouteNotFoundException) {
        // إذا لم يوجد route('custom.login') استخدم route('home')
        try {
            return redirect()->route('login')->with('error', 'الرجاء تسجيل الدخول.');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'الرجاء تسجيل الدخول.');
        }
    }
    return parent::render($request, $exception);
}

}
