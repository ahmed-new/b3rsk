@extends('layouts.admin')

@section('title', 'تقارير المالية والمدفوعات')

@section('content')
<style>
.reports-container {
    max-width: 1020px;
    margin: 48px auto 60px auto;
    background: #232c3b;
    border-radius: 18px;
    padding: 38px 32px 40px 32px;
    box-shadow: 0 12px 40px #1a2a56cc;
    color: #c4d4ffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.reports-container h1 {
    font-weight: 900;
    font-size: 1.95rem;
    margin-bottom: 42px;
    text-align: center;
    color: #d6e1ffcc;
    user-select: none;
}
.filter-form {
    text-align: center;
    margin-bottom: 42px;
    gap: 16px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}
.filter-form label {
    color: #aac4ff;
    font-weight: 700;
    font-size: 1.05rem;
    user-select: none;
    display: flex;
    flex-direction: column;
    min-width: 160px;
}
.filter-form input[type="date"],
.filter-form input[type="text"],
.filter-form select {
    margin-top: 6px;
    padding: 8px 14px;
    border-radius: 12px;
    border: 1.5px solid #5274cc;
    background: #1a2e67;
    color: #c4d7ff;
    font-weight: 600;
    font-size: 1rem;
    min-width: 100%;
    box-sizing: border-box;
}
.filter-form input[type="date"]:focus,
.filter-form input[type="text"]:focus,
.filter-form select:focus {
    outline: none;
    border-color: #7ea4ff;
    background-color: #2353a5;
}
.filter-form button {
    background-color: #3b63ce;
    color: white;
    border: none;
    border-radius: 14px;
    padding: 12px 38px;
    font-weight: 800;
    font-size: 1.1rem;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.25s ease;
    min-width: 120px;
    align-self: flex-end;
}
.filter-form button:hover {
    background-color: #1f49a6;
}
.report-section {
    margin-bottom: 44px;
}
.report-section h2 {
    color: #aec3ffcc;
    font-weight: 700;
    font-size: 1.66rem;
    margin-bottom: 28px;
    user-select: none;
}
.report-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 16px;
    margin-bottom: 20px;
}
.report-table thead tr th {
    background-color: #4467dc;
    color: white;
    padding: 16px 22px;
    font-weight: 700;
    font-size: 1.08rem;
    border-radius: 14px;
    text-align: center;
    user-select: none;
}
.report-table tbody tr {
    background-color: #1f325f;
    box-shadow: 0 10px 34px rgba(14, 33, 67, 0.7);
    border-radius: 14px;
    color: #bed0ffcc;
    transition: background-color 0.28s ease;
}
.report-table tbody tr:hover {
    background-color: #2f48adcc;
    color: #e8f3ffcc;
}
.report-table tbody tr td {
    padding: 16px 20px;
    font-weight: 600;
    text-align: center;
    user-select: text;
}
.report-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.report-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.export-button {
    background-color: #3ca7ff;
    color: white;
    font-size: 1.12rem;
    padding: 12px 38px;
    border-radius: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.25s ease;
    text-decoration: none;
    user-select: none;
}
.export-button:hover {
    background-color: #2369bc;
}
@media (max-width: 860px) {
    .filter-form {
        flex-direction: column;
        gap: 24px;
    }
    .filter-form label {
        min-width: 100%;
    }
    .filter-form button {
        min-width: 100%;
        font-size: 1rem;
    }
    .report-table thead tr th,
    .report-table tbody tr td {
        font-size: 0.9rem;
        padding: 12px 14px;
    }
    .export-button {
        width: 100%;
        padding: 14px 0;
        font-size: 1rem;
    }
}
</style>

<div class="reports-container">
    <h1>تقارير المالية والمدفوعات</h1>

    <form method="GET" action="{{ route('admin.finance.reports') }}" class="filter-form" novalidate>
        <label>
            من:
            <input type="date" name="start_date" value="{{ request('start_date', now()->startOfMonth()->toDateString()) }}">
        </label>
        <label>
            إلى:
            <input type="date" name="end_date" value="{{ request('end_date', now()->endOfMonth()->toDateString()) }}">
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
            <input type="text" name="mobile" value="{{ request('mobile') }}">
        </label>
        <button type="submit">بحث</button>
    </form>

    <div class="report-section">
        <h2>تقرير 1: جميع الطلبات خلال الشهر</h2>
        <table class="report-table" aria-label="تقرير جميع الطلبات">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الإيميل</th>
                    <th>تاريخ الطلب</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allRequests as $req)
                <tr>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ $req->user->email }}</td>
                    <td>{{ $req->requested_at }}</td>
                    <td>{{ $req->status ?? 'غير محدد' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <form method="GET" action="{{ route('admin.finance.export') }}">
            <input type="hidden" name="type" value="allRequests" />
            <input type="hidden" name="start_date" value="{{ request('start_date', now()->startOfMonth()->toDateString()) }}" />
            <input type="hidden" name="end_date" value="{{ request('end_date', now()->endOfMonth()->toDateString()) }}" />
            <input type="hidden" name="status" value="{{ request('status') }}" />
            <input type="hidden" name="mobile" value="{{ request('mobile') }}" />
            <button type="submit" class="export-button">تصدير إكسيل</button>
        </form>
    </div>

    <div class="report-section">
        <h2>تقرير 2: الطلبات بحالة معينة خلال الشهر</h2>
        <table class="report-table" aria-label="تقرير الطلبات بحالة معينة">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الإيميل</th>
                    <th>تاريخ الطلب</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requestsWithStatus as $req)
                <tr>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ $req->user->email }}</td>
                    <td>{{ $req->requested_at }}</td>
                    <td>{{ $req->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <form method="GET" action="{{ route('admin.finance.export') }}">
            <input type="hidden" name="type" value="requestsWithStatus" />
            <input type="hidden" name="start_date" value="{{ request('start_date', now()->startOfMonth()->toDateString()) }}" />
            <input type="hidden" name="end_date" value="{{ request('end_date', now()->endOfMonth()->toDateString()) }}" />
            <input type="hidden" name="status" value="{{ request('status') }}" />
            <input type="hidden" name="mobile" value="{{ request('mobile') }}" />
            <button type="submit" class="export-button">تصدير إكسيل</button>
        </form>
    </div>

    <div class="report-section">
        <h2>تقرير 3: الطلبات المقبولة أو المرفوضة خلال الشهر</h2>
        <table class="report-table" aria-label="تقرير الطلبات المقبولة أو المرفوضة">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الإيميل</th>
                    <th>تاريخ الطلب</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($acceptedRejected as $req)
                <tr>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ $req->user->email }}</td>
                    <td>{{ $req->requested_at }}</td>
                    <td>{{ $req->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <form method="GET" action="{{ route('admin.finance.export') }}">
            <input type="hidden" name="type" value="acceptedRejected" />
            <input type="hidden" name="start_date" value="{{ request('start_date', now()->startOfMonth()->toDateString()) }}" />
            <input type="hidden" name="end_date" value="{{ request('end_date', now()->endOfMonth()->toDateString()) }}" />
            <input type="hidden" name="status" value="{{ request('status') }}" />
            <input type="hidden" name="mobile" value="{{ request('mobile') }}" />
            <button type="submit" class="export-button">تصدير إكسيل</button>
        </form>
    </div>
</div>
@endsection
