@extends('layouts.admin')

@section('title', 'لوحة تحكم مدير الحساب')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

@php
    use App\Models\User;

    $admin = auth()->guard('admin')->user();
    $usersTable = (new User())->getTable();
    $hasAccountManager = \Illuminate\Support\Facades\Schema::hasColumn($usersTable, 'account_manager_id');
    $hasRestricted = \Illuminate\Support\Facades\Schema::hasColumn($usersTable, 'restricted');
    $hasIsActive = \Illuminate\Support\Facades\Schema::hasColumn($usersTable, 'is_active');
    $hasRole = \Illuminate\Support\Facades\Schema::hasColumn($usersTable, 'role');

    $usersQuery = User::query();
    if ($hasAccountManager) {
        $usersQuery->where('account_manager_id', $admin->id);
    } else {
        $usersQuery->whereRaw('1 = 0');
    }

    $usersCollection = $usersQuery->get();

    $totalUsers = $usersCollection->count();
    $activeUsers = $hasIsActive ? $usersCollection->where('is_active', 1)->count() : $totalUsers;
    $inactiveUsers = $hasIsActive ? $usersCollection->where('is_active', 0)->count() : 0;
    $maleUsers = $hasRole ? $usersCollection->where('role', 'male')->count() : 0;
    $femaleUsers = $hasRole ? $usersCollection->where('role', 'female')->count() : 0;
    $supervisedUsersCollection = $hasRestricted ? $usersCollection->where('restricted', 1) : $usersCollection;

    $malePercent = $totalUsers > 0 ? round(($maleUsers / $totalUsers) * 100) : 0;
    $femalePercent = $totalUsers > 0 ? round(($femaleUsers / $totalUsers) * 100) : 0;
    $activePercent = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
    $inactivePercent = $totalUsers > 0 ? round(($inactiveUsers / $totalUsers) * 100) : 0;

    $resolvedAssignedUsersCount = $assignedUsersCount ?? $totalUsers;
    $resolvedSupervisedUsersCount = $supervisedUsersCount ?? $supervisedUsersCollection->count();
    $resolvedRequestsCount = $requestsCount ?? 0;
    $resolvedAverageCompatibility = $averageCompatibility ?? 0;
    $resolvedTopCompatiblePairs = collect($topCompatiblePairs ?? []);
@endphp

<style>
.manager-dashboard{
    max-width: 1320px;
    margin: 26px auto;
    padding: 0 20px;
}

.dashboard-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.dashboard-card{
    background: linear-gradient(180deg, rgba(255,255,255,.96), rgba(248,250,252,.92));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 24px;
    padding: 28px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
}

.dashboard-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.dashboard-title-wrap{
    min-width: 0;
}

.dashboard-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.9rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.02em;
}

.dashboard-title i{
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.15);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
    flex-shrink: 0;
}

.dashboard-subtitle{
    margin: 8px 0 0;
    color: #64748b;
    font-size: .97rem;
    font-weight: 600;
    line-height: 1.9;
}

.dashboard-badges{
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.dashboard-badge{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 16px;
    border-radius: 14px;
    background: linear-gradient(180deg, #f0fdf4, #dcfce7);
    border: 1px solid rgba(34,197,94,.18);
    color: #166534;
    font-size: .86rem;
    font-weight: 800;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
}

.kpi-grid{
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.kpi-card{
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 20px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
    text-align: center;
}

.kpi-card::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 4px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
}

.kpi-title{
    margin: 0 0 8px;
    color: #64748b;
    font-size: .86rem;
    font-weight: 800;
}

.kpi-value{
    color: #16a34a;
    font-size: 1.9rem;
    line-height: 1;
    font-weight: 900;
}

.stats-grid{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 20px;
}

.stats-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.stats-title{
    margin: 0 0 14px;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 900;
}

.progress-row{
    display: grid;
    gap: 8px;
    margin-bottom: 14px;
}

.progress-row:last-child{
    margin-bottom: 0;
}

.progress-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.progress-label{
    color: #0f172a;
    font-size: .9rem;
    font-weight: 800;
}

.progress-value{
    color: #166534;
    font-size: .86rem;
    font-weight: 900;
}

.progress-track{
    width: 100%;
    height: 11px;
    background: rgba(226,232,240,.92);
    border-radius: 999px;
    overflow: hidden;
    box-shadow: inset 0 1px 2px rgba(15,23,42,.04);
}

.progress-fill{
    height: 100%;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    border-radius: 999px;
}

.pairs-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
    margin-bottom: 20px;
}

.pairs-title{
    margin: 0 0 14px;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 900;
}

.pair-row{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid rgba(226,232,240,.8);
}

.pair-row:last-child{
    border-bottom: none;
}

.pair-name{
    color: #111827;
    font-size: .92rem;
    font-weight: 800;
    line-height: 1.6;
}

.pair-score{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 72px;
    padding: 7px 12px;
    border-radius: 999px;
    background: #dcfce7;
    color: #166534;
    font-size: .84rem;
    font-weight: 900;
}

.users-table-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
    overflow: hidden;
}

