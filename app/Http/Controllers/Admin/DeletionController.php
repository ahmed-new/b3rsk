<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountDeletionRequest;
use App\Models\Admin;
use App\Notifications\AdminPanelNotification;
use App\Services\UserDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DeletionController extends Controller
{
    public function index()
    {
        $requests = AccountDeletionRequest::with(['user', 'admin'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.deletion-requests.index', compact('requests'));
    }

    public function show($id)
    {
        $request = AccountDeletionRequest::with(['user', 'admin'])->findOrFail($id);

        return view('admin.deletion-requests.show', compact('request'));
    }

    public function approve($id, Request $request, UserDeletionService $userDeletionService)
    {
        $deletionRequest = AccountDeletionRequest::with('user')->findOrFail($id);
        $user = $deletionRequest->user;

        if (!$user) {
            return back()->with('error', 'المستخدم المرتبط بطلب الحذف غير موجود.');
        }

        if ($deletionRequest->status !== 'pending') {
            return back()->with('error', 'لا يمكن الموافقة على طلب تم معالجته مسبقًا.');
        }

        $originalUserName = $user->name;
        $originalUserEmail = $user->email;
        $originalUserId = $user->id;

        DB::transaction(function () use ($deletionRequest, $request, $user, $userDeletionService) {
            $deletionRequest->update([
                'status' => 'approved',
                'approved_by' => Auth::guard('admin')->id(),
                'approved_at' => now(),
                'admin_notes' => $request->input('admin_notes'),
            ]);

            $userDeletionService->deleteUser($user, $deletionRequest);
        });

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تمت الموافقة على حذف حساب',
            'تمت الموافقة على حذف حساب المستخدم: ' . ($originalUserName ?? $originalUserEmail),
            route('admin.deletion.requests.index'),
            ['email' => $originalUserEmail, 'user_id' => $originalUserId],
            true
        ));

        return back()->with('success', 'تمت الموافقة على حذف الحساب بنجاح.');
    }

    public function reject($id, Request $request)
    {
        $deletionRequest = AccountDeletionRequest::with('user')->findOrFail($id);
        $user = $deletionRequest->user;

        if ($deletionRequest->status !== 'pending') {
            return back()->with('error', 'لا يمكن رفض طلب تم معالجته مسبقًا.');
        }

        $deletionRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تم رفض طلب حذف حساب',
            'تم رفض طلب حذف حساب المستخدم: ' . (($user->name ?? null) ?: ($user->email ?? 'غير معروف')),
            route('admin.deletion.requests.index'),
            ['email' => $user->email ?? null, 'user_id' => $user->id ?? null],
            true
        ));

        return back()->with('success', 'تم رفض طلب الحذف.');
    }

    public function stats()
    {
        $stats = [
            'pending' => AccountDeletionRequest::pending()->count(),
            'approved' => AccountDeletionRequest::approved()->count(),
            'rejected' => AccountDeletionRequest::where('status', 'rejected')->count(),
            'total' => AccountDeletionRequest::count(),
        ];

        return response()->json($stats);
    }
}
