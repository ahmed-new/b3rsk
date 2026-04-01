@extends('layouts.admin')

@section('title', 'لوحة تحكم المدير المالي')

@section('content')
<style>
.finance-dashboard {
    max-width: 980px;
    margin: 48px auto 60px auto;
    background: #232c3b;
    padding: 38px 32px 38px 32px;
    border-radius: 18px;
    box-shadow: 0 12px 38px #15263fbb;
    color: #c8dbffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.finance-dashboard h1 {
    font-weight: 900;
    font-size: 1.9rem;
    text-align: center;
    margin-bottom: 42px;
    color: #e3eefeeb;
    user-select: none;
}
.stats-overview {
    display: flex;
    justify-content: center;
    gap: 32px;
    margin-bottom: 44px;
    flex-wrap: wrap;
}
.stat-card {
    background-color: #1c2d5a;
    border-radius: 18px;
    width: 220px;
    padding: 24px 22px;
    box-shadow: 0 10px 30px #1f2d65bb;
    text-align: center;
    color: #a9c2ffdd;
    user-select: none;
    cursor: default;
    transition: background-color 0.25s ease;
}
.stat-card:hover {
    background-color: #2f4caa;
    color: #e9f2ff;
}
.stat-number {
    font-size: 2.85rem;
    font-weight: 900;
    margin-bottom: 8px;
}
.stat-label {
    font-size: 1.14rem;
    font-weight: 700;
}
.requests-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
}
.requests-table thead tr th {
    background-color: #3864d3;
    color: white;
    font-weight: 700;
    font-size: 1.05rem;
    padding: 16px 22px;
    border-radius: 14px;
    text-align: center;
    user-select: none;
}
.requests-table tbody tr {
    background-color: #1e3263;
    box-shadow: 0 8px 25px rgba(15, 21, 53, 0.5);
    border-radius: 14px;
    color: #bed0ffbb;
}
.requests-table tbody tr:hover {
    background-color: #2d419a;
    color: #e8f2ff;
}
.requests-table tbody tr td {
    padding: 16px 20px;
    font-weight: 600;
    text-align: center;
}
.requests-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.requests-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.btn {
    background-color: #4793ff;
    color: white;
    padding: 8px 30px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    text-decoration: none;
    user-select: none;
    transition: background-color 0.2s ease;
}
.btn:hover {
    background-color: #2a69d1;
}
@media (max-width: 820px) {
    .stats-overview {
        justify-content: center;
        gap: 20px;
    }
    .stat-card {
        width: 100%;
        max-width: 300px;
        padding: 22px 18px;
    }
    .requests-table thead tr th,
    .requests-table tbody tr td {
        padding: 12px 14px;
        font-size: 0.9rem;
    }
    .btn {
        width: 100%;
        font-size: 0.95rem;
        padding: 9px 0;
    }
}
</style>

<div class="finance-dashboard">
    <h1>لوحة تحكم المدير المالي</h1>

    <div class="stats-overview" role="region" aria-label="نظرة عامة على إحصائيات الطلبات">
        <div class="stat-card">
            <div class="stat-number">{{ $total }}</div>
            <div class="stat-label">إجمالي الطلبات</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $accepted }}</div>
            <div class="stat-label">الطلبات المقبولة</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $rejected }}</div>
            <div class="stat-label">الطلبات المرفوضة</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $pending }}</div>
            <div class="stat-label">الطلبات المعلقة</div>
        </div>
    </div>

    <table class="requests-table" aria-label="جدول طلبات الدفع">
        <thead>
            <tr>
                <th>الراسل</th>
                <th>الإيميل</th>
                <th>التاريخ</th>
                <th>الحالة</th>
                <th>عرض التفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paymentRequests as $req)
                <tr>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ $req->user->email }}</td>
                    <td>{{ $req->requested_at }}</td>
                    @php
                        $statusTranslations = [
                            'pending' => 'معلق',
                            'accepted' => 'مقبول',
                            'rejected' => 'مرفوض',
                        ];
                    @endphp
                    <td>{{ $statusTranslations[$req->status] ?? $req->status }}</td>
                    <td>
                        <a href="{{ route('admin.finance.show', $req->id) }}" class="btn" aria-label="عرض طلب الدفع">عرض الطلب</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
