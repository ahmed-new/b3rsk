<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MediatorsCountExport;
use App\Exports\MediatorDetailsExport;
use App\Models\Admin;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminPanelNotification;
class MediatorManagerController extends Controller
{
    public function index()
    {
        // جلب وسطاء فقط من جدول users
        $mediators = User::where('role', 'mediator')
                         ->withCount('supervisedWomen') // إذا عندك علاقة women
                         ->paginate(15);

        return view('admin.mediator_manager.index', compact('mediators'));
    }

    public function show($id)
{
    $mediator = User::where('role','mediator')->with('supervisedWomen')->findOrFail($id);
    return view('admin.mediator_manager.show', compact('mediator'));
}



    public function reports(Request $request)
    {
        // تاريخ البداية والنهاية الافتراضيين (شهر كامل)
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        // عدد الوسطاء المسجلين خلال الشهر
        $mediatorsCount = User::where('role', 'mediator')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // جلب الوسطاء مع عدد النساء تحت إشرافهم
        $mediatorsDetails = User::where('role', 'mediator')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->withCount('supervisedWomen')
            ->get();

        return view('admin.mediator_manager.reports', compact('mediatorsCount', 'mediatorsDetails', 'startDate', 'endDate'));
    }

    public function export(Request $request)
    {
        $type = $request->input('type');
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $admin = auth()->guard('admin')->user();
        $superAdmins = Admin::superAdmins();
        Notification::send($superAdmins, new AdminPanelNotification(
            'تصدير تقارير الوسطاء',
            'تم تصدير تقرير الوسطاء بواسطة: ' . ($admin->name ?? $admin->email),
            route('admin.mediators.reports'),
            ['type' => $type, 'start_date' => $startDate, 'end_date' => $endDate, 'by' => $admin->email ?? null],
            true
        ));

        switch ($type) {
            case 'mediatorsCount':
                return Excel::download(new MediatorsCountExport($startDate, $endDate), 'mediators_count.xlsx');
            case 'mediatorsDetails':
                return Excel::download(new MediatorDetailsExport($startDate, $endDate), 'mediators_details.xlsx');
            default:
                abort(404);
        }
    }
}
