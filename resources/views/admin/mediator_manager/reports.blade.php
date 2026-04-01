@extends('layouts.admin')

@section('title', 'تقارير مدير الوسطاء')

@section('content')
<style>
.reports-container {
    max-width: 1024px;
    margin: 48px auto 60px auto;
    padding: 36px 32px 38px 32px;
    background: #232c3b;
    border-radius: 18px;
    box-shadow: 0 12px 38px #1a2a54bb;
    color: #c9d5ffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.reports-container h1 {
    font-weight: 900;
    font-size: 1.82rem;
    color: #e1ecff;
    margin-bottom: 38px;
    user-select: none;
    text-align: center;
}
.filter-form {
    text-align: center;
    margin-bottom: 38px;
}
.filter-form input[type="date"] {
    padding: 8px 13px;
    border-radius: 8px;
    border: 1.4px solid #4968bb;
    background-color: #1a2d65;
    color: #c9d7ff;
    font-size: 1rem;
    font-weight: 600;
    margin: 0 8px;
}
.filter-form button {
    padding: 10px 26px;
    background-color: #3b63cf;
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: 700;
    font-size: 1.05rem;
    cursor: pointer;
    transition: background-color 0.25s ease;
    user-select: none;
}
.filter-form button:hover {
    background-color: #214395;
}
.stats-card {
    max-width: 320px;
    margin: 0 auto 36px auto;
    background-color: #1b2a54;
    border-radius: 18px;
    padding: 26px 22px;
    box-shadow: 0 9px 33px #21396d99;
    text-align: center;
    user-select: none;
}
.stats-card h2 {
    font-weight: 900;
    font-size: 2.8rem;
    color: #acc7ff;
    margin-bottom: 6px;
}
.stats-card p {
    font-size: 1.25rem;
    font-weight: 700;
}
.table-section h2 {
    font-weight: 700;
    font-size: 1.6rem;
    color: #aac7ffcc;
    margin-bottom: 22px;
    user-select: none;
}
.reports-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 16px;
    margin-bottom: 30px;
}
.reports-table thead tr th {
    background-color: #3b61be;
    color: #fff;
    font-weight: 700;
    font-size: 1.04rem;
    padding: 16px 22px;
    text-align: center;
    border-radius: 14px;
}
.reports-table tbody tr {
    background-color: #1e2a58;
    box-shadow: 0 10px 32px rgba(26,38,61,0.56);
    border-radius: 14px;
    color: #becfffcc;
}
.reports-table tbody tr:hover {
    background-color: #2b4494;
    color: #eaf2ff;
}
.reports-table tbody tr td {
    padding: 16px 22px;
    text-align: center;
    font-weight: 600;
    user-select: text;
}
.reports-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.reports-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.export-btn {
    display: inline-block;
    background-color: #3c7aff;
    color: white;
    padding: 12px 36px;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1.1rem;
    margin-top: 16px;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.22s;
    user-select: none;
}
.export-btn:hover {
    background-color: #264db1;
}
.export-warning-btn {
    background-color: #f4a921;
    margin-left: 14px;
}
.export-warning-btn:hover {
    background-color: #c68213;
}
@media (max-width: 820px) {
    .stats-card {
        max-width: 100%;
        margin-bottom: 28px;
    }
    .reports-container {
        margin: 30px 14px;
        padding: 28px 22px;
    }
    .reports-table thead tr th,
    .reports-table tbody tr td {
        padding: 12px 14px;
        font-size: 0.95rem;
    }
    .filter-form input[type="date"] {
        margin: 10px 6px;
        width: 140px;
    }
    .filter-form button {
        padding: 10px 22px;
        font-size: 1rem;
    }
    .export-btn {
        font-size: 1rem;
        width: 100%;
        margin-top: 18px;
    }
}
</style>

<div class="reports-container">
    <h1>تقارير مدير الوسطاء</h1>

    <form method="GET" action="{{ route('admin.mediators.reports') }}" class="filter-form" novalidate>
        <label>
            من:
            <input type="date" name="start_date" value="{{ $startDate }}">
        </label>
        <label>
            إلى:
            <input type="date" name="end_date" value="{{ $endDate }}">
        </label>
        <button type="submit">تصفية</button>
    </form>

    <div class="stats-card" aria-label="عدد الوسطاء المسجلين">
        <h2>{{ $mediatorsCount }}</h2>
        <p>عدد الوسطاء المسجلين خلال الفترة</p>
        <form method="GET" action="{{ route('admin.mediators.export') }}">
            <input type="hidden" name="type" value="mediatorsCount" />
            <input type="hidden" name="start_date" value="{{ $startDate }}" />
            <input type="hidden" name="end_date" value="{{ $endDate }}" />
            <button type="submit" class="export-btn">تصدير إكسيل</button>
        </form>
    </div>

    <div class="table-section">
        <h2>تفاصيل الوسطاء المسجلين</h2>
        <table class="reports-table" aria-label="تفاصيل الوسطاء المسجلين">
            <thead>
                <tr>
                    <th>اسم الوسيط</th>
                    <th>تاريخ التسجيل</th>
                    <th>عدد النساء تحت إشرافه</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mediatorsDetails as $mediator)
                <tr>
                    <td>{{ $mediator->name }}</td>
                    <td>{{ $mediator->created_at->format('Y-m-d') }}</td>
                    <td>{{ $mediator->supervised_women_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <form method="GET" action="{{ route('admin.mediators.export') }}">
            <input type="hidden" name="type" value="mediatorsDetails" />
            <input type="hidden" name="start_date" value="{{ $startDate }}" />
            <input type="hidden" name="end_date" value="{{ $endDate }}" />
            <button type="submit" class="export-btn export-warning-btn">تصدير إكسيل</button>
        </form>
    </div>
</div>
@endsection
