<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        // لو الأدمن بالفعل عامل تسجيل دخول، ودّيه على داشبورد دوره
        if (Auth::guard('admin')->check()) {
            return $this->redirectToRoleDashboard(Auth::guard('admin')->user());
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return $this->redirectToRoleDashboard(Auth::guard('admin')->user());
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function redirectToRoleDashboard($admin)
    {
        $role = $admin->role ?? null;

        switch ($role) {
            case 'Super Admin':
                return redirect()->route('admin.super.dashboard');
            case 'Ops Admin':
                return redirect()->route('admin.ops.dashboard');
            case 'Reviewer':
                return redirect()->route('admin.reviewer.dashboard');
            case 'Finance':
                return redirect()->route('admin.finance.dashboard');
            case 'Support':
                return redirect()->route('admin.support.dashboard');
            case 'Account Manager':
                return redirect()->route('admin.account.dashboard');
            case 'Mediator Manager':
                return redirect()->route('admin.mediator.dashboard');
            default:
                // fallback آمن
                return redirect()->route('admin.login');
        }
    }
}