@extends('layouts.admin')

@section('title', 'طلبات التواصل')

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-envelope"></i>
            طلبات التواصل
        </h1>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="admin-table-wrap">
                <table class="admin-table" aria-label="Contact Requests Table">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>الذكر</th>
                            <th>الأنثى</th>
                            <th>الوسيط</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td>{{ $request->id }}</td>
                                <td>{{ $request->maleUser->name ?? '-' }}</td>
                                <td>{{ $request->femaleUser->name ?? '-' }}</td>
                                <td>{{ $request->mediator->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusClass = match($request->status) {
                                            'pending' => 'is-pending',
                                            'accepted' => 'is-accepted',
                                            'rejected' => 'is-rejected',
                                            default => 'is-pending',
                                        };

                                        $statusLabel = match($request->status) {
                                            'pending' => 'قيد الانتظار',
                                            'accepted' => 'تمت الموافقة',
                                            'rejected' => 'مرفوض',
                                            default => 'غير محدد',
                                        };
                                    @endphp

                                    <span class="admin-status-badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <form method="POST" action="{{ route('admin.contact_requests.updateStatus', $request->id) }}" class="admin-inline-actions">
                                            @csrf
                                            @method('PUT')

                                            <button name="status" value="accepted" type="submit" class="admin-btn-primary admin-btn-sm">
                                                قبول
                                            </button>

                                            <button name="status" value="rejected" type="submit" class="admin-btn-danger admin-btn-sm">
                                                رفض
                                            </button>
                                        </form>
                                    @elseif($request->status == 'accepted')
                                        <span class="admin-status-badge is-accepted">تمت الموافقة</span>
                                    @elseif($request->status == 'rejected')
                                        <span class="admin-status-badge is-rejected">مرفوض</span>
                                    @else
                                        <span class="admin-status-badge is-pending">لا يوجد إجراء</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.admin-inline-actions{
    display:inline-flex;
    gap:8px;
    align-items:center;
    flex-wrap:wrap;
    margin:0;
}

.admin-status-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:96px;
    padding:6px 12px;
    border-radius:999px;
    font-size:.85rem;
    font-weight:900;
    border:1px solid transparent;
    white-space:nowrap;
}

.admin-status-badge.is-pending{
    background:rgba(100,116,139,.12);
    color:#475569;
    border-color:rgba(100,116,139,.18);
}

.admin-status-badge.is-accepted{
    background:rgba(0,195,137,.12);
    color:#166534;
    border-color:rgba(0,195,137,.22);
}

.admin-status-badge.is-rejected{
    background:rgba(239,68,68,.10);
    color:#991b1b;
    border-color:rgba(239,68,68,.18);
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

@media (max-width: 768px){
    .admin-inline-actions{
        flex-direction:column;
        align-items:stretch;
    }

    .admin-inline-actions .admin-btn-primary,
    .admin-inline-actions .admin-btn-danger{
        width:100%;
    }
}
</style>

@endsection