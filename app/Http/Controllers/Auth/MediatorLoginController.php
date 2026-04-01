<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MediatorLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.mediator-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('phone', 'password');

        if (Auth::guard('mediator')->attempt($credentials, $request->has('remember'))) {
            return redirect()->intended(route('mediator.dashboard'));
        }

        return back()->withErrors(['phone' => 'بيانات الدخول غير صحيحة']);
    }

    public function logout(Request $request)
    {
        Auth::guard('mediator')->logout();
        $request->session()->invalidate();
        return redirect(route('mediator.login'));
    }
}
