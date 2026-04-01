<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $notifications = $admin->notifications()->latest()->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function unread()
    {
        $admin = Auth::guard('admin')->user();
        $items = $admin->unreadNotifications()->latest()->take(20)->get();
        $unreadCount = $admin->unreadNotifications()->count();

        return response()->json([
            'items' => $items,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        if (!$request->boolean('manual_read')) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'الرجاء تحديد الإشعار كمقروء يدويًا.'], 422);
            }
            return back()->with('error', 'الرجاء تحديد الإشعار كمقروء يدويًا.');
        }

        $admin = Auth::guard('admin')->user();
        $notification = $admin->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'تم تعيين الإشعار كمقروء.');
    }

    // ✅ جديد: تعيين كل الإشعارات كمقروء (AJAX)
    public function markAllRead(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        // يحدد فقط unread كمقروء
        $admin->unreadNotifications->markAsRead();

        // لو AJAX رجّع JSON
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        // fallback لو اتنادى عادي
        return back()->with('success', 'تم تحديد كل الإشعارات كمقروءة.');
    }
}