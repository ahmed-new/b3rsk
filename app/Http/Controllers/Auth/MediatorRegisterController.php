<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mediator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class MediatorRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.mediator-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:mediators,phone',
            'email' => 'nullable|email|unique:mediators,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $mediator = Mediator::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'Mediator registered',
            'Mediator registered: ' . ($mediator->name ?? $mediator->email),
            route('admin.mediators.index'),
            ['email' => $mediator->email, 'phone' => $mediator->phone, 'by' => $mediator->email ?? null],
            true
        ));


        // تسجيل الدخول التلقائي للميدياتور بعد التسجيل (اختياري)
        auth()->guard('mediator')->login($mediator);

        return redirect()->route('mediator.dashboard');
    }
}
