<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetAdminSessionCookie
{
    /**
     * Use a separate session cookie for admin routes to avoid collisions
     * with the user session when both are open in the same browser.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin', 'admin/*')) {
            $baseCookie = config('session.cookie');
            $adminCookie = env('ADMIN_SESSION_COOKIE', $baseCookie . '-admin');
            config(['session.cookie' => $adminCookie]);

            $adminDomain = env('ADMIN_SESSION_DOMAIN');
            if (!empty($adminDomain)) {
                config(['session.domain' => $adminDomain]);
            }
        }

        return $next($request);
    }
}
