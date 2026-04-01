@extends('layouts.admin')

@section('title', 'قائمة الوسطاء')

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-user-tie"></i>
            قائمة الوسطاء
        </h1>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="admin-table-wrap">
                <table class="admin-table" aria-label="Mediators list table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الجوال</th>
                            <th>نسبة اكتمال الملفات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mediators as $mediator)
                            <tr>
                                <td>{{ $mediator->name }}</td>
                                <td>{{ $mediator->phone }}</td>
                                <td>
                                    <span class="admin-status-badge is-neutral">
                                        {{ round((float) ($mediator->average_completion ?? 0), 2) }}%
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="{{ route('admin.mediators.show', $mediator->id) }}"
                                        class="admin-btn-secondary admin-btn-sm"
                                        aria-label="Show mediator details"
                                    >
                                        <i class="fas fa-eye"></i>
                                        عرض
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 28px;">
                                    <div class="admin-muted">
                                        <i class="fas fa-inbox"></i>
                                        لا يوجد وسطاء حالياً.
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

.admin-btn-sm{
    padding:.52rem .95rem !important;
    font-size:.84rem !important;
    border-radius:12px !important;
    min-width:auto !important;
    box-shadow:none !important;
}
</style>

@endsection