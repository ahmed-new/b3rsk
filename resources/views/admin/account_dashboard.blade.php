@extends('layouts.admin')

@section('title', 'لوحة تحكم مديرة الحساب')

@section('content')
<style>
    .am-dashboard-page{
        max-width: 1280px;
        margin: 0 auto;
    }

    .am-dashboard-shell{
        position: relative;
        background:
            radial-gradient(circle at top right, rgba(34,197,94,.12), transparent 24%),
            radial-gradient(circle at bottom left, rgba(16,185,129,.10), transparent 22%),
            rgba(255,255,255,.62);
        border: 1px solid rgba(255,255,255,.58);
        border-radius: 28px;
        box-shadow: 0 30px 80px rgba(15,23,42,.12);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        padding: 24px;
        overflow: hidden;
    }

    .am-dashboard-shell::before{
        content:"";
        position:absolute;
        inset:0;
        pointer-events:none;
        background: linear-gradient(135deg, rgba(255,255,255,.18), transparent 38%, transparent 62%, rgba(255,255,255,.10));
    }

    .am-dashboard-header{
        position: relative;
        z-index: 1;
        display:grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(320px, .9fr);
        gap:18px;
        margin-bottom: 22px;
    }

    .am-hero-card,
    .am-quick-panel,
    .am-stat-card,
    .am-section{
        background: rgba(255,255,255,.74);
        border: 1px solid rgba(255,255,255,.55);
        box-shadow: 0 18px 48px rgba(15,23,42,.08);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .am-hero-card{
        border-radius: 26px;
        padding: 22px;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:18px;
        overflow:hidden;
        position:relative;
        min-height: 178px;
    }

    .am-hero-card::after{
        content:"";
        position:absolute;
        left:-40px;
        bottom:-40px;
        width:180px;
        height:180px;
        border-radius:50%;
        background: radial-gradient(circle, rgba(34,197,94,.18), transparent 70%);
        pointer-events:none;
    }

    .am-hero-content{
        position:relative;
        z-index:1;
        display:flex;
        align-items:flex-start;
        gap:16px;
        flex:1;
    }

    .am-hero-icon{
        width:64px;
        height:64px;
        border-radius:20px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        color:#fff;
        font-size:1.55rem;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        box-shadow: 0 18px 40px rgba(47,94,67,.25);
    }

    .am-hero-text{
        flex:1;
    }

    .am-hero-eyebrow{
        display:inline-flex;
        align-items:center;
        gap:8px;
        min-height:34px;
        padding:0 12px;
        border-radius:999px;
        background: rgba(34,197,94,.10);
        border:1px solid rgba(34,197,94,.16);
        color:#166534;
        font-size:.84rem;
        font-weight:900;
        margin-bottom:12px;
    }

    .am-hero-title{
        margin:0;
        color:#0f172a;
        font-size:1.9rem;
        line-height:1.2;
        font-weight:950;
    }

    .am-hero-subtitle{
        margin:10px 0 0;
        color:#64748b;
        font-size:1rem;
        line-height:1.8;
        font-weight:800;
        max-width:720px;
    }

    .am-hero-side{
        position:relative;
        z-index:1;
        min-width: 210px;
        display:flex;
        flex-direction:column;
        gap:10px;
        align-items:flex-end;
    }

    .am-hero-chip{
        display:inline-flex;
        align-items:center;
        gap:8px;
        min-height:40px;
        padding:0 14px;
        border-radius:999px;
        background: rgba(255,255,255,.86);
        border:1px solid rgba(90,147,107,.18);
        color:#14532d;
        font-size:.9rem;
        font-weight:900;
        box-shadow: 0 10px 24px rgba(15,23,42,.05);
        white-space:nowrap;
    }

    .am-quick-panel{
        border-radius: 26px;
        padding: 20px;
        display:flex;
        flex-direction:column;
        justify-content:space-between;
        gap:18px;
    }

    .am-quick-head{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:14px;
    }

    .am-quick-title{
        margin:0 0 6px;
        color:#0f172a;
        font-size:1.06rem;
        font-weight:950;
    }

    .am-quick-note{
        margin:0;
        color:#64748b;
        font-size:.92rem;
        line-height:1.7;
        font-weight:700;
    }

    .am-quick-icon{
        width:48px;
        height:48px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:var(--brand-green);
        background: rgba(34,197,94,.10);
        border:1px solid rgba(34,197,94,.16);
        font-size:1.15rem;
        flex-shrink:0;
    }

    .am-quick-actions{
        display:grid;
        grid-template-columns: 1fr;
        gap:12px;
    }

    .am-btn{
        min-height:50px;
        border-radius:16px;
        padding: 0 18px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        text-decoration:none;
        font-size:.97rem;
        font-weight:900;
        transition: transform .14s ease, box-shadow .14s ease, opacity .14s ease;
    }

    .am-btn:hover{
        transform: translateY(-1px);
    }

    .am-btn-primary{
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green)) !important;
        color:#fff !important;
        box-shadow: 0 18px 34px rgba(47,94,67,.22);
    }

    .am-btn-secondary{
        background: rgba(255,255,255,.88) !important;
        color: var(--brand-green) !important;
        border: 1px solid rgba(90,147,107,.26) !important;
        box-shadow: 0 12px 24px rgba(15,23,42,.05);
    }

    .am-stats-grid{
        position: relative;
        z-index: 1;
        display:grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap:16px;
        margin-bottom: 24px;
    }

    .am-stat-card{
        position:relative;
        overflow:hidden;
        border-radius: 24px;
        padding: 18px;
        min-height: 188px;
        display:flex;
        flex-direction:column;
        justify-content:space-between;
    }

    .am-stat-card::before{
        content:"";
        position:absolute;
        inset:0 auto auto 0;
        width:100%;
        height:4px;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
    }

    .am-stat-card::after{
        content:"";
        position:absolute;
        left:-30px;
        bottom:-30px;
        width:120px;
        height:120px;
        border-radius:50%;
        background: radial-gradient(circle, rgba(34,197,94,.10), transparent 70%);
        pointer-events:none;
    }

    .am-stat-top{
        position:relative;
        z-index:1;
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:12px;
        margin-bottom: 16px;
    }

    .am-stat-badge{
        display:inline-flex;
        align-items:center;
        gap:7px;
        min-height:32px;
        padding:0 10px;
        border-radius:999px;
        background: rgba(34,197,94,.10);
        border:1px solid rgba(34,197,94,.16);
        color:#166534;
        font-size:.8rem;
        font-weight:900;
        white-space:nowrap;
    }

    .am-stat-icon{
        width:54px;
        height:54px;
        border-radius:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        font-size:1.35rem;
        flex-shrink:0;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        box-shadow: 0 16px 32px rgba(47,94,67,.22);
    }

    .am-stat-body{
        position:relative;
        z-index:1;
    }

    .am-stat-number{
        margin:0 0 8px;
        color:#0f172a;
        font-size:2.5rem;
        line-height:1;
        font-weight:950;
        word-break:break-word;
    }

    .am-stat-label{
        margin:0 0 10px;
        color:#334155;
        font-size:1rem;
        line-height:1.6;
        font-weight:900;
    }

    .am-stat-foot{
        color:#64748b;
        font-size:.84rem;
        line-height:1.7;
        font-weight:700;
    }

    .am-content-grid{
        position: relative;
        z-index: 1;
        display:grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr);
        gap:18px;
        align-items:start;
    }

    .am-section{
        border-radius: 24px;
        overflow:hidden;
    }

    .am-section-head{
        padding: 18px 18px 14px;
        border-bottom:1px solid rgba(15,23,42,.07);
        background: linear-gradient(180deg, rgba(90,147,107,.10), rgba(90,147,107,.03));
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
    }

    .am-section-title-wrap{
        display:flex;
        align-items:center;
        gap:10px;
    }

    .am-section-title-wrap i{
        color: var(--brand-green);
        font-size: 1rem;
    }

    .am-section-title{
        margin:0;
        color:#0f172a;
        font-size:1.14rem;
        font-weight:950;
    }

    .am-section-subtitle{
        color:#64748b;
        font-size:.9rem;
        font-weight:700;
    }

    .am-section-body{
        padding:18px;
    }

    .am-insight-grid{
        display:grid;
        grid-template-columns: 1fr;
        gap:14px;
    }

    .am-insight-card{
        background: rgba(255,255,255,.88);
        border:1px solid rgba(15,23,42,.07);
        border-radius:18px;
        padding:16px;
        box-shadow: 0 12px 28px rgba(15,23,42,.05);
    }

    .am-insight-top{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        margin-bottom:12px;
    }

    .am-insight-title{
        margin:0;
        color:#0f172a;
        font-size:.97rem;
        font-weight:900;
    }

    .am-insight-pill{
        display:inline-flex;
        align-items:center;
        gap:6px;
        min-height:30px;
        padding:0 10px;
        border-radius:999px;
        background: rgba(34,197,94,.10);
        color:#166534;
        border:1px solid rgba(34,197,94,.16);
        font-size:.78rem;
        font-weight:900;
        white-space:nowrap;
    }

    .am-insight-value{
        font-size:2rem;
        line-height:1;
        font-weight:950;
        color:#14532d;
        margin:0 0 8px;
    }

    .am-insight-text{
        margin:0;
        color:#64748b;
        font-size:.9rem;
        line-height:1.7;
        font-weight:700;
    }

    .am-match-list{
        display:flex;
        flex-direction:column;
        gap:16px;
    }

    .am-match-card{
        background: rgba(255,255,255,.92);
        border:1px solid rgba(15,23,42,.08);
        border-radius:22px;
        overflow:hidden;
        box-shadow: 0 18px 36px rgba(15,23,42,.06);
    }

    .am-match-head{
        padding: 16px 18px;
        border-bottom:1px solid rgba(15,23,42,.07);
        background: linear-gradient(180deg, rgba(248,250,252,.94), rgba(255,255,255,.98));
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
    }

    .am-match-score{
        display:inline-flex;
        align-items:center;
        gap:8px;
        min-height:40px;
        padding:0 14px;
        border-radius:999px;
        background: rgba(34,197,94,.10);
        border:1px solid rgba(34,197,94,.18);
        color:#166534;
        font-size:.92rem;
        font-weight:950;
        white-space:nowrap;
    }

    .am-match-legend{
        display:flex;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
        color:#475569;
        font-size:.85rem;
        font-weight:800;
    }

    .am-legend-item{
        display:inline-flex;
        align-items:center;
        gap:7px;
    }

    .am-legend-dot{
        width:12px;
        height:12px;
        border-radius:999px;
        display:inline-block;
        flex-shrink:0;
    }

    .am-legend-dot.match{
        background:#dcfce7;
        border:1px solid #86efac;
    }

    .am-legend-dot.unmatch{
        background:#fee2e2;
        border:1px solid #fca5a5;
    }

    .am-match-body{
        padding:18px;
        display:grid;
        gap:16px;
    }

    .am-match-highlight{
        display:grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        gap:14px;
        align-items:center;
        background: linear-gradient(135deg, rgba(34,197,94,.08), rgba(255,255,255,.75));
        border:1px solid rgba(34,197,94,.12);
        border-radius:18px;
        padding:14px;
    }

    .am-person-highlight{
        background: rgba(255,255,255,.92);
        border:1px solid rgba(15,23,42,.08);
        border-radius:16px;
        padding:14px;
    }

    .am-person-role{
        display:inline-flex;
        align-items:center;
        gap:6px;
        min-height:28px;
        padding:0 10px;
        border-radius:999px;
        background: rgba(90,147,107,.10);
        color:#166534;
        font-size:.78rem;
        font-weight:900;
        margin-bottom:10px;
    }

    .am-person-name{
        margin:0 0 8px;
        color:#0f172a;
        font-size:1rem;
        line-height:1.5;
        font-weight:950;
    }

    .am-person-meta{
        color:#64748b;
        font-size:.88rem;
        line-height:1.8;
        font-weight:700;
        word-break:break-word;
    }

    .am-person-meta.is-ltr{
        direction:ltr;
        text-align:left;
    }

    .am-vs-badge{
        width:46px;
        height:46px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        color:#fff;
        font-size:.92rem;
        font-weight:950;
        box-shadow: 0 16px 28px rgba(47,94,67,.18);
    }

    .am-criteria-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:14px;
    }

    .am-criteria-box{
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:18px;
        padding:14px;
    }

    .am-criteria-title{
        margin:0 0 12px;
        font-size:.96rem;
        font-weight:950;
    }

    .am-criteria-title.match{
        color:#166534;
    }

    .am-criteria-title.unmatch{
        color:#b91c1c;
    }

    .am-criterion{
        padding:10px 11px;
        border-radius:13px;
        margin-bottom:8px;
        font-size:.88rem;
        line-height:1.7;
        font-weight:800;
        word-break:break-word;
    }

    .am-criterion:last-child{
        margin-bottom:0;
    }

    .am-criterion.match{
        background:#f0fdf4;
        border:1px solid #bbf7d0;
        color:#166534;
    }

    .am-criterion.unmatch{
        background:#fef2f2;
        border:1px solid #fecaca;
        color:#b91c1c;
    }

    .am-criterion.empty{
        background:#f8fafc;
        border:1px dashed rgba(15,23,42,.14);
        color:#64748b;
    }

    .am-empty-state{
        margin:0;
        text-align:center;
        padding: 34px 18px;
        color:#64748b;
        font-size:1rem;
        line-height:1.8;
        font-weight:800;
        background: rgba(248,250,252,.85);
        border:1px dashed rgba(15,23,42,.14);
        border-radius:18px;
    }

    @media (max-width: 1200px){
        .am-dashboard-header,
        .am-content-grid{
            grid-template-columns: 1fr;
        }

        .am-stats-grid{
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 860px){
        .am-dashboard-shell{
            padding:16px;
            border-radius:22px;
        }

        .am-hero-card{
            flex-direction:column;
            align-items:flex-start;
            min-height:auto;
        }

        .am-hero-side{
            align-items:flex-start;
            width:100%;
            min-width:0;
        }

        .am-stats-grid{
            grid-template-columns: 1fr;
        }

        .am-match-highlight,
        .am-criteria-grid{
            grid-template-columns:1fr;
        }

        .am-vs-badge{
            margin: 0 auto;
        }

        .am-hero-title{
            font-size:1.55rem;
        }
    }

    @media (max-width: 640px){
        .am-hero-content{
            flex-direction:column;
        }

        .am-match-head,
        .am-section-head{
            align-items:flex-start;
        }

        .am-match-score{
            width:100%;
            justify-content:center;
        }

        .am-stat-number{
            font-size:2.15rem;
        }
    }
</style>

<div class="am-dashboard-page">
    <div class="am-dashboard-shell">

        <div class="am-dashboard-header">
            <div class="am-hero-card">
                <div class="am-hero-content">
                    <div class="am-hero-icon">
                        <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                    </div>

                    <div class="am-hero-text">
                        <span class="am-hero-eyebrow">
                            <i class="fa-solid fa-sparkles" aria-hidden="true"></i>
                            لوحة CRM احترافية
                        </span>

                        <h1 class="am-hero-title">لوحة تحكم مديرة الحساب</h1>

                        <p class="am-hero-subtitle">
                            متابعة سريعة لأداء الحساب، عدد المستخدمين، الطلبات، ومتوسط التوافق الحالي مع عرض أفضل التطابقات الفعلية القادمة من النظام.
                        </p>
                    </div>
                </div>

                <div class="am-hero-side">
                    <span class="am-hero-chip">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                        المستخدمون الموكلون: {{ $assignedUsersCount }}
                    </span>

                    <span class="am-hero-chip">
                        <i class="fa-solid fa-heart-circle-check" aria-hidden="true"></i>
                        متوسط التوافق: {{ $averageCompatibility }}%
                    </span>
                </div>
            </div>

            <div class="am-quick-panel">
                <div class="am-quick-head">
                    <div>
                        <h2 class="am-quick-title">اختصارات سريعة</h2>
                        <p class="am-quick-note">
                            وصول سريع لأكثر الصفحات استخدامًا داخل قسم Account Manager.
                        </p>
                    </div>

                    <div class="am-quick-icon">
                        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="am-quick-actions">
                    <a href="{{ route('admin.account.users') }}" class="am-btn am-btn-primary">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                        <span>عرض المستخدمين</span>
                    </a>

                    <a href="{{ route('admin.account.supervised.users') }}" class="am-btn am-btn-secondary">
                        <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                        <span>المستخدمون تحت إشرافك</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="am-stats-grid" dir="rtl">
            <article class="am-stat-card" title="عدد المستخدمين الموكلين">
                <div class="am-stat-top">
                    <span class="am-stat-badge">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        نطاق المتابعة
                    </span>

                    <div class="am-stat-icon">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="am-stat-body">
                    <p class="am-stat-number">{{ $assignedUsersCount }}</p>
                    <p class="am-stat-label">عدد المستخدمين الموكلين</p>
                    <div class="am-stat-foot">إجمالي المستخدمين المرتبطين بك داخل النظام حاليًا.</div>
                </div>
            </article>

            <article class="am-stat-card" title="عدد المستخدمين تحت الإشراف">
                <div class="am-stat-top">
                    <span class="am-stat-badge">
                        <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                        متابعة مباشرة
                    </span>

                    <div class="am-stat-icon">
                        <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="am-stat-body">
                    <p class="am-stat-number">{{ $supervisedUsersCount }}</p>
                    <p class="am-stat-label">عدد المستخدمين تحت الإشراف</p>
                    <div class="am-stat-foot">المستخدمون الذين تتم متابعتهم بشكل مباشر في المرحلة الحالية.</div>
                </div>
            </article>

            <article class="am-stat-card" title="عدد الطلبات">
                <div class="am-stat-top">
                    <span class="am-stat-badge">
                        <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
                        نشاط النظام
                    </span>

                    <div class="am-stat-icon">
                        <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="am-stat-body">
                    <p class="am-stat-number">{{ $requestsCount }}</p>
                    <p class="am-stat-label">عدد الطلبات</p>
                    <div class="am-stat-foot">إجمالي الطلبات المرتبطة بسياق العمل الحالي داخل القسم.</div>
                </div>
            </article>

            <article class="am-stat-card" title="متوسط نسبة التوافق">
                <div class="am-stat-top">
                    <span class="am-stat-badge">
                        <i class="fa-solid fa-chart-pie" aria-hidden="true"></i>
                        جودة التطابق
                    </span>

                    <div class="am-stat-icon">
                        <i class="fa-solid fa-percent" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="am-stat-body">
                    <p class="am-stat-number">{{ $averageCompatibility }}%</p>
                    <p class="am-stat-label">متوسط نسبة التوافق</p>
                    <div class="am-stat-foot">متوسط تقريبي مبني على أفضل النتائج المتاحة حاليًا.</div>
                </div>
            </article>
        </div>

        <div class="am-content-grid">
            <section class="am-section">
                <div class="am-section-head">
                    <div class="am-section-title-wrap">
                        <i class="fa-solid fa-people-arrows" aria-hidden="true"></i>
                        <h2 class="am-section-title">أفضل 10 تطابقات بين الرجال والنساء</h2>
                    </div>

                    <div class="am-section-subtitle">
                        عرض حيّ مبني على البيانات الفعلية القادمة من الكنترولر
                    </div>
                </div>

                <div class="am-section-body">
                    <div class="am-match-list">
                        @forelse($topCompatiblePairs as $pair)
                            @php
                                $man   = $pair['man'];
                                $woman = $pair['woman'];
                            @endphp

                            <article class="am-match-card">
                                <div class="am-match-head">
                                    <div class="am-match-score">
                                        <i class="fa-solid fa-percent" aria-hidden="true"></i>
                                        <span>{{ $pair['score'] }}% نسبة التوافق</span>
                                    </div>

                                    <div class="am-match-legend">
                                        <span class="am-legend-item">
                                            <span class="am-legend-dot match"></span>
                                            <span>مطابق</span>
                                        </span>

                                        <span class="am-legend-item">
                                            <span class="am-legend-dot unmatch"></span>
                                            <span>غير مطابق</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="am-match-body">
                                    <div class="am-match-highlight">
                                        <div class="am-person-highlight">
                                            <span class="am-person-role">
                                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                                بيانات المرأة
                                            </span>

                                            <h3 class="am-person-name">
                                                {{ $woman->profile->full_name ?? $woman->name }}
                                            </h3>

                                            <div class="am-person-meta">
                                                {{ $woman->phone ?? 'غير محدد' }}
                                            </div>

                                            <div class="am-person-meta is-ltr">
                                                {{ $woman->email ?? 'غير محدد' }}
                                            </div>
                                        </div>

                                        <div class="am-vs-badge">VS</div>

                                        <div class="am-person-highlight">
                                            <span class="am-person-role">
                                                <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                                                بيانات الرجل
                                            </span>

                                            <h3 class="am-person-name">
                                                {{ $man->profile->full_name ?? $man->name }}
                                            </h3>

                                            <div class="am-person-meta">
                                                {{ $man->phone ?? 'غير محدد' }}
                                            </div>

                                            <div class="am-person-meta is-ltr">
                                                {{ $man->email ?? 'غير محدد' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="am-criteria-grid">
                                        <div class="am-criteria-box">
                                            <h4 class="am-criteria-title match">ما تم التوافق عليه</h4>

                                            @forelse($pair['matched'] as $row)
                                                <div class="am-criterion match">
                                                    {{ $row }}
                                                </div>
                                            @empty
                                                <div class="am-criterion empty">
                                                    لا يوجد عناصر متطابقة.
                                                </div>
                                            @endforelse
                                        </div>

                                        <div class="am-criteria-box">
                                            <h4 class="am-criteria-title unmatch">ما لم يتم التوافق عليه</h4>

                                            @forelse($pair['unmatched'] as $row)
                                                <div class="am-criterion unmatch">
                                                    {{ $row }}
                                                </div>
                                            @empty
                                                <div class="am-criterion empty">
                                                    لا يوجد عناصر غير متطابقة.
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="am-empty-state">
                                لا يوجد تطابقات كافية حالياً لعرض أفضل 10.
                            </p>
                        @endforelse
                    </div>
                </div>
            </section>

            <aside class="am-section">
                <div class="am-section-head">
                    <div class="am-section-title-wrap">
                        <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
                        <h2 class="am-section-title">ملخص سريع</h2>
                    </div>

                    <div class="am-section-subtitle">مؤشرات تنفيذية مختصرة</div>
                </div>

                <div class="am-section-body">
                    <div class="am-insight-grid">
                        <div class="am-insight-card">
                            <div class="am-insight-top">
                                <h3 class="am-insight-title">إجمالي قاعدة المتابعة</h3>
                                <span class="am-insight-pill">
                                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                                    مباشر
                                </span>
                            </div>

                            <div class="am-insight-value">{{ $assignedUsersCount }}</div>
                            <p class="am-insight-text">
                                عدد المستخدمين المرتبطين بك كمديرة حساب داخل النظام.
                            </p>
                        </div>

                        <div class="am-insight-card">
                            <div class="am-insight-top">
                                <h3 class="am-insight-title">حالة الإشراف</h3>
                                <span class="am-insight-pill">
                                    <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                                    إشراف
                                </span>
                            </div>

                            <div class="am-insight-value">{{ $supervisedUsersCount }}</div>
                            <p class="am-insight-text">
                                هذا الرقم يعبّر عن المستخدمين تحت المتابعة الفعلية الآن.
                            </p>
                        </div>

                        <div class="am-insight-card">
                            <div class="am-insight-top">
                                <h3 class="am-insight-title">متوسط التوافق</h3>
                                <span class="am-insight-pill">
                                    <i class="fa-solid fa-heart-circle-check" aria-hidden="true"></i>
                                    جودة
                                </span>
                            </div>

                            <div class="am-insight-value">{{ $averageCompatibility }}%</div>
                            <p class="am-insight-text">
                                كلما ارتفع المتوسط دلّ ذلك على جودة أفضل في فرص المطابقة الحالية.
                            </p>
                        </div>

                        <div class="am-insight-card">
                            <div class="am-insight-top">
                                <h3 class="am-insight-title">الطلبات الحالية</h3>
                                <span class="am-insight-pill">
                                    <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                                    نشاط
                                </span>
                            </div>

                            <div class="am-insight-value">{{ $requestsCount }}</div>
                            <p class="am-insight-text">
                                ملخص سريع لحجم الطلبات المرتبط بالقسم بدون تغيير أي منطق داخلي.
                            </p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

    </div>
</div>
@endsection