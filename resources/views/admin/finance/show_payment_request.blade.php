@extends('layouts.admin')

@section('title', 'تفاصيل طلب الدفع')

@section('content')
<style>
.request-details {
    max-width: 600px;
    margin: 48px auto 60px auto;
    padding: 28px 30px 32px 30px;
    background: #232c3b;
    border-radius: 18px;
    box-shadow: 0 10px 38px #172944ae;
    color: #c9d6ffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.request-details h2 {
    font-weight: 900;
    font-size: 1.8rem;
    margin-bottom: 36px;
    color: #e0ebffdd;
    user-select: none;
    text-align: center;
}
.request-details ul {
    list-style: none;
    padding-right: 0;
    margin-bottom: 36px;
    color: #b9ceffbb;
    font-size: 1.03rem;
    font-weight: 600;
}
.request-details ul li {
    margin-bottom: 15px;
}
.request-details strong {
    color: #abc3ff;
}
.status-span {
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 12px;
    user-select: none;
}
.status-pending {
    background-color: #e3b463;
    color: #533a00;
}
.status-accepted {
    background-color: #4caf50;
    color: #d3fde0;
}
.status-rejected {
    background-color: #e75555;
    color: #fce5e5;
}
.actions {
    display: flex;
    justify-content: center;
    gap: 20px;
}
.actions a {
    padding: 12px 36px;
    border-radius: 14px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.28s ease;
    user-select: none;
}
.actions a.accept {
    background-color: #4caf50;
    color: white;
}
.actions a.accept:hover {
    background-color: #3c8c3a;
}
.actions a.reject {
    background-color: #e75555;
    color: white;
}
.actions a.reject:hover {
    background-color: #b73c3c;
}
.back-link {
    display: block;
    margin-top: 36px;
    text-align: center;
    color: #7eaaff;
    font-weight: 700;
    cursor: pointer;
    user-select: none;
    text-decoration: underline;
    transition: color 0.21s ease;
}
.back-link:hover {
    color:#4f6dbb;
}
@media(max-width: 660px) {
    .request-details {
        margin: 30px 12px;
        padding: 22px 18px 24px 18px;
    }
    .request-details h2 {
        font-size: 1.45rem;
        margin-bottom: 28px;
    }
    .request-details ul li {
        font-size: 1rem;
        margin-bottom: 12px;
    }
    .actions a {
        padding: 10px 24px;
        font-size: 1rem;
    }
}
</style>

<div class="request-details">
    <h2>تفاصيل طلب الدفع</h2>
    <ul>
        <li><strong>اسم الذكر:</strong> {{ $request->user->name }}</li>
        <li><strong>البريد الإلكتروني:</strong> {{ $request->user->email }}</li>
        <li><strong>تاريخ الطلب:</strong> {{ $request->requested_at->format('Y-m-d H:i') }}</li>
        <li><strong>الحالة :</strong> 
            @if($request->status == 'pending')
                <span class="status-span status-pending">معلق</span>
            @elseif($request->status == 'accepted')
                <span class="status-span status-accepted">مقبول</span>
            @elseif($request->status == 'rejected')
                <span class="status-span status-rejected">مرفوض</span>
            @endif
        </li>
    </ul>

    @if($request->status == 'pending')
    <div class="actions">
        <a href="{{ route('admin.finance.accept', $request->id) }}" class="accept"
           onclick="return confirm('هل أنت متأكد من قبول الطلب؟ هذا الإجراء لا يمكن التراجع عنه.')">
           قبول الطلب
        </a>
        <a href="{{ route('admin.finance.reject', $request->id) }}" class="reject"
           onclick="return confirm('هل تريد فعلاً رفض هذا الطلب؟')">
           رفض الطلب
        </a>
    </div>
    @else
    <p style="text-align:center; margin-top: 24px; color: #839ed9cc;">لا يمكن تعديل هذه الحالة الآن.</p>
    @endif

    <a href="{{ route('admin.finance.dashboard') }}" class="back-link">العودة لصفحة اللوحة المالية</a>
</div>
@endsection
