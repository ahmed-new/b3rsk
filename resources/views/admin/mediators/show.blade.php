@extends('layouts.admin')

@section('title', $mediator->name)

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-user-tie"></i>
            {{ $mediator->name }}
        </h1>

        <a href="{{ route('admin.mediators.index') }}" class="admin-btn-secondary">
            <i class="fas fa-arrow-right"></i>
            رجوع للقائمة
        </a>
    </div>

    <div class="mediator-details-grid">
        <div class="admin-card">
            <div class="admin-card-head">
                <div class="admin-section-title" style="margin: 0;">
                    <i class="fas fa-id-card"></i>
                    بيانات الوسيط
                </div>
            </div>

            <div class="admin-card-body">
                <div class="mediator-summary">
                    <div class="mediator-avatar">
                        {{ mb_substr($mediator->name, 0, 1) }}
                    </div>

                    <h2>{{ $mediator->name }}</h2>

                    <div class="mediator-meta">
                        <div class="mediator-meta-item">
                            <span>الجوال</span>
                            <strong>{{ $mediator->phone }}</strong>
                        </div>

                        <div class="mediator-meta-item">
                            <span>عدد الملفات</span>
                            <strong>{{ $mediator->femaleProfiles->count() }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-head">
                <div class="admin-section-title" style="margin: 0;">
                    <i class="fas fa-chart-pie"></i>
                    ملخص سريع
                </div>
            </div>

            <div class="admin-card-body">
                @php
                    $profilesCount = $mediator->femaleProfiles->count();
                    $avgCompletion = round($mediator->average_completion ?? 0, 1);
                @endphp

                <div class="admin-stats mediator-stats">
                    <div class="admin-stat">
                        <h3>عدد الملفات</h3>
                        <div class="stat-number">{{ $profilesCount }}</div>
                    </div>

                    <div class="admin-stat">
                        <h3>متوسط الاكتمال</h3>
                        <div class="stat-number">{{ $avgCompletion }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card" style="margin-top: 20px;">
        <div class="admin-card-head">
            <div class="admin-section-title" style="margin: 0;">
                <i class="fas fa-female"></i>
                ملفات النساء
            </div>
        </div>

        <div class="admin-card-body">
            <div class="admin-table-wrap">
                <table class="admin-table" aria-label="Female profiles table">
                    <thead>
                        <tr>
                            <th>اسم الأنثى</th>
                            <th>نسبة اكتمال الملف</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mediator->femaleProfiles as $profile)
                            <tr>
                                <td>{{ $profile->profile_name }}</td>
                                <td>
                                    <span class="admin-status-badge {{ ($profile->completion ?? 0) >= 80 ? 'is-good' : 'is-neutral' }}">
                                        {{ $profile->completion }}%
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.females.show', $profile->profile->id) }}" class="admin-btn-secondary admin-btn-sm">
                                        <i class="fas fa-eye"></i>
                                        عرض الملف
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center; padding:28px;">
                                    <div class="admin-muted">
                                        <i class="fas fa-inbox"></i>
                                        لا توجد ملفات مرتبطة بهذا الوسيط.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.mediator-details-grid{
    display:grid;
    grid-template-columns: 1.2fr .8fr;
    gap:20px;
}

.mediator-summary{
    text-align:center;
}

.mediator-avatar{
    width:88px;
    height:88px;
    border-radius:50%;
    background:linear-gradient(135deg, var(--brand-green), var(--accent-green));
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2rem;
    font-weight:900;
    margin:0 auto 14px;
    box-shadow:0 14px 30px rgba(47,94,67,.20);
}

.mediator-summary h2{
    margin:0 0 18px 0;
    color:var(--admin-ink);
    font-size:1.2rem;
    font-weight:900;
}

.mediator-meta{
    display:grid;
    gap:12px;
}

.mediator-meta-item{
    background:rgba(255,255,255,.60);
    border:1px solid rgba(15,23,42,.08);
    border-radius:14px;
    padding:14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    color:var(--admin-text);
}

.mediator-meta-item span{
    color:var(--admin-muted);
    font-weight:800;
}

.mediator-meta-item strong{
    color:var(--admin-ink);
    font-weight:900;
}

.mediator-stats{
    grid-template-columns: 1fr;
}

.admin-status-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:88px;
    padding:6px 12px;
    border-radius:999px;
    font-size:.85rem;
    font-weight:900;
    border:1px solid transparent;
    white-space:nowrap;
}

.admin-status-badge.is-neutral{
    background:rgba(100,116,139,.12);
    color:#475569;
    border-color:rgba(100,116,139,.18);
}

.admin-status-badge.is-good{
    background:rgba(0,195,137,.12);
    color:#166534;
    border-color:rgba(0,195,137,.22);
}

.admin-btn-sm{
    padding:.52rem .95rem !important;
    font-size:.84rem !important;
    border-radius:12px !important;
    min-width:auto !important;
    box-shadow:none !important;
}

@media (max-width: 900px){
    .mediator-details-grid{
        grid-template-columns: 1fr;
    }
}
</style>

@endsection