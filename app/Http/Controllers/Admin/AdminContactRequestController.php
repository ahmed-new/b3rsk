<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactRequest;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class AdminContactRequestController extends Controller
{
    // عرض جميع طلبات التواصل
    public function index()
    {
        $requests = ContactRequest::with(['maleUser', 'femaleUser', 'mediator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.contact_requests.index', compact('requests'));
    }

    // تحديث حالة الطلب (قبول أو رفض)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:accepted,rejected']);
        $contactRequest = ContactRequest::findOrFail($id);
        $contactRequest->status = $request->status;
        $contactRequest->save();

        $admin = auth()->guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تحديث حالة طلب تواصل',
            'تم تحديث حالة طلب التواصل بواسطة: ' . ($admin->name ?? $admin->email),
            route('admin.contact_requests.index'),
            ['request_id' => $contactRequest->id, 'status' => $contactRequest->status, 'by' => $admin->email ?? null],
            true
        ));

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
