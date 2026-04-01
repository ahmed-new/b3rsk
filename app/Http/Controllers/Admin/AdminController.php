<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class AdminController extends Controller
{
    // عرض قائمة الإدمنز (المدراء)
   public function index(Request $request)
{
    $query = Admin::query();

    if ($request->filled('search_name')) {
        $query->where('name', 'like', '%' . $request->search_name . '%');
    }
    if ($request->filled('search_email')) {
        $query->where('email', 'like', '%' . $request->search_email . '%');
    }
    if ($request->filled('search_role')) {
        $query->where('role', $request->search_role);
    }

    $admins = $query->paginate(20)->appends($request->query());

    return view('admin.admins.index', compact('admins'));
}


    // عرض نموذج إضافة أدمن جديد
    public function create()
    {
        $roles = ['Super Admin', 'Ops Admin', 'Reviewer', 'Finance', 'Support', 'Account Manager', 'Mediator Manager'];
        return view('admin.admins.create', compact('roles'));
    }

    // حفظ أدمن جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تم إضافة أدمن جديد',
            'تم إضافة الأدمن: ' . ($admin->name ?? $admin->email),
            route('admin.admins.index'),
            ['email' => $admin->email, 'role' => $admin->role],
            true
        ));

        return redirect()->route('admin.admins.index')->with('success', 'تمت إضافة الأدمن بنجاح');
    }

    // عرض نموذج تعديل أدمن موجود
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        $roles = ['Super Admin', 'Ops Admin', 'Reviewer', 'Finance', 'Support', 'Account Manager', 'Mediator Manager'];
        return view('admin.admins.edit', compact('admin', 'roles'));
    }

    // تحديث بيانات أدمن
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);
        $oldRole = $admin->role;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:admins,email,{$id}",
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        if ($request->filled('password')) {
            $admin->password = bcrypt($request->password);
        }
        $admin->role = $request->role;
        $admin->save();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تم تحديث بيانات أدمن',
            'تم تحديث الأدمن: ' . ($admin->name ?? $admin->email),
            route('admin.admins.index'),
            ['email' => $admin->email, 'old_role' => $oldRole, 'new_role' => $admin->role],
            true
        ));

        return redirect()->route('admin.admins.index')->with('success', 'تم تحديث بيانات الأدمن بنجاح');
    }

    // حذف أدمن
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $adminName = $admin->name;
        $adminEmail = $admin->email;
        $adminRole = $admin->role;
        $admin->delete();

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تم حذف أدمن',
            'تم حذف الأدمن: ' . ($adminName ?? $adminEmail),
            route('admin.admins.index'),
            ['email' => $adminEmail, 'role' => $adminRole],
            true
        ));

        return redirect()->route('admin.admins.index')->with('success', 'تم حذف الأدمن بنجاح');
    }
}
