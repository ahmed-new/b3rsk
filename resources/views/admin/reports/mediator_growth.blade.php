@extends('layouts.admin')

@section('title', 'تقرير نمو الوسطاء')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

@php
    $rows = collect($data);
    $latestMediatorGrowth = optional($rows->last())->total_mediators ?? 0;
    $totalRows = $rows->count();
    $maxMediatorGrowth = max(1, $rows->max('total_mediators') ?? 1);
    $peakMediatorRow = $rows->sortByDesc('total_mediators')->first();
    $peakMediatorDate = $peakMediatorRow->date ?? null;
    $peakMediatorValue = $peakMediatorRow->total_mediators ?? 0;
    $latestMediatorPercent = round(($latestMediatorGrowth / $maxMediatorGrowth) * 100);
@endphp

<style>
.report-page{
    max-width: 1240px;
    margin: 26px auto;
    padding: 0 20px;
}

.report-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.report-card{
    background: linear-gradient(180deg, rgba(255,255,255,.97), rgba(248,250,252,.93));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 24px;
    padding: 28px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
}

.report-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 22px;
}

.report-title-wrap{
    min-width: 0;
}

.report-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #0f172a;
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: -.02em;
}

.report-title i{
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

.report-subtitle{
    margin: 8px 0 0;
    color: #64748b;
    font-size: .96rem;
    font-weight: 600;
    line-height: 1.8;
}

.report-actions{
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.report-btn,
.report-filter button,
.export-form button{
    min-height: 48px;
    border: none;
    border-radius: 16px;
    padding: 12px 20px;
    font-size: .95rem;
    font-weight: 900;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all .22s ease;
    text-decoration: none;
}

.report-btn,
.report-filter button{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    box-shadow: 0 14px 28px rgba(34,197,94,.22);
}

.export-form button{
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    color: #fff;
    box-shadow: 0 14px 28px rgba(20,184,166,.18);
}

.report-btn:hover,
.report-filter button:hover,
.export-form button:hover{
    transform: translateY(-2px);
}

.report-filter-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 20px;
    padding: 18px;
    margin-bottom: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.report-filter{
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr)) auto;
    gap: 14px;
    align-items: end;
}

.filter-field{
    display: grid;
    gap: 8px;
}

.filter-field label{
    color: #0f172a;
    font-size: .92rem;
    font-weight: 800;
}

.filter-field input[type=date]{
    width: 100%;
    height: 50px;
    border-radius: 14px;
    border: 1px solid rgba(203,213,225,.92);
    background: rgba(255,255,255,.98);
    padding: 0 14px;
    font-size: .95rem;
    color: #0f172a;
    transition: all .2s ease;
}

.filter-field input[type=date]:focus{
    outline: none;
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    background: #fff;
}

