@extends('layouts.user')
@section('title', 'تفاصيل المرأة')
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
    min-width: 340px;
}
@media (max-width: 900px) {
    .profile-wrapper { flex-direction: column; padding: 14px 0 0 0;}
    .profile-sidebar {margin:0 0 18px 0;position:static;}
    .profile-main-area {margin: 0;}
}
@media (max-width: 650px) {
    .profile-main-area, .profile-sidebar {padding: 14px 6px;}
}
.profile-main-area h1 {
    color: #245339;
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 29px;
    letter-spacing: 0.5px;
    text-align: right;
}
.info-section {
    background: #f6f9f7;
    border-radius: 13px;
    margin-bottom: 29px;
    padding: 22px 22px;
    box-shadow: 0 2px 6px rgba(90,147,107,.07);
    max-width: 670px;
}
.info-section h4 {
    color: #5A936B;
    margin-bottom: 18px;
    font-weight: bold;
    text-align: right;
}
.info-list ul {
    padding: 0;
    margin: 0;
    list-style: none;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 25px;
}
@media (max-width:700px){
    .info-list ul {grid-template-columns:1fr;}
}
.info-list li {
    color: #3f5244;
    background: #fff;
    border-radius: 9px;
    font-size: 1.05rem;
    padding: 11px 16px;
    display: flex;
    flex-direction: column;
    border: 1px solid #f0f0f0;
    box-shadow: 0 1px 4px rgba(90,147,107,.04);
}
.info-label {
    color: #5A936B;
    font-weight: 700;
    display: block;
    margin-bottom: 2px;
    font-size: 1.02rem;
    text-align: right;
}
.info-list span {
    text-align: right;
    font-weight: 500;
    color: #245339;
}
.button-primary {
    background-color: #5A936B;
    color: #fff!important;
    border: none;
    padding: 11px 38px;
    border-radius: 7px;
    font-weight: bold;
    font-size: 1.09rem;
    transition: background-color 0.22s;
    margin-left: 7px;
    display: inline-block;
    text-decoration: none;
    text-align: center;
}
.alert-success {
    background: #e5fbe6;
    color: #245339;
    border: 0;
    border-radius: 7px;
    padding: 12px 22px;
    font-weight: 700;
    margin-bottom: 20px;
    animation: fadeIn 0.6s;
    text-align: right;
    max-width: 600px;
}
@keyframes fadeIn {
    from { opacity: 0; transform: scale(.98);}
    to   { opacity: 1; transform: scale(1);}
}
</style>

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('mediator.dashboard') }}">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}">إضافة أنثى جديدة</a>
            <a href="{{ route('mediator.contactRequests') }}">الطلبات</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <h1>تفاصيل {{ $woman->name }}</h1>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="info-section info-list">
            <ul>
                <li><span class="info-label">البريد الإلكتروني:</span><span>{{ $woman->email }}</span></li>
                <li><span class="info-label">رقم الهاتف:</span><span>{{ $woman->phone ?? '-' }}</span></li>
                <li><span class="info-label">نسبة اكتمال الاستبيان:</span><span>{{ $completionPercent }}%</span></li>
                <li><span class="info-label">مصدر التسجيل:</span><span>{{ ucfirst($woman->source) }}</span></li>
                <li><span class="info-label">مقيدة:</span><span>{{ $woman->restricted ? 'نعم' : 'لا' }}</span></li>
            </ul>
        </section>

        <section class="info-section info-list">
            <h4>بيانات الاستبيان</h4>
            <ul>
                @if($woman->questionnaires && $woman->questionnaires->count())
                    @foreach($woman->questionnaires->first()->questionnaireAnswers as $answer)
                        <li>
                            <span class="info-label">{{ $answer->question->text ?? $answer->question_key }}:</span>
                            <span>{{ $answer->answer }}</span>
                        </li>
                    @endforeach
                @else
                    <li><span>لا توجد إجابات استبيان محفوظة</span></li>
                @endif
            </ul>
        </section>

        <section class="info-section info-list">
            <ul>
                <li><span class="info-label">الحجاب:</span><span>{{ $woman->profile->veil ?? '-' }}</span></li>
                <li><span class="info-label">الاستعداد للانتقال:</span><span>{{ $woman->profile->ready_to_move ?? '-' }}</span></li>
                <li><span class="info-label">الإقامة:</span><span>{{ $woman->profile->residence ?? '-' }}</span></li>
                <li><span class="info-label">ملاحظات:</span><span>{{ $woman->profile->notes ?? '-' }}</span></li>
                <li><span class="info-label">الاسم الكامل:</span><span>{{ $woman->profile->full_name ?? '-' }}</span></li>
                <li><span class="info-label">نوع الشعر:</span><span>{{ $woman->profile->hair_type ?? '-' }}</span></li>
                <li><span class="info-label">لون الشعر:</span><span>{{ $woman->profile->hair_color ?? '-' }}</span></li>
                <li><span class="info-label">لون العين:</span><span>{{ $woman->profile->eye_color ?? '-' }}</span></li>
                <li><span class="info-label">الأصل:</span><span>{{ $woman->profile->origin ?? '-' }}</span></li>
                <li><span class="info-label">التفاصيل التعليمية:</span><span>{{ $woman->profile->education_details ?? '-' }}</span></li>
                <li><span class="info-label">تفاصيل الدين:</span><span>{{ $woman->profile->religion_details ?? '-' }}</span></li>
                <li><span class="info-label">تفاصيل الصحة:</span><span>{{ $woman->profile->health_details ?? '-' }}</span></li>
                <li><span class="info-label">مشاكل النوم:</span><span>{{ $woman->profile->sleep_problems ?? '-' }}</span></li>
                <li><span class="info-label">حالة الوالدين:</span><span>{{ $woman->profile->parents_status ?? '-' }}</span></li>
                <li><span class="info-label">الوصف الذاتي:</span><span>{{ $woman->profile->self_description ?? '-' }}</span></li>
                <li><span class="info-label">غير قابل للتفاوض:</span><span>{{ $woman->profile->non_negotiables ?? '-' }}</span></li>
                <li><span class="info-label">قابل للتفاوض:</span><span>{{ $woman->profile->negotiables ?? '-' }}</span></li>
                <li><span class="info-label">الرؤية الشخصية:</span><span>{{ $woman->profile->personal_view ?? '-' }}</span></li>
                <li><span class="info-label">تفضيلات الشريك:</span><span>{{ $woman->profile->partner_preferences ?? '-' }}</span></li>
                <li><span class="info-label">قبول الزواج المتعدد:</span><span>{{ $woman->profile->multiple_marriage_acceptance ?? '-' }}</span></li>
            </ul>
        </section>

        <section style="max-width: 600px; margin: 2rem auto;">
            <a href="{{ route('mediator.editWoman', $woman->id) }}" class="button-primary">تعديل البيانات</a>
        </section>
    </main>
</div>
@endsection
