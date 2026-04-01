@extends('layouts.admin')

@section('title', 'إدارة طلبات التواصل')

@section('content')
<style>
.managing-requests {
    max-width: 960px;
    margin: 48px auto 60px auto;
    background: #232c3b;
    padding: 38px 32px 38px 32px;
    border-radius: 20px;
    box-shadow: 0 10px 38px #172947b3;
    color: #cad4ffcc;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.managing-requests h1{
    font-weight: 900;
    font-size: 1.72rem;
    color: #eafbdf;
    margin-bottom: 34px;
    text-align: center;
    letter-spacing: 0.03em;
    user-select: none;
}
.alert-success {
    background-color: #213623;
    color: #9ad076;
    padding: 18px 20px;
    border-radius: 12px;
    border: 2px solid #8ec35f;
    margin-bottom: 32px;
    font-weight: 700;
}
.empty-message {
    font-size: 1.1rem;
    font-weight: 700;
    color: #91a8d8;
    text-align: center;
    margin-top: 40px;
}
.requests-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
    overflow-x: auto;
}
.requests-table thead tr th {
    background-color: #3182ce;
    color: white;
    padding: 16px 20px;
    font-weight: 700;
    font-size: 1.04rem;
    border-radius: 13px;
    text-align: center;
    user-select: none;
}
.requests-table tbody tr {
    background-color: #1f315f;
    box-shadow: 0 4px 23px rgba(15, 27, 50, 0.41);
    border-radius: 14px;
    color: #bacdffc8;
}
.requests-table tbody tr:hover {
    background-color: #318ee0a8;
    color: #f0f8ff;
    transition: background-color 0.25s ease;
}
.requests-table tbody tr td {
    padding: 16px 18px;
    font-weight: 600;
    vertical-align: middle;
    text-align: center;
    user-select: text;
}
.requests-table tbody tr td:first-child {
    border-radius: 14px 0 0 14px;
}
.requests-table tbody tr td:last-child {
    border-radius: 0 14px 14px 0;
}
.btn-info {
    background-color: #45a5ff;
    color: white;
    padding: 8px 33px;
    border-radius: 11px;
    font-weight: 700;
    font-size: 1rem;
    border: none;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s ease;
}
.btn-info:hover {
    background-color: #226bbf;
}
@media (max-width:780px) {
    .managing-requests {
        margin: 30px 12px;
        padding: 28px 22px;
    }
    .managing-requests h1 {
        font-size: 1.46rem;
        margin-bottom: 28px;
    }
    .requests-table thead tr th, .requests-table tbody tr td {
        padding: 12px 11px;
        font-size: 0.92rem;
    }
    .btn-info {
        padding: 6px 22px;
        font-size: 0.9rem;
    }
}
</style>

<div class="managing-requests">

    <h1>إدارة طلبات التواصل</h1>

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($sentRequests->isEmpty())
    <p class="empty-message">لا توجد طلبات تواصل.</p>
    @else
    <table class="requests-table" aria-label="Contact Requests List">
        <thead>
            <tr>
                <th>المرسل</th>
                <th>المستقبل</th>
                <th>حالة الطلب</th>
                <th>التاريخ</th>
                <th>تفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sentRequests as $request)
            <tr>
                <td>{{ $request->maleUser->name ?? 'غير معروف' }}</td>
                <td>{{ $request->female->name ?? 'غير معروف' }}</td>
                <td>{{ ucfirst($request->status) }}</td>
                <td>{{ $request->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('admin.account.requests.show', $request->id) }}" class="btn-info" aria-label="رؤية تفاصيل الطلب">رؤية التفاصيل</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