.table-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 20px;
    border-bottom: 1px solid rgba(226,232,240,.88);
    background: rgba(255,255,255,.72);
}

.table-title{
    margin: 0;
    color: #0f172a;
    font-size: 1.05rem;
    font-weight: 900;
}

.table-subtitle{
    margin: 4px 0 0;
    color: #64748b;
    font-size: .88rem;
    font-weight: 600;
}

.table-responsive{
    overflow-x: auto;
}

.users-table{
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 760px;
}

.users-table thead th{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    padding: 15px 14px;
    text-align: center;
    font-weight: 900;
    font-size: .92rem;
    white-space: nowrap;
}

.users-table tbody td{
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid rgba(226,232,240,.8);
    background: rgba(255,255,255,.92);
    color: #0f172a;
    font-weight: 700;
    vertical-align: middle;
}

.users-table tbody tr:nth-child(even) td{
    background: rgba(248,250,252,.96);
}

.users-table tbody tr:hover td{
    background: rgba(240,253,244,.9);
}

.user-cell{
    text-align: right !important;
}

.user-info{
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar{
    width: 40px;
    height: 40px;
    border-radius: 14px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 900;
    font-size: 1rem;
    flex-shrink: 0;
    box-shadow: 0 10px 20px rgba(34,197,94,.18);
}

.user-meta{
    min-width: 0;
}

.user-name{
    color: #111827;
    font-size: .94rem;
    font-weight: 900;
    line-height: 1.5;
    word-break: break-word;
    margin-bottom: 3px;
}

.user-email{
    color: #64748b;
    font-size: .82rem;
    font-weight: 700;
    line-height: 1.5;
    word-break: break-word;
}

.badge{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: .8rem;
    font-weight: 800;
    min-width: 72px;
}

.badge-active{
    background: #dcfce7;
    color: #166534;
}

.badge-inactive{
    background: #fee2e2;
    color: #991b1b;
}

.badge-type{
    background: #ecfdf5;
    color: #166534;
}

.empty-state{
    text-align: center;
    padding: 52px 20px;
}

.empty-state i{
    width: 76px;
    height: 76px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 24px;
    margin-bottom: 14px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.14);
    font-size: 1.7rem;
}

.empty-state h3{
    margin: 0 0 8px;
    color: #0f172a;
    font-size: 1.12rem;
    font-weight: 900;
}

.empty-state p{
    margin: 0;
    color: #64748b;
    font-size: .95rem;
    font-weight: 600;
}

