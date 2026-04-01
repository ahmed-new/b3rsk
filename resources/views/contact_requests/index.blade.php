@extends('layouts.user')

@section('content')

<style>
.profile-wrapper {
    background: #f9fafb;
    min-height: 100vh;
    padding: 32px 0 0 0;
    display: flex;
    flex-direction: row-reverse;
}
.profile-sidebar {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 32px 16px;
    min-width: 220px;
    margin-right: 34px;
    margin-top: 0;
    height: fit-content;
    position: sticky;
    top: 70px;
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
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 36px 38px 48px 38px;
    margin: 0 28px 28px 0;
    min-width: 3px;
}
@media (max-width: 900px) {
    .profile-wrapper { flex-direction: column; padding: 14px 0 0 0;}
    .profile-sidebar {margin:0 0 18px 0;position:static;}
    .profile-main-area {margin: 0;}
}
@media (max-width: 650px) {
    .profile-main-area, .profile-sidebar {padding: 14px 6px;}
}
.profile-main-area h2 {
    color: #245339;
    font-size: 1.4rem;
    font-weight: bold;
    margin-bottom: 28px;
    text-align: center;
}
.alert-success, .alert-danger {
    border: 0;
    border-radius: 7px;
    padding: 12px 22px;
    font-weight: 700;
    margin-bottom: 20px;
    animation: fadeIn 0.6s;
    text-align: right;
}
.alert-success {
    background: #e5fbe6;
    color: #245339;
}
.alert-danger {
    background: #fff4f4;
    color: #a52828;
}
.table-responsive {margin-top: 22px;}
.table {
    background: #fbfbfb;
    border-radius: 12px;
    overflow: hidden;
}
.table th {
    color: #5A936B;
}
.table thead > tr {
    border-radius: 12px;
}
.table-bordered th, .table-bordered td {
    border-color: #eee;
    vertical-align: middle;
    text-align:center;
}
.table tbody tr:hover {background:#eef7f1;}
.badge.bg-success {
    background: #38c674;
    color: #fff;
    font-weight: 600;
}
.badge.bg-warning {
    background: #fff6be;
    color: #a07a24;
    font-weight: 600;
}
.badge.bg-danger {
    background: #ffdddd;
    color: #a52828;
    font-weight: 600;
}
</style>

<div class="profile-wrapper">

    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('male.profile') }}">الملف الشخصي</a>
            <a href="{{ route('male.profile.edit') }}">تعديل الملف الشخصي</a>
            <a href="{{ route('contact_requests.index') }}" class="active">الطلبات</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <h2>الطلبات المرسلة</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>العمر</th>
                        <th>المدينة</th>
                        <th>الحالة</th>
                        <th>تاريخ الإرسال</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>{{ answerFromQuestionnaires($request->femaleUser, 'q_age') }}</td>
                            <td>{{ answerFromQuestionnaires($request->femaleUser, 'q_city') }}</td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                @elseif($request->status == 'accepted')
                                    <span class="badge bg-success">تم الموافقة</span>
                                @elseif($request->status == 'rejected')
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                            </td>
                            <td>{{ $request->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach

                    @if($requests->isEmpty())
                        <tr>
                            <td colspan="4">لا توجد طلبات مرسلة</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </main>
</div>

@php
function answerFromQuestionnaires($woman, $question_key) {
    if(!$woman) return '---';
    foreach ($woman->questionnaires as $questionnaire) {
        $answer = $questionnaire->questionnaireAnswers->firstWhere('question_key', $question_key);
        if ($answer) return $answer->answer;
    }
    return '---';
}
@endphp

@endsection
