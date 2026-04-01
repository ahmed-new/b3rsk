@extends('layouts.admin')

@section('title', 'تفاصيل طلب حذف الحساب')

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-trash-alt"></i>
            تفاصيل طلب حذف الحساب
        </h1>

        <a href="{{ route('admin.deletion.requests.index') }}" class="admin-btn-secondary">
            <i class="fas fa-arrow-right"></i>
            رجوع للقائمة
        </a>
    </div>

    @if(session('success'))
        <div class="admin-alert success deletion-alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button class="deletion-close-btn" type="button" onclick="this.parentElement.style.display='none'">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="admin-alert danger deletion-alert">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <button class="deletion-close-btn" type="button" onclick="this.parentElement.style.display='none'">&times;</button>
        </div>
    @endif

    @php
        $roleColors = [
            'female' => 'role-female',
            'male' => 'role-male',
            'mediator' => 'role-mediator',
            'admin' => 'role-admin'
        ];

        $roleClass = $roleColors[$request->user->role ?? ''] ?? 'role-unknown';
    @endphp

    <div class="deletion-details-grid">
        <div>
            <div class="admin-card">
                <div class="admin-card-head">
                    <div class="admin-section-title" style="margin:0;">
                        <i class="fas fa-info-circle"></i>
                        معلومات الطلب
                    </div>
                </div>

                <div class="admin-card-body">
                    <div class="deletion-status-wrap">
                        @if($request->status == 'pending')
                            <span class="admin-status-badge is-pending">
                                <i class="fas fa-clock"></i>
                                قيد الانتظار
                            </span>
                        @elseif($request->status == 'approved')
                            <span class="admin-status-badge is-approved">
                                <i class="fas fa-check-circle"></i>
                                تمت الموافقة
                            </span>
                        @elseif($request->status == 'rejected')
                            <span class="admin-status-badge is-rejected">
                                <i class="fas fa-times-circle"></i>
                                مرفوض
                            </span>
                        @elseif($request->status == 'cancelled')
                            <span class="admin-status-badge is-neutral">
                                <i class="fas fa-ban"></i>
                                ملغي
                            </span>
                        @endif
                    </div>

                    <table class="deletion-details-table">
                        <tbody>
                            <tr>
                                <th>رقم الطلب</th>
                                <td><strong>#{{ $request->id }}</strong></td>
                            </tr>

                            <tr>
                                <th>المستخدم</th>
                                <td>
                                    <strong>{{ $request->user->name ?? 'غير متوفر' }}</strong><br>
                                    <span class="admin-muted">{{ $request->user->email ?? 'غير متوفر' }}</span><br>
                                    <span class="deletion-role-badge {{ $roleClass }}">
                                        {{ $request->user->role ?? 'غير معروف' }}
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <th>سبب الحذف</th>
                                <td>
                                    <div class="deletion-info-box">
                                        {{ $request->reason ?? 'لم يُذكر' }}
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <th>تاريخ الطلب</th>
                                <td>{{ $request->created_at->format('Y-m-d H:i:s') }}</td>
                            </tr>

                            @if($request->approved_by)
                                <tr>
                                    <th>تمت الموافقة بواسطة</th>
                                    <td>{{ $request->admin->name ?? 'غير معروف' }}</td>
                                </tr>

                                <tr>
                                    <th>تاريخ الموافقة</th>
                                    <td>{{ $request->approved_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            @endif

                            @if($request->admin_notes)
                                <tr>
                                    <th>ملاحظات الإدارة</th>
                                    <td>
                                        <div class="deletion-notes-box">
                                            {{ $request->admin_notes }}
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    @if($request->status == 'pending')
                        <div class="deletion-management-box">
                            <div class="admin-section-title">
                                <i class="fas fa-cogs"></i>
                                إدارة الطلب
                            </div>

                            <form id="approveForm" action="{{ route('admin.deletion.requests.approve', $request->id) }}" method="POST">
                                @csrf
                                <div class="admin-form-row">
                                    <label for="admin_notes" class="admin-label">
                                        <i class="fas fa-edit"></i>
                                        ملاحظات الإدارة (اختياري)
                                    </label>

                                    <textarea
                                        name="admin_notes"
                                        id="admin_notes"
                                        class="admin-input"
                                        rows="3"
                                        placeholder="يمكنك إضافة ملاحظات حول هذا الطلب..."
                                    ></textarea>
                                </div>
                            </form>

                            <form id="rejectForm" action="{{ route('admin.deletion.requests.reject', $request->id) }}" method="POST" style="display: none;">
                                @csrf
                                <textarea name="admin_notes" id="reject_notes"></textarea>
                            </form>

                            <div class="deletion-action-buttons">
                                <button type="button" onclick="submitApprove()" class="admin-btn-primary">
                                    <i class="fas fa-check-circle"></i>
                                    الموافقة على الحذف
                                </button>

                                <button type="button" onclick="submitReject()" class="admin-btn-danger">
                                    <i class="fas fa-times-circle"></i>
                                    رفض الطلب
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <div class="admin-card">
                <div class="admin-card-head">
                    <div class="admin-section-title" style="margin:0;">
                        <i class="fas fa-user-circle"></i>
                        معلومات المستخدم
                    </div>
                </div>

                <div class="admin-card-body">
                    @if($request->user)
                        <div class="deletion-user-summary">
                            <div class="deletion-user-avatar">
                                {{ substr($request->user->name, 0, 1) }}
                            </div>

                            <h3>{{ $request->user->name }}</h3>

                            <p class="admin-muted">
                                <i class="fas fa-envelope"></i>
                                {{ $request->user->email }}
                            </p>

                            <div class="deletion-role-group">
                                <span class="deletion-role-badge {{ $roleClass }}">
                                    {{ $request->user->role }}
                                </span>

                                @if($request->user->is_blocked)
                                    <span class="deletion-role-badge role-female">محظور</span>
                                @endif

                                @if($request->user->deleted_at)
                                    <span class="deletion-role-badge role-unknown">محذوف</span>
                                @endif
                            </div>
                        </div>

                        <div class="deletion-user-info-box">
                            <p>
                                <span>رقم الهاتف:</span>
                                <span>{{ $request->user->phone ?? 'غير متوفر' }}</span>
                            </p>

                            <p>
                                <span>تاريخ التسجيل:</span>
                                <span>{{ $request->user->created_at->format('Y-m-d') }}</span>
                            </p>

                            <p>
                                <span>آخر دخول:</span>
                                <span>
                                    @if($request->user->last_login_at)
                                        {{ $request->user->last_login_at->format('Y-m-d H:i') }}
                                    @else
                                        غير متوفر
                                    @endif
                                </span>
                            </p>
                        </div>
                    @else
                        <div class="deletion-empty-user">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                            <p>معلومات المستخدم غير متوفرة</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.deletion-details-grid{
    display:grid;
    grid-template-columns: 2fr 1fr;
    gap:24px;
}

.deletion-alert{
    display:flex;
    align-items:center;
    gap:10px;
}

.deletion-close-btn{
    margin-right:auto;
    background:transparent;
    border:none;
    color:inherit;
    font-size:1.2rem;
    cursor:pointer;
}

.deletion-status-wrap{
    text-align:center;
    margin-bottom:20px;
}

.admin-status-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    min-width:120px;
    padding:8px 16px;
    border-radius:999px;
    font-size:.92rem;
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

.deletion-details-table{
    width:100%;
    border-collapse:collapse;
}

.deletion-details-table tr{
    border-bottom:1px solid rgba(15,23,42,.08);
}

.deletion-details-table tr:last-child{
    border-bottom:none;
}

.deletion-details-table th{
    width:30%;
    padding:14px 10px 14px 0;
    text-align:right;
    color:var(--admin-muted);
    font-weight:800;
    vertical-align:top;
}

.deletion-details-table td{
    padding:14px 0;
    color:var(--admin-ink);
    font-weight:700;
}

.deletion-info-box{
    background:rgba(255,255,255,.56);
    border:1px solid rgba(15,23,42,.08);
    padding:14px;
    border-radius:12px;
    line-height:1.8;
    color:var(--admin-text);
}

.deletion-notes-box{
    background:rgba(0,195,137,.08);
    border:1px solid rgba(0,195,137,.18);
    padding:14px;
    border-radius:12px;
    line-height:1.8;
    color:var(--admin-text);
}

.deletion-role-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 12px;
    border-radius:999px;
    font-size:.84rem;
    font-weight:900;
    color:#fff;
    margin-top:8px;
}

.role-female{
    background:#ef4444;
}

.role-male{
    background:#3b82f6;
}

.role-mediator{
    background:#22c55e;
}

.role-admin{
    background:#f59e0b;
}

.role-unknown{
    background:#6b7280;
}

.deletion-management-box{
    margin-top:28px;
    padding-top:22px;
    border-top:1px solid rgba(15,23,42,.08);
}

.deletion-action-buttons{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    margin-top:18px;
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

.deletion-user-summary{
    text-align:center;
}

.deletion-user-avatar{
    width:88px;
    height:88px;
    border-radius:50%;
    background:linear-gradient(135deg, var(--brand-green), var(--accent-green));
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2rem;
    font-weight:900;
    margin:0 auto 14px;
    box-shadow:0 14px 30px rgba(47,94,67,.20);
}

.deletion-user-summary h3{
    margin:0 0 8px 0;
    color:var(--admin-ink);
    font-size:1.15rem;
    font-weight:900;
}

.deletion-role-group{
    display:flex;
    gap:8px;
    justify-content:center;
    flex-wrap:wrap;
    margin-top:14px;
}

.deletion-user-info-box{
    background:rgba(255,255,255,.58);
    padding:14px;
    border-radius:14px;
    margin-top:18px;
    border:1px solid rgba(15,23,42,.08);
}

.deletion-user-info-box p{
    margin:10px 0;
    display:flex;
    justify-content:space-between;
    gap:12px;
    color:var(--admin-text);
}

.deletion-user-info-box p span:first-child{
    color:var(--admin-muted);
    font-weight:800;
}

.deletion-empty-user{
    text-align:center;
    padding:30px 0;
    color:#b45309;
}

@media (max-width: 992px){
    .deletion-details-grid{
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px){
    .deletion-action-buttons{
        flex-direction:column;
    }

    .deletion-action-buttons .admin-btn-primary,
    .deletion-action-buttons .admin-btn-danger{
        width:100%;
    }

    .deletion-user-info-box p{
        flex-direction:column;
        align-items:flex-start;
    }
}
</style>

<script>
function submitApprove() {
    if (confirm('هل أنت متأكد من الموافقة على حذف هذا الحساب؟ هذا الإجراء لا يمكن التراجع عنه.')) {
        document.getElementById('approveForm').submit();
    }
}

function submitReject() {
    let notes = document.getElementById('admin_notes').value;
    document.getElementById('reject_notes').value = notes;

    if (confirm('هل أنت متأكد من رفض هذا الطلب؟')) {
        document.getElementById('rejectForm').submit();
    }
}
</script>
@endsection