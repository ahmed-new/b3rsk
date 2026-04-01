<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; 
   use App\Exports\AllRequestsExport;
use App\Exports\RequestsWithStatusExport;
use App\Exports\AcceptedRejectedExport;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
class FinanceController extends Controller
{


    public function dashboard()
    {
        $total = PaymentRequest::count();
        $accepted = PaymentRequest::where('status', 'accepted')->count();
        $rejected = PaymentRequest::where('status', 'rejected')->count();
        $pending = PaymentRequest::where('status', 'pending')->count();

        $paymentRequests = PaymentRequest::with('user')->latest('requested_at')->get();

        return view('admin.finance_dashboard', compact('total', 'accepted', 'rejected', 'pending', 'paymentRequests'));
    }

  public function show($id)
{
    $request = \App\Models\PaymentRequest::with('user')->findOrFail($id);
    return view('admin.finance.show_payment_request', compact('request'));
}
    public function accept($id)
    {
        $request = PaymentRequest::findOrFail($id);
        if ($request->status === 'pending') {
            $request->status = 'accepted';
            $request->responded_at = now();
            $request->save();
            $admins = Admin::superAdmins();
            Notification::send($admins, new AdminPanelNotification(
                'تم قبول طلب دفع',
                'تم قبول طلب الدفع رقم #' . $request->id,
                route('admin.finance.show', $request->id),
                ['request_id' => $request->id, 'status' => 'accepted'],
                true
            ));
        }
        return redirect()->back();
    }

    public function reject($id)
    {
        $request = PaymentRequest::findOrFail($id);
        if ($request->status === 'pending') {
            $request->status = 'rejected';
            $request->responded_at = now();
            $request->save();
            $admins = Admin::superAdmins();
            Notification::send($admins, new AdminPanelNotification(
                'تم رفض طلب دفع',
                'تم رفض طلب الدفع رقم #' . $request->id,
                route('admin.finance.show', $request->id),
                ['request_id' => $request->id, 'status' => 'rejected'],
                true
            ));
        }
        return redirect()->back();
    }

  public function reports(Request $request)
    {
        $query = PaymentRequest::query()->with('user');

        // فلترة التاريخ
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('requested_at', [$request->start_date, $request->end_date]);
        } else {
            // القيمة الافتراضية للشهر الحالي
            $query->whereBetween('requested_at', [now()->startOfMonth(), now()->endOfMonth()]);
        }

        // فلترة الحالة (اختياري للجدول 2 و 3)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة رقم الجوال في بيانات الراسل إذا كنت تخزن رقم الجوال في جدول users
        if ($request->filled('mobile')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('mobile', 'like', '%'.$request->mobile.'%');
            });
        }

        $allRequests = (clone $query)->get();
        $requestsWithStatus = (clone $query)->whereNotNull('status')->get();
        $acceptedRejected = (clone $query)->whereIn('status', ['accepted', 'rejected'])->get();

        return view('admin.finance.reports', compact('allRequests', 'requestsWithStatus', 'acceptedRejected'));
    }
public function requests(Request $request)
{
    $query = PaymentRequest::with('user')->orderByDesc('requested_at');

    // فلترة بالتواريخ
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('requested_at', [$request->start_date, $request->end_date]);
    }

    // فلترة بالحالة
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // فلترة برقم الجوال (في جدول user)
    if ($request->filled('mobile')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('mobile', 'like', '%' . $request->mobile . '%');
        });
    }

    $paymentRequests = $query->paginate(10)->appends($request->query());

    return view('admin.finance.requests', compact('paymentRequests'));
}

 public function export(Request $request)
    {
        $type = $request->get('type');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        $status = $request->get('status', null);

        $admin = auth()->guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تصدير تقارير المالية',
            'تم تصدير تقرير مالي بواسطة: ' . ($admin->name ?? $admin->email),
            route('admin.finance.reports'),
            ['type' => $type, 'start_date' => $startDate, 'end_date' => $endDate, 'status' => $status, 'by' => $admin->email ?? null],
            true
        ));

        switch ($type) {
            case 'allRequests':
                return Excel::download(new AllRequestsExport($startDate, $endDate), 'all_requests.xlsx');

            case 'requestsWithStatus':
                return Excel::download(new RequestsWithStatusExport($startDate, $endDate, $status), 'requests_with_status.xlsx');

            case 'acceptedRejected':
                return Excel::download(new AcceptedRejectedExport($startDate, $endDate), 'accepted_rejected_requests.xlsx');

            default:
                return redirect()->back()->with('error', 'نوع التقرير غير صالح.');
        }
    }
}
