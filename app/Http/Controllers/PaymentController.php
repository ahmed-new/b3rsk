<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Payment; 
 use App\Models\PaymentRequest; // موديل جديد تم إنشاؤه لطلبات الدفع
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
class PaymentController extends Controller
{
   

public function showRequestPage()
{
    $user = auth()->user();
    if (!$user || $user->role !== 'male') {
        abort(403);
    }
    return view('payment.request');
}

public function submitPaymentRequest(Request $request)
{
    $user = auth()->user();
    if (!$user || $user->role !== 'male') {
        abort(403);
    }

    // تحقق إذا تم إرسال طلب مسبقاً وليس مقبولاً بعد
    $existingRequest = PaymentRequest::where('user_id', $user->id)
        ->where('status', 'pending')
        ->first();

    if ($existingRequest) {
        return redirect()->back()->with('error', 'لديك طلب دفع قيد الانتظار');
    }

    // انشاء طلب جديد
    PaymentRequest::create([
        'user_id' => $user->id,
        'status' => 'pending',
        'requested_at' => now(),
    ]);

    $admins = Admin::superAdmins();
    Notification::send($admins, new AdminPanelNotification(
        'طلب دفع جديد',
        'تم إرسال طلب دفع جديد من المستخدم: ' . ($user->name ?? $user->email),
        route('admin.finance.requests'),
        ['user_id' => $user->id, 'email' => $user->email],
        true
    ));
    auth()->logout(); // سجل خروج المستخدم هنا


    return redirect()->route('payment.requestSent');
}

// صفحة تأكيد الطلب المرسل
public function requestSent()
{
    return view('payment.request_sent');
}

}
