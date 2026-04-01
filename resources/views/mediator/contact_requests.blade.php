@extends('layouts.user')
@section('title', 'طلبات التواصل')
@section('content')

<style>
.profile-wrapper {
    background: #f9fafb;
    min-height: 100vh;
    padding: 32px 0 0 0;
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.profile-sidebar {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 32px 16px;
    min-width: 220px;
    margin-right: 34px;
    margin-top: 0;
    position: sticky;
    top: 70px;
    height: fit-content;
    flex-shrink: 0;
}
.profile-sidebar .sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.profile-sidebar .sidebar-menu a {
    display: block;
    color: #245339;
    font-weight: 600;
    font-size: 1.09rem;
    padding: 12px 22px;
    border-radius: 9px;
    text-decoration: none;
    margin-bottom: 7px;
    transition: background 0.25s;
}
.profile-sidebar .sidebar-menu a.active,
.profile-sidebar .sidebar-menu a:hover {
    background-color: #e5f3eb;
    color: #5A936B;
    font-weight: 700;
}
.profile-main-area {
    flex: 1;
    max-width: 1200px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 36px 38px 48px 38px;
    margin: 0 28px 28px 0;
    display: flex;
    flex-direction: column;
    overflow-x: auto;
}
@media (max-width: 900px) {
    .profile-wrapper { 
        flex-direction: column; 
        padding: 14px 15px 0 15px;
        align-items: center;
    }
    .profile-sidebar {
        margin: 0 0 18px 0;
        position: static;
        width: 100%;
        max-width: 320px;
    }
    .profile-main-area {
        margin: 0;
        max-width: 100%;
        padding: 24px 20px 40px 20px;
    }
}
h2 {
    color: #245339;
    font-weight: 700;
    margin-bottom: 28px;
    text-align: center;
}
.table-responsive {
    margin-top: 18px;
    width: 100%;
    overflow-x: auto;
}
.table {
    background: #fbfbfb;
    border-radius: 12px;
    margin-bottom: 12px;
    min-width: 600px;
    border-collapse: separate !important;
    border-spacing: 0 8px;
    overflow: hidden;
}
.table th, .table td {
    text-align: center !important;
    vertical-align: middle !important;
    padding: 12px 10px;
    color: #3f5244;
}
.table th {
    color: #5A936B;
    font-weight: bold;
}
.table tbody tr {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(90,147,107,0.04);
    transition: background-color 0.2s ease;
}
.table tbody tr:hover {
    background: #eef7f1;
}
.badge {
    font-weight: 600;
    border-radius: 5px;
    font-size: 1rem;
    padding: 6px 14px;
    display: inline-block;
    min-width: 60px;
    color: #fff;
}
.badge.pending {
    background-color: #f7b500;
    color: #4a4000;
}
.badge.accepted {
    background-color: #38c674;
}
.badge.rejected {
    background-color: #f45858;
}
</style>

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('mediator.dashboard') }}" class="nav-link">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}">إضافة أنثى جديدة</a>
            <a href="{{ route('mediator.contactRequests') }}" class="active">الطلبات</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <h2>طلبات التواصل</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>تاريخ الطلب</th>
                        <th>حالة الطلب</th>
                        <th>اسم الأنثى</th>
                        <th>البريد الإلكتروني للأنثى</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                    <tr>
                        <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                        @php
                            $statusClasses = [
                                'pending' => 'badge pending',
                                'accepted' => 'badge accepted',
                                'rejected' => 'badge rejected',
                            ];
                            $statusClass = $statusClasses[$request->status] ?? 'badge';
                        @endphp
                        <td><span class="{{ $statusClass }}">{{ $statusTranslations[$request->status] ?? $request->status }}</span></td>
                        <td>{{ $request->womanUser->name }}</td>
                        <td>{{ $request->womanUser->email }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">لا توجد طلبات تواصل حالياً.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $requests->links() }}
    </main>
</div>

@endsection
