<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class SuperAdminController extends Controller
{
    public function listAccountManagers()
    {
        $accountManagers = Admin::where('role', 'Account Manager')->get();
        return view('admin.super_admin.account_managers.index', compact('accountManagers'));
    }

    public function listUsersByManager($managerId)
    {
        $accountManager = Admin::findOrFail($managerId);
        $users = User::where('account_manager_id', $managerId)->paginate(20);
        $accountManagers = Admin::where('role', 'Account Manager')->get();

        return view('admin.super_admin.account_managers.users', compact('accountManager', 'users', 'accountManagers'));
    }

    public function assignAccountManager(Request $request, $userId)
    {
        $request->validate([
            'account_manager_id' => 'required|exists:admins,id',
        ]);

        $user = User::findOrFail($userId);
        $user->account_manager_id = $request->input('account_manager_id');
        $user->save();

        $assignedManager = Admin::find($user->account_manager_id);
        $admin = auth()->guard('admin')->user();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تم تعيين مدير حساب',
            'تم تعيين مدير الحساب بواسطة: ' . ($admin->name ?? $admin->email),
            route('admin.users.edit', $user->id),
            [
                'user_id' => $user->id,
                'assigned_manager_id' => $user->account_manager_id,
                'by' => $admin->email ?? null,
            ],
            true
        ));

        if ($assignedManager) {
            $assignedManager->notify(new AdminPanelNotification(
                'تم إسناد مستخدم جديد لك',
                'تم إسناد المستخدم ' . ($user->name ?? $user->email) . ' إلى قائمة حساباتك بواسطة ' . ($admin->name ?? $admin->email),
                route('admin.account.users'),
                [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'by' => $admin->email ?? null,
                ],
                true
            ));
        }

        return redirect()->back()->with('success', 'تم تعيين مدير الحساب بنجاح.');
    }
}
