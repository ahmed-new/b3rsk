@extends('layouts.admin')

@section('title', 'إدارة الوسطاء')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
.mediators-section {
    max-width: 960px;
    margin: 40px auto 50px auto;
    background: #232c3b;
    padding: 35px 30px 30px 30px;
    border-radius: 16px;
    box-shadow: 0 8px 30px #1b203d8c;
    color: #d1dcffcc;
    overflow-x: auto;
}
.mediators-section h1 {
    font-weight: 900;
    font-size: 1.7rem;
    margin-bottom: 32px;
    color: #eafbdf;
    letter-spacing: 0.03em;
}
.mediators-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
}
.mediators-table thead tr th {
    background-color: #3182ce;
    color: white;
    padding: 12px 15px;
    font-weight: 700;
    font-size: 1.04rem;
    text-align: center;
    border-radius: 13px;
}
.mediators-table tbody tr {
    background-color: #1c243f;
    box-shadow: 0 3px 22px rgba(12, 25, 48, 0.43);
    border-radius: 14px;
    color: #c9d9ffcc;
}
.mediators-table tbody tr:hover {
    background-color: #2c459c;
    color: #eaf5ff;
}
.mediators-table tbody tr td {
    padding: 14px 17px;
    font-weight: 600;
    vertical-align: middle;
    text-align: center;
}
.mediators-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.mediators-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.btn-primary {
    background-color: #3182ce;
    color: white;
    padding: 9px 26px;
    border-radius: 9px;
    font-weight: 700;
    font-size: 1.04rem;
    cursor: pointer;
    border: none;
    transition: background-color 0.21s ease;
    text-decoration: none;
}
.btn-primary:hover {
    background-color: #1d4e90;
}
@media(max-width: 768px) {
    .mediators-section {
        margin: 30px 14px;
        padding: 22px 16px;
    }
    .mediators-table thead tr th,
    .mediators-table tbody tr td {
        padding: 10px 8px;
        font-size: 0.89rem;
    }
    .btn-primary {
        padding: 7px 18px;
        font-size: 0.97rem;
    }
}
</style>

<div class="mediators-section">
    <h1>قائمة الوسطاء</h1>
    <table class="mediators-table" aria-label="List of mediators">
        <thead>
            <tr>
                <th>اسم الوسيط</th>
                <th>رقم الجوال</th>
                <th>البريد</th>
                <th>عدد النساء تحت إشرافه</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mediators as $mediator)
            <tr>
                <td>{{ $mediator->name }}</td>
                <td>{{ $mediator->phone }}</td>
                <td>{{ $mediator->email }}</td>
                <td>{{ $mediator->supervised_women_count ?? 0 }}</td>
                <td>
                    <a href="{{ route('admin.mediators.show', $mediator->id) }}" class="btn-primary" aria-label="عرض تفاصيل الوسيط">
                        عرض
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 20px; text-align: center; color: #889ccf;">
                    لا يوجد وسطاء مضافين
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px; text-align: center;">
        {{ $mediators->links() }}
    </div>
</div>
@endsection