.kpi-grid{
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.kpi-card{
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 20px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.kpi-card::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 4px;
    background: linear-gradient(135deg, #16a34a, #4ade80);
}

.kpi-label{
    margin: 0 0 10px;
    color: #64748b;
    font-size: .88rem;
    font-weight: 800;
}

.kpi-value{
    color: #0f172a;
    font-size: 2rem;
    line-height: 1;
    font-weight: 900;
    letter-spacing: -.03em;
}

.kpi-note{
    margin-top: 8px;
    color: #64748b;
    font-size: .8rem;
    font-weight: 700;
}

.insights-grid{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 18px;
}

.insight-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.insight-title{
    margin: 0 0 14px;
    color: #0f172a;
    font-size: 1.02rem;
    font-weight: 900;
}

.progress-track{
    width: 100%;
    height: 14px;
    background: rgba(226,232,240,.9);
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 10px;
}

.progress-bar{
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(135deg, #16a34a, #4ade80);
}

.progress-meta{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: #0f172a;
    font-size: .9rem;
    font-weight: 800;
}

.note-box{
    background: rgba(240,253,244,.72);
    border: 1px solid rgba(34,197,94,.12);
    border-radius: 16px;
    padding: 14px 16px;
    margin-bottom: 10px;
}

.note-box:last-child{
    margin-bottom: 0;
}

.note-label{
    margin: 0 0 6px;
    color: #166534;
    font-size: .84rem;
    font-weight: 900;
}

.note-value{
    margin: 0;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 800;
    line-height: 1.6;
}

.report-table-card{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.table-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 14px;
}

.table-title{
    margin: 0;
    color: #0f172a;
    font-size: 1.15rem;
    font-weight: 900;
}

.table-subtitle{
    margin: 6px 0 0;
    color: #64748b;
    font-size: .9rem;
    font-weight: 600;
}

.report-table-container{
    overflow-x: auto;
}

.report-table{
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 560px;
}

.report-table thead th{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    padding: 15px 14px;
    text-align: center;
    font-size: .93rem;
    font-weight: 900;
}

.report-table thead th:first-child{
    border-top-right-radius: 16px;
}

.report-table thead th:last-child{
    border-top-left-radius: 16px;
}

.report-table tbody td{
    padding: 14px 12px;
    text-align: center;
    color: #0f172a;
    font-weight: 700;
    border-bottom: 1px solid rgba(226,232,240,.8);
    background: rgba(255,255,255,.88);
}

.report-table tbody tr:nth-child(even) td{
    background: rgba(248,250,252,.94);
}

.report-table tbody tr:hover td{
    background: rgba(240,253,244,.9);
}

.report-footer{
    display: flex;
    justify-content: flex-start;
    margin-top: 16px;
}

.empty-state{
    text-align: center;
    padding: 30px 16px;
    color: #64748b;
    font-weight: 700;
}

@media (max-width: 1100px){
    .report-filter{
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .kpi-grid,
    .insights-grid{
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px){
    .report-page{
        padding: 0 14px;
        margin: 18px auto;
    }

    .report-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .report-card{
        padding: 20px 16px;
        border-radius: 20px;
    }

    .report-header,
    .table-head{
        flex-direction: column;
        align-items: stretch;
    }

    .report-title{
        font-size: 1.55rem;
    }

    .report-filter{
        grid-template-columns: 1fr;
    }

    .report-actions,
    .report-footer{
        flex-direction: column;
    }

    .report-btn,
    .export-form button,
    .report-filter button{
        width: 100%;
    }
}
</style>

<div class="report-page">
    <div class="report-shell">
        <div class="report-card">
            <div class="report-header">
                <div class="report-title-wrap">
                    <h1 class="report-title">
                        <i class="fa fa-project-diagram"></i>
                        {{ __('تقرير نمو الوسطاء') }}
                    </h1>
                    <p class="report-subtitle">
                        متابعة أعداد الوسطاء الجدد حسب التاريخ، مع إبراز بصري سريع لأعلى قيمة وآخر قيمة داخل نفس الفترة.
                    </p>
                </div>

                <div class="report-actions">
                    <a href="{{ route('admin.reports.index') }}" class="report-btn">
                        <i class="fas fa-arrow-right"></i>
                        الرجوع للتقارير
                    </a>
                </div>
            </div>

            <div class="report-filter-card">
                <form method="GET" action="{{ route('admin.reports.mediatorGrowth') }}" class="report-filter">
                    <div class="filter-field">
                        <label for="start_date">{{ __('من تاريخ') }}</label>
                        <input type="date" id="start_date" name="start_date" value="{{ $startDate->toDateString() }}" required />
                    </div>

                    <div class="filter-field">
                        <label for="end_date">{{ __('إلى تاريخ') }}</label>
                        <input type="date" id="end_date" name="end_date" value="{{ $endDate->toDateString() }}" required />
                    </div>

                    <div class="filter-field">
                        <label>عدد الصفوف</label>
                        <input type="date" value="{{ $totalRows ? $endDate->toDateString() : $startDate->toDateString() }}" disabled />
                    </div>

                    <div class="filter-field">
                        <label>آخر تاريخ داخل الفترة</label>
                        <input type="date" value="{{ $endDate->toDateString() }}" disabled />
                    </div>

                    <button type="submit">
                        <i class="fas fa-filter"></i>
                        {{ __('عرض') }}
                    </button>
                </form>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <p class="kpi-label">أحدث عدد وسطاء جدد</p>
                    <div class="kpi-value">{{ $latestMediatorGrowth }}</div>
                    <div class="kpi-note">حسب آخر يوم متاح في الفترة</div>
                </div>

                <div class="kpi-card">
                    <p class="kpi-label">عدد السجلات داخل التقرير</p>
                    <div class="kpi-value">{{ $totalRows }}</div>
                    <div class="kpi-note">إجمالي الأيام أو الصفوف المعروضة</div>
                </div>

                <div class="kpi-card">
                    <p class="kpi-label">التصدير</p>
                    <div class="kpi-value">Excel</div>
                    <div class="kpi-note">متاح لنفس الفترة المحددة</div>
                </div>
            </div>

            <div class="insights-grid">
                <div class="insight-card">
                    <h2 class="insight-title">مؤشر آخر قيمة مقارنة بأعلى قيمة</h2>

                    <div class="progress-track">
                        <div class="progress-bar" style="width: {{ $latestMediatorPercent }}%;"></div>
                    </div>

                    <div class="progress-meta">
                        <span>آخر قيمة داخل الفترة</span>
                        <span>{{ $latestMediatorPercent }}%</span>
                    </div>
                </div>

                <div class="insight-card">
                    <h2 class="insight-title">ملاحظات سريعة</h2>

                    <div class="note-box">
                        <p class="note-label">اليوم الأعلى داخل الفترة</p>
                        <p class="note-value">{{ $peakMediatorDate ?: '—' }}</p>
                    </div>

                    <div class="note-box">
                        <p class="note-label">أعلى عدد وسطاء جدد</p>
                        <p class="note-value">{{ $peakMediatorValue }}</p>
                    </div>

                    <div class="note-box">
                        <p class="note-label">آخر عدد وسطاء جدد</p>
                        <p class="note-value">{{ $latestMediatorGrowth }}</p>
                    </div>
                </div>
            </div>

            <div class="report-table-card">
                <div class="table-head">
                    <div>
                        <h2 class="table-title">{{ __('تفاصيل نمو الوسطاء') }}</h2>
                        <p class="table-subtitle">عرض يومي مبسط لعدد الوسطاء الجدد داخل الفترة المحددة</p>
                    </div>
                </div>

                <div class="report-table-container">
                    @if($rows->count())
                        <table class="report-table" aria-label="Mediator Growth Report">
                            <thead>
                                <tr>
                                    <th>{{ __('التاريخ') }}</th>
                                    <th>{{ __('عدد الوسطاء الجدد') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $row)
                                <tr>
                                    <td>{{ $row->date }}</td>
                                    <td>{{ $row->total_mediators }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">لا توجد بيانات متاحة داخل الفترة المحددة.</div>
                    @endif
                </div>

                <div class="report-footer">
                    <form method="GET" action="{{ route('admin.reports.exportMediatorGrowth') }}" class="export-form">
                        <input type="hidden" name="start_date" value="{{ $startDate }}" />
                        <input type="hidden" name="end_date" value="{{ $endDate }}" />
                        <button type="submit">
                            <i class="fas fa-file-excel"></i>
                            {{ __('تصدير إلى اكسيل') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection