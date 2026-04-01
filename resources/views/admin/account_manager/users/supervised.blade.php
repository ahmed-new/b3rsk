@extends('layouts.admin')

@section('title', 'المستخدمون تحت إشرافك')

@section('content')
<style>
    .supervised-users-page{
        max-width: 1180px;
        margin: 0 auto;
    }

    .supervised-users-shell{
        background: rgba(255,255,255,.64);
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 24px;
        box-shadow: 0 24px 70px rgba(15,23,42,.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 22px;
    }

    .supervised-users-header{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom: 20px;
    }

    .supervised-users-title-wrap{
        display:flex;
        align-items:center;
        gap:14px;
    }

    .supervised-users-title-icon{
        width:58px;
        height:58px;
        border-radius:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        color:#fff;
        font-size:1.45rem;
        box-shadow: 0 18px 36px rgba(47,94,67,.24);
        flex-shrink:0;
    }

    .supervised-users-title{
        margin:0;
        color:#0f172a;
        font-size:1.65rem;
        font-weight:950;
        line-height:1.2;
    }

    .supervised-users-subtitle{
        margin:6px 0 0;
        color:#64748b;
        font-size:.98rem;
        font-weight:700;
        line-height:1.6;
    }

    .supervised-users-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:center;
    }

    .supervised-users-btn{
        min-height:46px;
        padding:0 16px;
        border-radius:14px;
        font-size:.95rem;
        font-weight:900;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        text-decoration:none;
        white-space:nowrap;
        transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
    }

    .supervised-users-btn:hover{
        transform: translateY(-1px);
    }

    .supervised-users-btn.primary{
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green)) !important;
        color:#fff !important;
        box-shadow: 0 16px 36px rgba(47,94,67,.22);
    }

    .supervised-users-btn.outline{
        background: rgba(255,255,255,.85) !important;
        color: var(--brand-green) !important;
        border: 1px solid rgba(90,147,107,.35) !important;
        box-shadow: 0 14px 28px rgba(15,23,42,.08);
    }

    .supervised-users-count{
        display:inline-flex;
        align-items:center;
        gap:8px;
        min-height:42px;
        padding:0 14px;
        border-radius:999px;
        background: rgba(90,147,107,.10);
        color:#166534;
        border:1px solid rgba(90,147,107,.18);
        font-weight:900;
        font-size:.92rem;
        white-space:nowrap;
    }

    .supervised-users-filters{
        display:grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap:12px;
        margin-bottom: 20px;
        padding: 16px;
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(15,23,42,.08);
        border-radius: 18px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.65);
    }

    .supervised-users-filter-actions{
        grid-column: 1 / -1;
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:center;
    }

    .supervised-users-table-card{
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 22px;
        box-shadow: 0 20px 48px rgba(15,23,42,.10);
        overflow:hidden;
    }

    .supervised-users-table-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        padding: 16px 18px;
        border-bottom:1px solid rgba(15,23,42,.08);
        background: linear-gradient(180deg, rgba(90,147,107,.10), rgba(90,147,107,.04));
    }

    .supervised-users-table-title{
        display:flex;
        align-items:center;
        gap:10px;
        color:#0f172a;
        font-size:1.05rem;
        font-weight:950;
    }

    .supervised-users-table-title i{
        color: var(--brand-green);
    }

    .supervised-users-table-note{
        color:#64748b;
        font-size:.9rem;
        font-weight:700;
    }

    .supervised-users-table-wrap{
        overflow:auto;
    }

    .supervised-users-table{
        width:100%;
        min-width: 920px;
        border-collapse: separate;
        border-spacing: 0;
        background: transparent;
    }

    .supervised-users-table thead th{
        position: sticky;
        top: 0;
        z-index: 1;
        background: rgba(248,250,252,.94);
        color:#0f172a;
        font-size:.95rem;
        font-weight:950;
        text-align:center;
        padding:14px 12px;
        border-bottom:1px solid rgba(15,23,42,.10);
        white-space:nowrap;
    }

    .supervised-users-table tbody td{
        padding:16px 12px;
        text-align:center;
        vertical-align:middle;
        color:#0f172a;
        border-bottom:1px solid rgba(15,23,42,.06);
        font-weight:700;
        background: rgba(255,255,255,.50);
    }

    .supervised-users-table tbody tr:hover td{
        background: rgba(90,147,107,.06);
    }

    .user-name-cell{
        font-weight:950;
        color:#0f172a;
    }

    .user-email-cell{
        color:#334155;
        direction:ltr;
        text-align:center;
        font-weight:800;
    }

    .role-pill{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:7px 12px;
        border-radius:999px;
        font-weight:900;
        font-size:.9rem;
        white-space:nowrap;
        background: rgba(90,147,107,.10);
        border:1px solid rgba(90,147,107,.18);
        color:#166534;
    }

    .progress-wrap{
        display:flex;
        align-items:center;
        gap:10px;
        justify-content:center;
        flex-wrap:wrap;
    }

    .progress-track{
        width: 170px;
        height: 10px;
        border-radius: 999px;
        background: rgba(148,163,184,.22);
        overflow:hidden;
        border: 1px solid rgba(148,163,184,.18);
    }

    .progress-track > span{
        display:block;
        height:100%;
        width:0%;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
    }

    .progress-text{
        font-weight:900;
        font-size:.92rem;
        color:#166534;
        white-space:nowrap;
    }

    .user-actions{
        display:flex;
        gap:10px;
        justify-content:center;
        flex-wrap:wrap;
    }

    .edit-btn{
        min-height:44px;
        padding:0 16px;
        border-radius:14px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        font-size:.95rem;
        font-weight:900;
        text-decoration:none;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green)) !important;
        color:#fff !important;
        box-shadow: 0 16px 36px rgba(47,94,67,.22);
        transition: transform .12s ease, filter .12s ease;
    }

    .edit-btn:hover{
        transform: translateY(-1px);
        filter: brightness(1.02);
    }

    .muted{
        color:#94a3b8;
        font-weight:800;
    }

    .empty-users-state{
        padding: 34px 20px;
        text-align:center;
    }

    .empty-users-state i{
        width:64px;
        height:64px;
        border-radius:20px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        margin-bottom:14px;
        font-size:1.5rem;
        color:#fff;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        box-shadow: 0 16px 36px rgba(47,94,67,.20);
    }

    .empty-users-state h3{
        margin:0 0 8px;
        color:#0f172a;
        font-size:1.15rem;
        font-weight:950;
    }

    .empty-users-state p{
        margin:0;
        color:#64748b;
        font-size:.95rem;
        font-weight:700;
    }

    .pagination-container{
        margin-top: 0;
        display:flex;
        justify-content:center;
        padding: 18px 16px 20px;
        border-top:1px solid rgba(15,23,42,.06);
        background: rgba(255,255,255,.42);
    }

    .supervised-users-summary{
        margin-top:12px;
        text-align:center;
        color:#64748b;
        font-size:.92rem;
        font-weight:800;
    }

    @media (max-width: 1100px){
        .supervised-users-filters{
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px){
        .supervised-users-shell{
            padding:16px;
            border-radius:20px;
        }

        .supervised-users-title{
            font-size:1.42rem;
        }

        .supervised-users-title-wrap{
            width:100%;
        }

        .supervised-users-actions{
            width:100%;
        }

        .supervised-users-actions .supervised-users-btn{
            width:100%;
        }

        .supervised-users-count{
            width:100%;
            justify-content:center;
        }

        .supervised-users-filters{
            grid-template-columns: 1fr;
            padding:14px;
        }

        .supervised-users-filter-actions .btn{
            width:100%;
        }

        .supervised-users-table-head{
            padding:14px;
        }

        .progress-track{
            width:140px;
        }
    }
</style>

@php
    $roleAr = [
        'male' => 'عريس',
        'female' => 'عروسة',
        'mediator' => 'وسيط',
    ];

    $roleIcon = [
        'male' => 'fa-solid fa-person',
        'female' => 'fa-solid fa-person-dress',
        'mediator' => 'fa-solid fa-handshake',
    ];

    $cleanEmail = function($email){
        if (!$email) return null;
        $e = (string)$email;
        if (str_starts_with($e, 'no-email-') && str_ends_with($e, '@b3rsk.local')) return null;
        return $e;
    };
@endphp

<div class="supervised-users-page">
    <div class="supervised-users-shell">
        <div class="supervised-users-header">
            <div class="supervised-users-title-wrap">
                <div class="supervised-users-title-icon">
                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                </div>

                <div>
                    <h1 class="supervised-users-title">المستخدمون الذين أنشأتهم تحت إشرافك</h1>
                    <p class="supervised-users-subtitle">
                        إدارة المستخدمين التابعين لك 
                    </p>
                </div>
            </div>

            <div class="supervised-users-actions">
                <a class="supervised-users-btn primary" href="{{ route('admin.account_manager.users.create', ['type' => 'male']) }}">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>إضافة عريس</span>
                </a>

                <a class="supervised-users-btn primary" href="{{ route('admin.account_manager.users.create', ['type' => 'female']) }}">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>إضافة عروسة</span>
                </a>
            </div>
        </div>

        <div class="supervised-users-count">
            <i class="fa-solid fa-list-check" aria-hidden="true"></i>
            <span>
                {{ method_exists($users,'total') ? $users->total() : $users->count() }}
                مستخدم
            </span>
        </div>

        <form method="GET" action="{{ route('admin.account.supervised.users') }}" class="supervised-users-filters" style="margin-top:16px;">
            <input
                type="text"
                name="search_name"
                placeholder="بحث بالاسم"
                value="{{ request('search_name') }}"
                class="admin-input"
            >

            <input
                type="text"
                name="search_email"
                placeholder="بحث بالإيميل"
                value="{{ request('search_email') }}"
                class="admin-input"
            >

            <input
                type="text"
                name="search_phone"
                placeholder="بحث بالجوال"
                value="{{ request('search_phone') }}"
                class="admin-input"
            >

            <select name="search_role" class="admin-input">
                <option value="">اختيار الدور</option>
                <option value="male" {{ request('search_role') == 'male' ? 'selected' : '' }}>عريس</option>
                <option value="female" {{ request('search_role') == 'female' ? 'selected' : '' }}>عروسة</option>
                <option value="mediator" {{ request('search_role') == 'mediator' ? 'selected' : '' }}>وسيط</option>
            </select>

            <div class="supervised-users-filter-actions">
                <button type="submit" class="btn btn-outline">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    بحث
                </button>

                <a href="{{ route('admin.account.supervised.users') }}" class="btn btn-outline">
                    <i class="fa-solid fa-rotate-left"></i>
                    مسح الفلاتر
                </a>
            </div>
        </form>

        <div class="supervised-users-table-card">
            <div class="supervised-users-table-head">
                <div class="supervised-users-table-title">
                    <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                    <span>قائمة المستخدمين تحت الإشراف</span>
                </div>

                <div class="supervised-users-table-note">
                    تم توحيد الجدول والأزرار والبادجات مع ثيم الأدمن
                </div>
            </div>

            @if($users->count())
                <div class="supervised-users-table-wrap">
                    <table class="supervised-users-table" aria-label="Users supervised list">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>البريد</th>
                                <th>الهاتف</th>
                                <th>الدور</th>
                                <th>نسبة اكتمال الملف</th>
                                <th>تحكم</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                @php
                                    $role = $user->role;
                                    $pct = (float)($user->completion_percentage ?? 0);
                                    if ($pct < 0) $pct = 0;
                                    if ($pct > 100) $pct = 100;

                                    $emailToShow = $cleanEmail($user->email);
                                @endphp

                                <tr>
                                    <td class="user-name-cell">{{ $user->name ?: '—' }}</td>

                                    <td class="user-email-cell">
                                        @if($emailToShow)
                                            {{ $emailToShow }}
                                        @else
                                            <span class="muted">—</span>
                                        @endif
                                    </td>

                                    <td>{{ $user->phone ?: '—' }}</td>

                                    <td>
                                        <span class="role-pill">
                                            <i class="{{ $roleIcon[$role] ?? 'fa-solid fa-user' }}"></i>
                                            {{ $roleAr[$role] ?? $role }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="progress-wrap">
                                            <div class="progress-track" aria-label="Completion">
                                                <span style="width: {{ $pct }}%"></span>
                                            </div>
                                            <span class="progress-text">{{ $pct }}%</span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="user-actions">
                                            <a href="{{ route('admin.account.users.edit', $user->id) }}" class="edit-btn" aria-label="عرض وتعديل المستخدم">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                <span>تعديل</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-container">
                    {{ $users->appends(request()->query())->links() }}
                </div>

                @if(method_exists($users,'total') && $users->total() > 0)
                    <div class="supervised-users-summary">
                        عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }} من أصل {{ $users->total() }} مستخدم
                    </div>
                @endif
            @else
                <div class="empty-users-state">
                    <i class="fa-solid fa-inbox"></i>
                    <h3>لا يوجد مستخدمون حاليًا</h3>
                    <p>جرّب تعديل الفلاتر أو أعد تحميل القائمة مرة أخرى.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection