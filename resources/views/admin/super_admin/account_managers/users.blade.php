@extends('layouts.admin')

@section('title', 'المستخدمين الموكلين')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

@php
    $usersCount = $users->count();
@endphp

<style>
.assigned-users-page{
    max-width: 1320px;
    margin: 26px auto;
    padding: 0 20px;
}

.assigned-users-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.assigned-users-card{
    background: linear-gradient(180deg, rgba(255,255,255,.96), rgba(248,250,252,.92));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 24px;
    padding: 28px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
}

.page-header{
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 18px;
    align-items: stretch;
    margin-bottom: 22px;
}

.page-kpi{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.page-kpi-label{
    margin: 0 0 10px;
    color: #64748b;
    font-size: .92rem;
    font-weight: 800;
}

.page-kpi-value{
    color: #16a34a;
    font-size: 2.2rem;
    line-height: 1;
    font-weight: 900;
}

.page-hero{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px 24px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.page-title-row{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.page-title-wrap{
    min-width: 0;
}

.page-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.9rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.02em;
}

.page-title i{
    width: 46px;
    height: 46px;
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

.page-subtitle{
    margin: 8px 0 0;
    color: #64748b;
    font-size: .97rem;
    font-weight: 600;
    line-height: 1.9;
}

.hero-badges{
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-start;
}

.hero-badge{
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

.top-toolbar{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin: 18px 0 0;
}

.back-link{
    min-height: 46px;
    padding: 11px 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff !important;
    text-decoration: none;
    font-size: .9rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 10px 22px rgba(34,197,94,.22);
    transition: all .18s ease;
    border: 1px solid rgba(22,163,74,.14);
}

.back-link:hover{
    transform: translateY(-1px);
    background: linear-gradient(135deg, #16a34a, #15803d);
    box-shadow: 0 14px 28px rgba(34,197,94,.28);
    color: #ffffff !important;
}

.table-card{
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

.table-header-title{
    margin: 0;
    color: #0f172a;
    font-size: 1.05rem;
    font-weight: 900;
}

.table-header-subtitle{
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
    min-width: 940px;
}

.users-table thead th{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #ffffff;
    padding: 15px 14px;
    text-align: center;
    font-size: .93rem;
    font-weight: 900;
    white-space: nowrap;
}

.users-table tbody td{
    padding: 16px 14px;
    text-align: center;
    color: #0f172a;
    font-weight: 700;
    border-bottom: 1px solid rgba(226,232,240,.8);
    background: rgba(255,255,255,.92);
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

.user-avatar{
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff;
    font-size: 1rem;
    font-weight: 900;
    flex-shrink: 0;
    box-shadow: 0 10px 20px rgba(34,197,94,.18);
}

.user-meta{
    min-width: 0;
}

.user-name{
    margin: 0 0 4px;
    color: #111827;
    font-size: .95rem;
    font-weight: 900;
    line-height: 1.5;
    word-break: break-word;
}

.user-id{
    color: #64748b;
    font-size: .8rem;
    font-weight: 700;
}

.user-email{
    color: #1f2937;
    font-size: .9rem;
    font-weight: 700;
    line-height: 1.6;
    word-break: break-word;
}

.assign-form{
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.account-manager-select{
    min-width: 220px;
    height: 44px;
    background: #ffffff;
    border: 1px solid rgba(203,213,225,.92);
    border-radius: 14px;
    color: #0f172a;
    padding: 0 14px;
    font-size: .92rem;
    font-weight: 700;
    transition: all .2s ease;
    box-shadow: inset 0 1px 2px rgba(15,23,42,.03);
}

.account-manager-select:focus{
    outline: none;
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    background: #fff;
}

.btn-primary{
    min-height: 44px;
    padding: 10px 16px;
    border-radius: 14px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff !important;
    font-size: .9rem;
    font-weight: 800;
    border: 1px solid rgba(22,163,74,.14);
    cursor: pointer;
    transition: all .18s ease;
    box-shadow: 0 10px 22px rgba(34,197,94,.22);
}

.btn-primary:hover{
    transform: translateY(-1px);
    background: linear-gradient(135deg, #16a34a, #15803d);
    box-shadow: 0 14px 28px rgba(34,197,94,.28);
}

.btn-primary,
.btn-primary *{
    color: #ffffff !important;
}

.pagination-wrap{
    display: flex;
    justify-content: center;
    padding: 20px 16px 6px;
}

.empty-state{
    text-align: center;
    padding: 52px 20px;
    border-radius: 22px;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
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
    .page-header{
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px){
    .assigned-users-page{
        padding: 0 14px;
        margin: 18px auto;
    }

    .assigned-users-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .assigned-users-card{
        padding: 20px 16px;
        border-radius: 20px;
    }

    .page-title-row,
    .top-toolbar,
    .table-header{
        flex-direction: column;
        align-items: stretch;
    }

    .page-title{
        font-size: 1.5rem;
    }

    .hero-badges{
        justify-content: flex-start;
    }

    .assign-form{
        flex-direction: column;
        align-items: stretch;
    }

    .account-manager-select,
    .btn-primary,
    .back-link{
        width: 100%;
    }
}
</style>

<div class="assigned-users-page">
    <div class="assigned-users-shell">
        <div class="assigned-users-card">

            <div class="page-header">
                <div class="page-kpi">
                    <p class="page-kpi-label">عدد المستخدمين في الصفحة</p>
                    <div class="page-kpi-value">{{ $usersCount }}</div>
                </div>

                <div class="page-hero">
                    <div class="page-title-row">
                        <div class="page-title-wrap">
                            <h1 class="page-title">
                                <i class="fas fa-users"></i>
                                المستخدمين الموكلين
                            </h1>
                            <p class="page-subtitle">
                                المستخدمون التابعون لمدير الحساب:
                                <strong>{{ $accountManager->name }}</strong>
                                — يمكنك مراجعة الإسناد الحالي وإعادة تعيين أي مستخدم إلى مدير حساب آخر من نفس الصفحة.
                            </p>
                        </div>

                        <div class="hero-badges">
                            <div class="hero-badge">
                                <i class="fas fa-user-tie"></i>
                                {{ $accountManager->name }}
                            </div>

                            <div class="hero-badge">
                                <i class="fas fa-envelope"></i>
                                {{ $accountManager->email }}
                            </div>
                        </div>
                    </div>

                    <div class="top-toolbar">
                        <a href="{{ url('/admin/super-admin/account-managers') }}" class="back-link">
                            <i class="fas fa-arrow-right"></i>
                            الرجوع إلى مدراء الحسابات
                        </a>
                    </div>
                </div>
            </div>

            @if($users->count())
                <div class="table-card">
                    <div class="table-header">
                        <div>
                            <h2 class="table-header-title">قائمة المستخدمين التابعين</h2>
                            <p class="table-header-subtitle">يمكنك تغيير مدير الحساب المسؤول عن أي مستخدم مباشرة من الجدول التالي.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="users-table" aria-label="Assigned users list">
                            <thead>
                                <tr>
                                    <th>المستخدم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>إعادة التعيين</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td class="user-cell">
                                        <div class="user-info">
                                            <div class="user-avatar">
                                                {{ mb_strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div class="user-meta">
                                                <div class="user-name">{{ $user->name }}</div>
                                                <div class="user-id">#{{ $user->id }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.superadmin.user.assign-account-manager', $user->id) }}" method="post" class="assign-form">
                                            @csrf

                                            <select name="account_manager_id" class="account-manager-select" required>
                                                <option value="">اختر مدير الحساب</option>
                                                @foreach($accountManagers as $managerOption)
                                                <option value="{{ $managerOption->id }}" {{ $user->account_manager_id == $managerOption->id ? 'selected' : '' }}>
                                                    {{ $managerOption->name }}
                                                </option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="btn-primary">
                                                <i class="fas fa-check"></i>
                                                تعيين
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrap">
                        {{ $users->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <h3>لا يوجد مستخدمون موكلون لهذا المدير</h3>
                    <p>لم يتم العثور على أي مستخدمين تابعين لمدير الحساب الحالي.</p>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection