@extends('layouts.admin')

@section('title', 'لوحة تحكم السوبر أدمن')

@section('content')
<style>
    .admin-dashboard-wrap{ padding: 0 2vw 2vw; }
    .admin-dashboard-cards{
        display:flex; flex-wrap:wrap;
        gap: 20px 14px;
        margin-bottom: 28px;
    }
    .admin-stat-card{
        min-width:200px; max-width:360px;
        background:#fff;
        border-radius:16px;
        box-shadow:0 10px 28px rgba(15,23,42,0.10);
        border:1px solid rgba(90,147,107,0.18);
        display:flex; flex-direction:column;
        align-items:center; justify-content:center;
        padding:26px 16px 18px;
        color:#0f172a;
    }
    .admin-stat-card .ico{
        width:52px;height:52px;border-radius:14px;
        display:flex;align-items:center;justify-content:center;
        font-size:1.6rem;margin-bottom:14px;
        background:var(--brand-green);
        color:#fff;
    }
    .admin-stat-card .num{
        font-size:2.4rem;font-weight:900;
        letter-spacing:1px;color:#0b1220;
        margin-bottom:6px;
    }
    .admin-stat-card .label{
        font-size:1.05rem;font-weight:900;
        color:#0f172a;margin-bottom:10px;
    }
    .admin-stat-card .footer{
        margin-top:6px;
        display:flex;flex-wrap:wrap;
        justify-content:center;align-items:center;
        gap:6px;
        font-size:.95rem;
        color:#334155;
        opacity:.92;
    }
    .admin-stat-card .footer b{font-weight:900;color:#0f172a;}
    @media(max-width:900px){ .admin-dashboard-cards{flex-direction:column;gap:14px;} }
    @media(max-width:700px){ .admin-stat-card{padding:16px 12px;} .admin-stat-card .num{font-size:1.6rem;} }
</style>

<div class="admin-dashboard-wrap">
    <div class="admin-dashboard-cards">
        <div class="admin-stat-card">
            <div class="ico"><i class="fa fa-user"></i></div>
            <div class="num">{{ $totalMalesToday + $totalFemalesToday + $totalMediatorsToday }}</div>
            <div class="label">إجمالي المسجلين اليوم</div>
            <div class="footer">
                <span>رجال:</span> <b>{{ $totalMalesToday }}</b>
                <span>نساء:</span> <b>{{ $totalFemalesToday }}</b>
                <span>وسطاء:</span> <b>{{ $totalMediatorsToday }}</b>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="ico"><i class="fa fa-users"></i></div>
            <div class="num">{{ $totalMalesWeek + $totalFemalesWeek + $totalMediatorsWeek }}</div>
            <div class="label">المسجلون هذا الأسبوع</div>
            <div class="footer">
                <span>رجال:</span> <b>{{ $totalMalesWeek }}</b>
                <span>نساء:</span> <b>{{ $totalFemalesWeek }}</b>
                <span>وسطاء:</span> <b>{{ $totalMediatorsWeek }}</b>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="ico"><i class="fa fa-user-plus"></i></div>
            <div class="num">{{ $totalMalesMonth + $totalFemalesMonth + $totalMediatorsMonth }}</div>
            <div class="label">المسجلون هذا الشهر</div>
            <div class="footer">
                <span>رجال:</span> <b>{{ $totalMalesMonth }}</b>
                <span>نساء:</span> <b>{{ $totalFemalesMonth }}</b>
                <span>وسطاء:</span> <b>{{ $totalMediatorsMonth }}</b>
            </div>
        </div>
    </div>
</div>
@endsection