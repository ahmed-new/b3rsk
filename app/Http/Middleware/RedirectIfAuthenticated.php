<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (!Auth::guard($guard)->check()) {
                continue;
            }

            // admin guard
            if ($guard === 'admin') {
                if (Route::has('admin.super.dashboard')) return redirect()->route('admin.super.dashboard');
                if (Route::has('super.dashboard')) return redirect()->route('super.dashboard');
                return redirect('/admin');
            }

            // default user guard
            if (Route::has('home')) return redirect()->route('home');
            return redirect('/');
        }

        return $next($request);
    }
}