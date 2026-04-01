<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\UserNote;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class UserNoteController extends Controller
{
    /**
     * عرض جميع الملاحظات لمستخدم معين
     */
    public function getNotes($userId)
    {
        $notes = UserNote::with('creator:id,name,email')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($note) {
                return [
                    'id' => $note->id,
                    'note' => $note->note,
                    'is_blocked' => $note->is_blocked,
                    'created_at' => $note->created_at,
                    'created_by_name' => $note->creator->name,
                    'created_by_email' => $note->creator->email
                ];
            });

        return response()->json([
            'success' => true,
            'notes' => $notes
        ]);
    }

    /**
     * إضافة ملاحظة جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'note' => 'required|string|max:1000',
            'is_blocked' => 'boolean'
        ]);

        $note = UserNote::create([
            'user_id' => $request->user_id,
            'note' => $request->note,
            'created_by' => Auth::guard('admin')->id(),
            'is_blocked' => $request->is_blocked ?? false
        ]);

        // تحديث حالة الحظر في المستخدم إذا تم تفعيلها
        if ($request->is_blocked) {
            User::where('id', $request->user_id)->update(['is_blocked' => true]);
        }

        $admin = Auth::guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'User note created',
            'User note created by: ' . ($admin->name ?? $admin->email),
            route('admin.users.edit', $request->user_id),
            [
                'user_id' => $request->user_id,
                'note_id' => $note->id,
                'is_blocked' => $note->is_blocked ? '1' : '0',
                'by' => $admin->email ?? null,
            ],
            true
        ));

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الملاحظة بنجاح',
            'note' => $note
        ]);
    }

    /**
     * تحديث ملاحظة موجودة
     */
    public function update(Request $request, $noteId)
    {
        $request->validate([
            'note' => 'required|string|max:1000',
            'is_blocked' => 'boolean'
        ]);

        $note = UserNote::where('id', $noteId)
            ->where('created_by', Auth::guard('admin')->id())
            ->firstOrFail();

        $note->update([
            'note' => $request->note,
            'is_blocked' => $request->is_blocked ?? false
        ]);

        $admin = Auth::guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'User note updated',
            'User note updated by: ' . ($admin->name ?? $admin->email),
            route('admin.users.edit', $note->user_id),
            [
                'user_id' => $note->user_id,
                'note_id' => $note->id,
                'is_blocked' => $note->is_blocked ? '1' : '0',
                'by' => $admin->email ?? null,
            ],
            true
        ));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الملاحظة بنجاح'
        ]);
    }

    /**
     * حذف ملاحظة
     */
    public function destroy($noteId)
    {
        $admin = Auth::guard('admin')->user();
        $note = UserNote::find($noteId);

        // Super Admin يمكنه حذف أي ملاحظة
        if ($admin->role === 'Super Admin') {
            UserNote::where('id', $noteId)->delete();
        } else {
            // غير Super Admin يحذف ملاحظاته فقط
            UserNote::where('id', $noteId)
                ->where('created_by', $admin->id)
                ->delete();
        }

        $superAdmins = Admin::superAdmins();
        $link = $note ? route('admin.users.edit', $note->user_id) : route('admin.users.index');
        Notification::send($superAdmins, new AdminPanelNotification(
            'User note deleted',
            'User note deleted by: ' . ($admin->name ?? $admin->email),
            $link,
            [
                'user_id' => $note->user_id ?? null,
                'note_id' => $noteId,
                'by' => $admin->email ?? null,
            ],
            true
        ));

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الملاحظة بنجاح'
        ]);
    }

    /**
     * تغيير حالة الحظر
     */
    public function toggleBlock($userId)
    {
        $user = User::findOrFail($userId);
        
        $newBlockStatus = !$user->is_blocked;
        $user->is_blocked = $newBlockStatus;
        $user->save();

        // إضافة ملاحظة تلقائية
        UserNote::create([
            'user_id' => $userId,
            'note' => $newBlockStatus ? 'تم حظر المستخدم' : 'تم إلغاء حظر المستخدم',
            'created_by' => Auth::guard('admin')->id(),
            'is_blocked' => $newBlockStatus
        ]);

        $admin = Auth::guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'User block toggled',
            'User block status changed by: ' . ($admin->name ?? $admin->email),
            route('admin.users.edit', $userId),
            [
                'user_id' => $userId,
                'is_blocked' => $newBlockStatus ? '1' : '0',
                'by' => $admin->email ?? null,
            ],
            true
        ));

        return response()->json([
            'success' => true,
            'message' => $newBlockStatus ? 'تم حظر المستخدم' : 'تم إلغاء حظر المستخدم',
            'is_blocked' => $newBlockStatus
        ]);
    }
}
