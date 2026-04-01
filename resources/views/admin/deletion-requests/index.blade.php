@extends('layouts.admin')

@section('title', 'طلبات حذف الحسابات')

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-user-slash"></i>
            طلبات حذف الحسابات
        </h1>

        <div class="admin-badge" style="font-size: .95rem; padding: 8px 14px;">
            @php
                $totalCount = $requests->total();
                $pendingCount = $requests->where('status', 'pending')->count();
            @endphp
            الإجمالي: {{ $totalCount }} | قيد الانتظار: {{ $pendingCount }}
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="admin-table-wrap">
                <table class="admin-table" aria-label="Account Deletion Requests Table">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>المستخدم</th>
                            <th>سبب الحذف</th>
                            <th>الحالة</th>
                            <th>تاريخ الطلب</th>
                            <th>المسؤول المعالج</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>#{{ $request->id }}</td>

                                <td>
                                    <div style="font-weight: 800; color: var(--admin-ink);">
                                        {{ $request->user->name ?? 'مستخدم محذوف' }}
                                    </div>

                                    <div class="admin-muted" style="font-size: .9rem; margin-top: 4px;">
                                        {{ $request->user->email ?? 'غير متوفر' }}
                                    </div>

                                    @if($request->user && Auth::guard('admin')->check() && $request->user->id == Auth::guard('admin')->user()->id)
                                        <div style="margin-top: 6px;">
                                            <span class="admin-status-badge is-neutral">أنت</span>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="deletion-reason" title="{{ $request->reason ?? 'لم يُذكر' }}">
                                        {{ $request->reason ? (Str::limit($request->reason, 30) ?? 'لم يُذكر') : 'لم يُذكر' }}
                                    </div>

                                    @if($request->admin_notes)
                                        <div class="admin-muted" style="margin-top: 6px; font-size: .85rem;">
                                            ملاحظة: {{ Str::limit($request->admin_notes, 20) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($request->status) {
                                            'pending' => 'is-pending',
                                            'approved' => 'is-approved',
                                            'rejected' => 'is-rejected',
                                            default => 'is-neutral',
                                        };

                                        $statusLabel = match($request->status) {
                                            'pending' => 'قيد الانتظار',
                                            'approved' => 'تمت الموافقة',
                                            'rejected' => 'مرفوض',
                                            default => 'غير محدد',
                                        };
                                    @endphp

                                    <span class="admin-status-badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>

                                <td>
                                    @if($request->admin)
                                        <div style="font-weight: 800; color: var(--admin-ink);">
                                            {{ $request->admin->name }}
                                        </div>

                                        @if($request->approved_at)
                                            <div class="admin-muted" style="margin-top: 4px; font-size: .85rem;">
                                                {{ $request->approved_at->format('Y-m-d') }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="admin-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($request->status == 'pending')
                                        <div class="deletion-actions-stack">
                                            <form method="POST" action="{{ route('admin.deletion.requests.approve', $request->id) }}" class="status-form">
                                                @csrf
                                                <button type="submit" class="admin-btn-primary admin-btn-sm">
                                                    <i class="fas fa-check"></i>
                                                    موافقة
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.deletion.requests.reject', $request->id) }}" class="status-form">
                                                @csrf
                                                <button type="submit" class="admin-btn-danger admin-btn-sm">
                                                    <i class="fas fa-times"></i>
                                                    رفض
                                                </button>
                                            </form>

                                            <a href="{{ route('admin.deletion.requests.show', $request->id) }}" class="admin-btn-secondary admin-btn-sm">
                                                <i class="fas fa-eye"></i>
                                                عرض التفاصيل
                                            </a>
                                        </div>
                                    @else
                                        <div class="deletion-actions-stack">
                                            @if($request->status == 'approved')
                                                <span class="admin-status-badge is-approved">
                                                    <i class="fas fa-check-circle"></i>
                                                    تمت الموافقة
                                                </span>
                                            @elseif($request->status == 'rejected')
                                                <span class="admin-status-badge is-rejected">
                                                    <i class="fas fa-times-circle"></i>
                                                    مرفوض
                                                </span>
                                            @endif

                                            <a href="{{ route('admin.deletion.requests.show', $request->id) }}" class="admin-btn-secondary admin-btn-sm">
                                                <i class="fas fa-eye"></i>
                                                عرض التفاصيل
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 28px;">
                                    <div class="admin-muted">
                                        <i class="fas fa-inbox"></i>
                                        لا توجد طلبات حذف حالياً.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="admin-pagination-wrap">
                    {{ $requests->links('pagination::simple-bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.admin-status-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    min-width:96px;
    padding:6px 12px;
    border-radius:999px;
    font-size:.85rem;
    font-weight:900;
    border:1px solid transparent;
    white-space:nowrap;
}

.admin-status-badge.is-pending{
    background:rgba(245,158,11,.12);
    color:#92400e;
    border-color:rgba(245,158,11,.24);
}

.admin-status-badge.is-approved{
    background:rgba(0,195,137,.12);
    color:#166534;
    border-color:rgba(0,195,137,.22);
}

.admin-status-badge.is-rejected{
    background:rgba(239,68,68,.10);
    color:#991b1b;
    border-color:rgba(239,68,68,.20);
}

.admin-status-badge.is-neutral{
    background:rgba(100,116,139,.12);
    color:#475569;
    border-color:rgba(100,116,139,.18);
}

.deletion-actions-stack{
    display:flex;
    flex-direction:column;
    gap:8px;
    align-items:center;
}

.status-form{
    margin:0;
}

.admin-btn-sm{
    padding:.52rem .95rem !important;
    font-size:.84rem !important;
    border-radius:12px !important;
    min-width:auto !important;
    box-shadow:none !important;
}

.admin-btn-danger{
    background:#ef4444 !important;
    color:#fff !important;
    border:none !important;
    border-radius:14px !important;
    font-weight:900 !important;
    text-decoration:none !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:8px !important;
    cursor:pointer !important;
}

.admin-btn-danger:hover{
    background:#dc2626 !important;
}

.deletion-reason{
    max-width:220px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
    color:var(--admin-text);
    font-weight:700;
}

.admin-pagination-wrap{
    margin-top:18px;
}

@media (max-width: 768px){
    .deletion-actions-stack{
        align-items:stretch;
    }

    .deletion-actions-stack .admin-btn-primary,
    .deletion-actions-stack .admin-btn-secondary,
    .deletion-actions-stack .admin-btn-danger{
        width:100%;
    }
}
</style>

@endsection