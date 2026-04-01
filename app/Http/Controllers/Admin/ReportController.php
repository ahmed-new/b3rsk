<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserGrowthExport;
use App\Exports\MediatorGrowthExport;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;

class ReportController extends Controller
{


    public function index()
{
    // فقط تعرض صفحة الروابط إلى التقارير
    return view('admin.reports.index');
}

public function userGrowth(Request $request)
{
    $startDate = Carbon::now()->subMonth();
    if ($request->has('start_date')) {
        $startDate = Carbon::parse($request->input('start_date'));
    }
    $endDate = Carbon::now();
    if ($request->has('end_date')) {
        $endDate = Carbon::parse($request->input('end_date'));
    }

    // البيانات الخام مبنية على التاريخ والـ role
    $data = User::selectRaw('DATE(created_at) as date, role, mediator_id, COUNT(*) as count')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('date', 'role', 'mediator_id')
        ->orderBy('date')
        ->get();

    // التهيئة للإحصائيات اليومية
    $grouped = [];
    foreach ($data as $entry) {
        $date = $entry->date;

        // الإجمالي لكل يوم
        if (!isset($grouped[$date]['total'])) {
            // جمع جميع المستخدمين في هذا التاريخ
            $grouped[$date]['total'] = User::whereDate('created_at', $date)->count();
        }

        // الذكور
        if ($entry->role == 'male') {
            $grouped[$date]['male'] = ($grouped[$date]['male'] ?? 0) + $entry->count;
        }

        // الإناث ليسوا تحت وسيط
        if ($entry->role == 'female' && is_null($entry->mediator_id)) {
            $grouped[$date]['female'] = ($grouped[$date]['female'] ?? 0) + $entry->count;
        }

        // الوسطاء
        if ($entry->role == 'mediator') {
            $grouped[$date]['mediator'] = ($grouped[$date]['mediator'] ?? 0) + $entry->count;
        }

        // النساء تحت وسيط
        if ($entry->role == 'female' && !is_null($entry->mediator_id)) {
            $grouped[$date]['female_under_mediator'] = ($grouped[$date]['female_under_mediator'] ?? 0) + $entry->count;
        }
    }

    return view('admin.reports.user_growth', [
        'grouped' => $grouped,
        'startDate' => $startDate,
        'endDate' => $endDate
    ]);
}

public function mediatorGrowth(Request $request)
{
    $startDate = Carbon::now()->subMonth();
    if ($request->has('start_date')) {
        $startDate = Carbon::parse($request->input('start_date'));
    }
    $endDate = Carbon::now();
    if ($request->has('end_date')) {
        $endDate = Carbon::parse($request->input('end_date'));
    }

    // احصائيات الوسطاء حسب التاريخ
    $data = User::selectRaw('DATE(created_at) as date, COUNT(*) as total_mediators')
        ->where('role', 'mediator')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    return view('admin.reports.mediator_growth', [
        'data' => $data,
        'startDate' => $startDate,
        'endDate' => $endDate
    ]);
}


public function exportMediatorGrowth(Request $request)
{
    $startDate = $request->input('start_date', Carbon::now()->subMonth()->toDateString());
    $endDate = $request->input('end_date', Carbon::now()->toDateString());

    $admin = auth()->guard('admin')->user();
    $superAdmins = Admin::superAdmins();
    Notification::send($superAdmins, new AdminPanelNotification(
        'تصدير تقرير نمو الوسطاء',
        'تم تصدير تقرير نمو الوسطاء بواسطة: ' . ($admin->name ?? $admin->email),
        route('admin.reports.mediatorGrowth'),
        ['start_date' => $startDate, 'end_date' => $endDate, 'by' => $admin->email ?? null],
        true
    ));

    return Excel::download(new MediatorGrowthExport($startDate, $endDate), 'mediator_growth_report.xlsx');
}



public function exportUserGrowth(Request $request)
{
    $admin = auth()->guard('admin')->user();
    $superAdmins = Admin::superAdmins();
    Notification::send($superAdmins, new AdminPanelNotification(
        'تصدير تقرير نمو المستخدمين',
        'تم تصدير تقرير نمو المستخدمين بواسطة: ' . ($admin->name ?? $admin->email),
        route('admin.reports.userGrowth'),
        ['start_date' => $request->start_date, 'end_date' => $request->end_date, 'by' => $admin->email ?? null],
        true
    ));

    return Excel::download(new UserGrowthExport($request->start_date, $request->end_date), 'user_growth.xlsx');
}

}
