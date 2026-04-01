@extends('layouts.admin')

@section('title', 'التقارير الكاملة')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
.reports-page{
    max-width: 1180px;
    margin: 26px auto;
    padding: 0 20px;
}

.reports-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.reports-card{
    background: linear-gradient(180deg, rgba(255,255,255,.97), rgba(248,250,252,.93));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 24px;
    padding: 28px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
}

.reports-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 26px;
}

.reports-title-wrap{
    min-width: 0;
}

.reports-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 2rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.02em;
}

.reports-title i{
    width: 46px;
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.15);
}

.reports-subtitle{
    margin: 8px 0 0;
    color: #64748b;
    font-size: .97rem;
    font-weight: 600;
    line-height: 1.8;
}

.reports-grid{
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 18px;
}

.report-link-card{
    position: relative;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px;
    box-shadow: 0 12px 26px rgba(15,23,42,.05);
    transition: all .22s ease;
    display: block;
}

.report-link-card::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 4px;
    background: linear-gradient(135deg, #16a34a, #4ade80);
    opacity: .95;
}

.report-link-card:hover{
    transform: translateY(-3px);
    border-color: rgba(34,197,94,.18);
    box-shadow: 0 18px 36px rgba(15,23,42,.09);
}

.report-icon{
    width: 54px;
    height: 54px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    margin-bottom: 16px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.98), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.14);
    font-size: 1.2rem;
}

.report-card-title{
    margin: 0 0 8px;
    color: #0f172a;
    font-size: 1.2rem;
    font-weight: 900;
}

.report-card-desc{
    margin: 0 0 18px;
    color: #64748b;
    font-size: .93rem;
    line-height: 1.8;
    font-weight: 600;
}

.report-card-footer{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #15803d;
    font-size: .92rem;
    font-weight: 800;
}

.reports-mini-stats{
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 14px;
    margin-top: 22px;
}

.mini-stat{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 18px;
    padding: 16px 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.mini-stat-label{
    margin: 0 0 10px;
    color: #64748b;
    font-size: .88rem;
    font-weight: 700;
}

.mini-stat-value{
    color: #0f172a;
    font-size: 1.55rem;
    font-weight: 900;
    line-height: 1;
}

@media (max-width: 900px){
    .reports-grid,
    .reports-mini-stats{
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px){
    .reports-page{
        padding: 0 14px;
        margin: 18px auto;
    }

    .reports-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .reports-card{
        padding: 20px 16px;
        border-radius: 20px;
    }

    .reports-header{
        flex-direction: column;
        align-items: stretch;
    }

    .reports-title{
        font-size: 1.55rem;
    }
}
</style>

<div class="reports-page">
    <div class="reports-shell">
        <div class="reports-card">
            <div class="reports-header">
                <div class="reports-title-wrap">
                    <h1 class="reports-title">
                        <i class="fas fa-chart-line"></i>
                        {{ __('التقارير الكاملة') }}
                    </h1>
                    <p class="reports-subtitle">
                        استعرض تقارير النمو والأداء.
                    </p>
                </div>
            </div>

            <div class="reports-grid">
                <a href="{{ route('admin.reports.userGrowth') }}" class="report-link-card">
                    <div class="report-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h2 class="report-card-title">{{ __('تقرير نمو المستخدمين') }}</h2>
                    <p class="report-card-desc">
                        متابعة تطور أعداد المستخدمين بمرور الوقت، مع توزيع الرجال والنساء والوسطاء والنساء تحت إشراف وسيط.
                    </p>
                    <div class="report-card-footer">
                        <span>{{ __('فتح التقرير') }}</span>
                        <i class="fas fa-arrow-left"></i>
                    </div>
                </a>

                <a href="{{ route('admin.reports.mediatorGrowth') }}" class="report-link-card">
                    <div class="report-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h2 class="report-card-title">{{ __('تقرير نمو الوسطاء') }}</h2>
                    <p class="report-card-desc">
                        عرض عدد الوسطاء الجدد حسب التاريخ، مع إمكانية التصفية بالفترة الزمنية وتصدير النتائج إلى إكسيل.
                    </p>
                    <div class="report-card-footer">
                        <span>{{ __('فتح التقرير') }}</span>
                        <i class="fas fa-arrow-left"></i>
                    </div>
                </a>
            </div>

            <div class="reports-mini-stats">
                <div class="mini-stat">
                    <p class="mini-stat-label">التقارير المتاحة</p>
                    <div class="mini-stat-value">2</div>
                </div>

                <div class="mini-stat">
                    <p class="mini-stat-label">تقارير النمو</p>
                    <div class="mini-stat-value">2</div>
                </div>

                <div class="mini-stat">
                    <p class="mini-stat-label">التصدير إلى إكسيل</p>
                    <div class="mini-stat-value">نعم</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection