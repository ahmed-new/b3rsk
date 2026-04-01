@extends('layouts.admin')

@section('title', 'لوحة تحكم مدير الوسطاء')

@section('content')
<style>
.dashboard-stats {
    max-width: 720px;
    margin: 48px auto 60px auto;
    background-color: #232c3b;
    padding: 36px 30px 38px 30px;
    border-radius: 18px;
    box-shadow: 0 10px 36px #172943a3;
    color: #cad5ffcc;
    display: flex;
    gap: 36px;
    justify-content: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
}
.stat-card {
    background-color: #1a2a5a;
    flex: 1 1 45%;
    border-radius: 14px;
    padding: 28px 25px;
    box-shadow: 0 5px 22px #1943a9b0;
    text-align: center;
    user-select: none;
    transition: background-color 0.28s ease;
}
.stat-card:hover {
    background-color: #2b4fa3;
}
.stat-title {
    font-size: 1.5rem;
    font-weight: 900;
    margin-bottom: 14px;
    color: #a1baff;
}
.stat-number {
    font-size: 3.4rem;
    font-weight: 900;
    color: #d8e3ff;
}
@media(max-width: 640px) {
    .dashboard-stats {
        flex-direction: column;
        margin: 30px 12px 50px 12px;
        gap: 28px;
    }
    .stat-card {
        flex-basis: 100%;
        padding: 22px 20px;
    }
    .stat-title {
        font-size: 1.28rem;
    }
    .stat-number {
        font-size: 2.6rem;
    }
}
</style>

<div class="dashboard-stats">
    <div class="stat-card" role="region" aria-label="عدد الوسطاء">
        <h2 class="stat-title">عدد الوسطاء</h2>
        <p class="stat-number">{{ $mediatorsCount }}</p>
    </div>
    <div class="stat-card" role="region" aria-label="عدد النساء تحت إشراف الوسطاء">
        <h2 class="stat-title">عدد النساء تحت إشراف الوسطاء</h2>
        <p class="stat-number">{{ $womenCount }}</p>
    </div>
</div>
@endsection