@media (max-width: 1100px){
    .kpi-grid{
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .stats-grid{
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px){
    .manager-dashboard{
        padding: 0 14px;
        margin: 18px auto;
    }

    .dashboard-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .dashboard-card{
        padding: 20px 16px;
        border-radius: 20px;
    }

    .dashboard-header,
    .table-header{
        flex-direction: column;
        align-items: stretch;
    }

    .dashboard-title{
        font-size: 1.5rem;
    }

    .kpi-grid{
        grid-template-columns: 1fr;
    }
}
</style>

<div class="manager-dashboard">
    <div class="dashboard-shell">
        <div class="dashboard-card">

            <div class="dashboard-header">
                <div class="dashboard-title-wrap">
                    <h1 class="dashboard-title">
                        <i class="fa-solid fa-user-tie"></i>
                        لوحة تحكم مدير الحساب
                    </h1>
                    <div class="dashboard-subtitle">
                        متابعة الحسابات والطلبات والتوافق من نفس الصفحة، مع عرض بيانات الحسابات التابعة الفعلية لمدير الحساب الحالي.
                    </div>
                </div>

                <div class="dashboard-badges">
                    <div class="dashboard-badge">
                        <i class="fas fa-users"></i>
                        إجمالي الحسابات: {{ $resolvedAssignedUsersCount }}
                    </div>

                    <div class="dashboard-badge">
                        <i class="fas fa-chart-line"></i>
                        عرض حي للبيانات الفعلية
                    </div>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-title">إجمالي الحسابات التابعة</div>
                    <div class="kpi-value">{{ $resolvedAssignedUsersCount }}</div>
                </div>

                

                <div class="kpi-card">
                    <div class="kpi-title">طلبات التواصل</div>
                    <div class="kpi-value">{{ $resolvedRequestsCount }}</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-title">متوسط التوافق</div>
                    <div class="kpi-value">{{ $resolvedAverageCompatibility }}%</div>
                </div>
            </div>

            @if($totalUsers > 0)
                <div class="stats-grid">
                    <div class="stats-card">
                        <h2 class="stats-title">توزيع المستخدمين</h2>

                        <div class="progress-row">
                            <div class="progress-head">
                                <span class="progress-label">الرجال</span>
                                <span class="progress-value">{{ $maleUsers }} • {{ $malePercent }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $malePercent }}%;"></div>
                            </div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-head">
                                <span class="progress-label">النساء</span>
                                <span class="progress-value">{{ $femaleUsers }} • {{ $femalePercent }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $femalePercent }}%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card">
                        <h2 class="stats-title">حالة الحسابات</h2>

                        <div class="progress-row">
                            <div class="progress-head">
                                <span class="progress-label">نشط</span>
                                <span class="progress-value">{{ $activeUsers }} • {{ $activePercent }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $activePercent }}%;"></div>
                            </div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-head">
                                <span class="progress-label">غير نشط</span>
                                <span class="progress-value">{{ $inactiveUsers }} • {{ $inactivePercent }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $inactivePercent }}%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($resolvedTopCompatiblePairs->count())
                <div class="pairs-card">
                    <h2 class="pairs-title">أفضل حالات التوافق</h2>

                    @foreach($resolvedTopCompatiblePairs as $pair)
                        <div class="pair-row">
                            <div class="pair-name">
                                {{ data_get($pair, 'man.name', '—') }}
                                <span style="color:#94a3b8;"> + </span>
                                {{ data_get($pair, 'woman.name', '—') }}
                            </div>

                            <div class="pair-score">
                                {{ data_get($pair, 'score', 0) }}%
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="users-table-card">
                <div class="table-header">
                    <div>
                        <h2 class="table-title">الحسابات التابعة</h2>
                        <p class="table-subtitle">القائمة التالية تعرض الحسابات المرتبطة فعليًا بمدير الحساب الحالي.</p>
                    </div>
                </div>

                @if($usersCollection->count())
                    <div class="table-responsive">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>المستخدم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>النوع</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usersCollection as $user)
                                    <tr>
                                        <td class="user-cell">
                                            <div class="user-info">
                                                <div class="avatar">
                                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div class="user-meta">
                                                    <div class="user-name">{{ $user->name ?? '—' }}</div>
                                                    <div class="user-email">#{{ $user->id ?? '—' }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>{{ $user->email ?? '—' }}</td>

                                        <td>
                                            <span class="badge badge-type">
                                                {{ ($user->role ?? null) == 'male' ? 'رجل' : (($user->role ?? null) == 'female' ? 'امرأة' : 'غير محدد') }}
                                            </span>
                                        </td>

                                        <td>
                                            @if(($user->is_active ?? 0))
                                                <span class="badge badge-active">نشط</span>
                                            @else
                                                <span class="badge badge-inactive">غير نشط</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <h3>لا توجد حسابات تابعة حاليًا</h3>
                        <p>بمجرد إسناد مستخدمين إلى مدير الحساب الحالي ستظهر البيانات هنا تلقائيًا.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

@endsection