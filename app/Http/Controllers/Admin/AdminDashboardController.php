<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AdminRequest;
use App\Models\Ticket;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use App\Models\Payment;
use App\Models\Mediator;
use App\Models\ContactRequest;
use App\Models\PaymentRequest;

class AdminDashboardController extends Controller
{
    public function superAdmin()
    {
        $today = Carbon::today();
        $week_start = Carbon::now()->startOfWeek();
        $month_start = Carbon::now()->startOfMonth();

        $totalMalesToday = User::where('role', 'male')->whereDate('created_at', $today)->count();
        $totalFemalesToday = User::where('role', 'female')->whereDate('created_at', $today)->count();
        $totalMediatorsToday = User::where('role', 'mediator')->whereDate('created_at', $today)->count();

        $totalMalesWeek = User::where('role', 'male')->whereBetween('created_at', [$week_start, Carbon::now()])->count();
        $totalFemalesWeek = User::where('role', 'female')->whereBetween('created_at', [$week_start, Carbon::now()])->count();
        $totalMediatorsWeek = User::where('role', 'mediator')->whereBetween('created_at', [$week_start, Carbon::now()])->count();

        $totalMalesMonth = User::where('role', 'male')->whereBetween('created_at', [$month_start, Carbon::now()])->count();
        $totalFemalesMonth = User::where('role', 'female')->whereBetween('created_at', [$month_start, Carbon::now()])->count();
        $totalMediatorsMonth = User::where('role', 'mediator')->whereBetween('created_at', [$month_start, Carbon::now()])->count();

        $successfulPayments = 0;
        $failedPayments = 0;
        $refundRequestsLast72h = 0;

        $activeMediators = User::where('role', 'mediator')->count();
        $topMediators = User::where('role', 'mediator')
            ->withCount('supervisedWomen')
            ->orderByDesc('supervised_women_count')
            ->take(5)
            ->get();

        return view('admin.super_dashboard', compact(
            'totalMalesToday',
            'totalFemalesToday',
            'totalMediatorsToday',
            'totalMalesWeek',
            'totalFemalesWeek',
            'totalMediatorsWeek',
            'totalMalesMonth',
            'totalFemalesMonth',
            'totalMediatorsMonth',
            'successfulPayments',
            'failedPayments',
            'refundRequestsLast72h',
            'activeMediators',
            'topMediators'
        ));
    }

    public function opsAdmin()
    {
        return view('admin.ops_dashboard');
    }

    public function reviewer()
    {
        return view('admin.reviewer_dashboard');
    }

    public function finance()
    {
        $total = PaymentRequest::count();
        $accepted = PaymentRequest::where('status', 'accepted')->count();
        $rejected = PaymentRequest::where('status', 'rejected')->count();
        $pending = PaymentRequest::where('status', 'pending')->count();

        $paymentRequests = PaymentRequest::with('user')->orderByDesc('requested_at')->get();

        return view('admin.finance.finance_dashboard', compact(
            'total',
            'accepted',
            'rejected',
            'pending',
            'paymentRequests'
        ));
    }

    public function support()
    {
        return view('admin.support_dashboard');
    }

    public function accountManager()
    {
        $admin = auth()->guard('admin')->user();

        if ($admin->role !== 'Account Manager') {
            abort(403, 'غير مسموح بالدخول');
        }

        $assignedUsersCount = User::where('account_manager_id', $admin->id)->count();

        $supervisedUsersCount = User::where('account_manager_id', $admin->id)
            ->where('restricted', 1)
            ->count();

        $requestsCount = ContactRequest::whereHas('maleUser', function ($query) use ($admin) {
            $query->where('account_manager_id', $admin->id);
        })->count();

        $assignedMen = User::where('account_manager_id', $admin->id)
            ->where('role', 'male')
            ->get();

        $assignedWomen = User::where('account_manager_id', $admin->id)
            ->where('role', 'female')
            ->get();

        $totalCompatibility = 0;
        $totalPairs = 0;

        foreach ($assignedMen as $man) {
            foreach ($assignedWomen as $woman) {
                $score = $man->calculateCompatibilityWith($woman);
                $totalCompatibility += $score;
                $totalPairs++;
            }
        }

        $averageCompatibility = $totalPairs > 0 ? round($totalCompatibility / $totalPairs, 2) : 0;
        $topCompatiblePairs = [];

        foreach ($assignedMen as $man) {
            foreach ($assignedWomen as $woman) {
                $score = $man->calculateCompatibilityWith($woman);

                if ($score > 0) {
                    $details = $man->getCompatibilityDetails($woman);

                    $topCompatiblePairs[] = [
                        'man'       => $man,
                        'woman'     => $woman,
                        'score'     => $score,
                        'matched'   => $details['matched'],
                        'unmatched' => $details['unmatched'],
                    ];
                }
            }
        }

        usort($topCompatiblePairs, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $topCompatiblePairs = array_slice($topCompatiblePairs, 0, 10);

        return view('admin.account_dashboard', compact(
            'admin',
            'assignedUsersCount',
            'supervisedUsersCount',
            'requestsCount',
            'averageCompatibility',
            'topCompatiblePairs'
        ));
    }

    public function mediatorManager()
    {
        $mediatorsCount = User::where('role', 'mediator')->count();

        $womenCount = User::where('role', 'female')
            ->whereNotNull('mediator_id')
            ->count();

        return view('admin.mediator_dashboard', compact('mediatorsCount', 'womenCount'));
    }
}