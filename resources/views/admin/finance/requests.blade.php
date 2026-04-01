@extends('layouts.admin')

@section('title', 'الطلبات المالية')

@section('content')
<style>
.finance-requests-container {
    max-width: 1024px;
    margin: 48px auto 60px auto;
    background: #232c3b;
    padding: 36px 32px 38px 32px;
    border-radius: 20px;
    box-shadow: 0 12px 38px #1d2b56bb;
    color: #c8d5ffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.finance-requests-container h1 {
    font-weight: 900;
    font-size: 1.9rem;
    margin-bottom: 42px;
    color: #e3eefeeb;
    text-align: center;
    user-select: none;
}
.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    justify-content: center;
    margin-bottom: 38px;
}
.filter-form label {
    font-weight: 700;
    color: #a8baffcc;
    font-size: 1rem;
    display: flex;
    flex-direction: column;
    user-select: none;
}
.filter-form input[type="date"],
.filter-form select,
.filter-form input[type="text"] {
    padding: 10px 14px;
    border-radius: 12px;
    border: 1.4px solid #4a66bc;
    background-color: #1a2d63;
    color: #c9dbff;
    min-width: 140px;
    font-weight: 600;
    font-size: 0.96rem;
    margin-top: 6px;
    transition: border-color 0.22s ease;
}
.filter-form input[type="date"]:focus,
.filter-form select:focus,
.filter-form input[type="text"]:focus {
    outline: none;
    border-color: #6e92ff;
    background-color: #224d9b;
}
.filter-form button {
    padding: 12px 34px;
    border-radius: 14px;
    background-color: #3b62cd;
    color: white;
    border: none;
    font-weight: 700;
    font-size: 1.02rem;
    cursor: pointer;
    align-self: flex-end;
    transition: background-color 0.25s ease;
    user-select: none;
}
.filter-form button:hover {
    background-color: #2250a0;
}
.requests-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
}
.requests-table thead tr th {
    background-color: #3866d6;
    color: white;
    padding: 16px 24px;
    font-weight: 700;
    font-size: 1.05rem;
    border-radius: 14px;
    text-align: center;
    user-select: none;
}
.requests-table tbody tr {
    background-color: #1f315f;
    box-shadow: 0 7px 26px rgba(18, 30, 58, 0.58);
    border-radius: 14px;
    color: #bfceffcc;
}
.requests-table tbody tr:hover {
    background-color: #2c4acc;
    color: #ebf2ff;
}
.requests-table tbody tr td {
    padding: 16px 22px;
    text-align: center;
    font-weight: 600;
    user-select: text;
}
.requests-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.requests-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.btn-info {
    background-color: #4693ff;
    color: white;
    padding: 9px 30px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1rem;
    border: none;
    text-decoration: none;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.22s ease;
}
.btn-info:hover {
    background-color: #2273d2;
}
.pagination-wrapper {
    margin-top: 36px;
    display: flex;
    justify-content: center;
}
@media (max-width: 860px) {
    .filter-form {
        gap: 12px;
        flex-direction: column;
        align-items: center;
    }
    .filter-form label {
        min-width: 200px;
    }
    .requests-table thead tr th,
    .requests-table tbody tr td {
        font-size: 0.9rem;
        padding: 12px 14px;
    }
    .btn-info {
        padding: 8px 22px;
        font-size: 0.92rem;
    }
}
</style>

<div class="finance-requests-container">
    <h1>الطلبات المالية</h1>

    <form method="GET" action="{{ route('admin.finance.requests') }}" class="filter-form" novalidate>
        <label>
            من:
            <input type="date" name="start_date" value="{{ request('start_date') }}">
        </label>
        <label>
            إلى:
            <input type="date" name="end_date" value="{{ request('end_date') }}">
        </label>
        <label>
            الحالة:
            <select name="status">
                <option value="" {{ request('status') == '' ? 'selected' : '' }}>الكل</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلقة</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>مقبولة</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوضة</option>
            </select>
        </label>
        <label>
            رقم الجوال:
            <input type="text" name="mobile" placeholder="رقم جوال" value="{{ request('mobile') }}">
        </label>
        <button type="submit" class="btn">بحث</button>
    </form>

    <table class="requests-table" aria-label="جدول الطلبات المالية">
        <thead>
            <tr>
                <th>اسم الراسل</th>
                <th>الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>تاريخ الطلب</th>
                <th>الحالة</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paymentRequests as $req)
            <tr>
                <td>{{ $req->user->name }}</td>
                <td>{{ $req->user->phone }}</td>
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
                    <a href="{{ route('admin.finance.show', $req->id) }}" class="btn-info" aria-label="عرض الطلب">عرض</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $paymentRequests->links() }}
    </div>
</div>
@endsection
