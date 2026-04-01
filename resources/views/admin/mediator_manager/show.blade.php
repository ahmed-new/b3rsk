@extends('layouts.admin')

@section('title', 'تفاصيل الوسيط')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
.mediator-details {
    max-width: 800px;
    margin: 45px auto 50px auto;
    background: #232c3b;
    padding: 30px 32px 30px 32px;
    border-radius: 15px;
    box-shadow: 0 8px 28px #1a203d80;
    color: #d8e3fecc;
}
.mediator-details h2 {
    font-weight: 900;
    font-size: 1.9rem;
    color: #eafbdf;
    margin-bottom: 22px;
    letter-spacing: .03em;
}
.mediator-info p {
    font-size: 1rem;
    margin: 8px 0;
    color: #acc9f9;
}
.supervised-women-section h3 {
    font-weight: 800;
    color: #aad1ff;
    margin-top: 36px;
    margin-bottom: 18px;
    font-size: 1.3rem;
}
.supervised-women-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 14px;
}
.supervised-women-table thead tr th {
    background-color: #3182ce;
    color: white;
    padding: 14px 18px;
    text-align: center;
    font-weight: 700;
    font-size: 1.04rem;
    border-radius: 12px;
}
.supervised-women-table tbody tr {
    background-color: #1a2347;
    box-shadow: 0 3px 19px rgba(14, 20, 47, 0.44);
    border-radius: 13px;
    color: #bccdfcbe;
}
.supervised-women-table tbody tr:hover {
    background-color: #2767b4;
    color: #eff3ff;
}
.supervised-women-table tbody tr td {
    padding: 14px 18px;
    font-weight: 600;
    vertical-align: middle;
    text-align: center;
}
.supervised-women-table tbody tr td:first-child {
    border-radius: 13px 0 0 13px;
}
.supervised-women-table tbody tr td:last-child {
    border-radius: 0 13px 13px 0;
}
.no-women-msg {
    padding: 24px 0;
    text-align: center;
    color: #8a9ccf;
    font-size: 1.05rem;
    font-weight: 600;
}
@media(max-width: 768px) {
    .mediator-details {
        margin: 30px 12px;
        padding: 22px 16px;
    }
    .mediator-details h2 {
        font-size: 1.52rem;
        margin-bottom: 18px;
    }
    .supervised-women-section h3 {
        font-size: 1.15rem;
        margin-bottom: 14px;
    }
    .supervised-women-table thead tr th,
    .supervised-women-table tbody tr td {
        padding: 10px 8px;
        font-size: 0.9rem;
    }
}
</style>

<div class="mediator-details">
    <h2>أسم الوسيط: {{ $mediator->name }}</h2>
    <div class="mediator-info">
        <p>الجوال: {{ $mediator->phone }}</p>
        <p>تاريخ التسجيل: {{ $mediator->created_at->format('Y-m-d') }}</p>
    </div>

    <div class="supervised-women-section">
        <h3>النساء تحت إشرافه:</h3>
        @if($mediator->supervisedWomen->isEmpty())
            <div class="no-women-msg">لا يوجد نساء</div>
        @else
            <table class="supervised-women-table" aria-label="Supervised women list">
                <thead>
                    <tr>
                        <th>اسم المرأة</th>
                        <th>بيانات إضافية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mediator->supervisedWomen as $woman)
                    <tr>
                        <td>{{ $woman->name }}</td>
                        <td>{{ $woman->details }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
