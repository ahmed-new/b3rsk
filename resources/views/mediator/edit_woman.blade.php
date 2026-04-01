@extends('layouts.user')
@section('title', 'تعديل بيانات المرأة')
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
.profile-form-fields {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 22px 38px;
}
@media (max-width:700px){
    .profile-form-fields {grid-template-columns:1fr;}
}
.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 8px;
}
.form-label {
    color: #245339;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    text-align: right;
}
.form-control, .form-select {
    border: 1px solid #e5e5e5;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 1rem;
    background: #f6f9f7;
    color: #24392C;
}
.form-control:focus, .form-select:focus {border-color: #5A936B; outline: none;}
.button-primary, .btn-success {
    background-color: #5A936B;
    color: #fff!important;
    border: none;
    padding: 11px 39px;
    border-radius: 7px;
    font-weight: bold;
    font-size: 1.09rem;
    transition: background-color 0.22s;
    margin-left: 7px;
}
.error-list ul{
    background:#fff4f4;
    color:#a52828;
    border-radius:7px;
    font-weight:600;
    padding:10px 18px;
    margin-top:22px;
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
        <h1>تعديل بيانات {{ $woman->name }}</h1>
        <form method="POST" action="{{ route('mediator.updateWoman', $woman->id) }}">
            @csrf
            @method('PUT')
            <div class="profile-form-fields">
                <div class="form-group">
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ old('name', $woman->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">رقم الهاتف</label>
                    <input type="text" id="phone" name="phone" class="form-control"
                        value="{{ old('phone', $woman->phone) }}">
                </div>
                <div class="form-group">
                    <label for="veil" class="form-label">الحجاب</label>
                    <select id="veil" name="veil" class="form-select">
                        <option value="">اختر...</option>
                        <option value="محجبة" {{ old('veil', $woman->profile->veil ?? '') == 'محجبة' ? 'selected' : '' }}>محجبة</option>
                        <option value="غير محجبة" {{ old('veil', $woman->profile->veil ?? '') == 'غير محجبة' ? 'selected' : '' }}>غير محجبة</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ready_to_move" class="form-label">الاستعداد للانتقال</label>
                    <select id="ready_to_move" name="ready_to_move" class="form-select">
                        <option value="">اختر...</option>
                        <option value="نعم" {{ old('ready_to_move', $woman->profile->ready_to_move ?? '') == 'نعم' ? 'selected' : '' }}>نعم</option>
                        <option value="لا" {{ old('ready_to_move', $woman->profile->ready_to_move ?? '') == 'لا' ? 'selected' : '' }}>لا</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="residence" class="form-label">الإقامة</label>
                    <input type="text" id="residence" name="residence" class="form-control"
                        value="{{ old('residence', $woman->profile->residence ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="notes" class="form-label">ملاحظات</label>
                    <textarea id="notes" name="notes" class="form-control">{{ old('notes', $woman->profile->notes ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="full_name" class="form-label">الاسم الكامل</label>
                    <input type="text" id="full_name" name="full_name" class="form-control"
                        value="{{ old('full_name', $woman->profile->full_name ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="hair_type" class="form-label">نوع الشعر</label>
                    <input type="text" id="hair_type" name="hair_type" class="form-control"
                        value="{{ old('hair_type', $woman->profile->hair_type ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="hair_color" class="form-label">لون الشعر</label>
                    <input type="text" id="hair_color" name="hair_color" class="form-control"
                        value="{{ old('hair_color', $woman->profile->hair_color ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="eye_color" class="form-label">لون العين</label>
                    <input type="text" id="eye_color" name="eye_color" class="form-control"
                        value="{{ old('eye_color', $woman->profile->eye_color ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="origin" class="form-label">الأصل</label>
                    <input type="text" id="origin" name="origin" class="form-control"
                        value="{{ old('origin', $woman->profile->origin ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="education_details" class="form-label">التفاصيل التعليمية</label>
                    <textarea id="education_details" name="education_details"
                        class="form-control">{{ old('education_details', $woman->profile->education_details ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="religion_details" class="form-label">تفاصيل الدين</label>
                    <textarea id="religion_details" name="religion_details"
                        class="form-control">{{ old('religion_details', $woman->profile->religion_details ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="health_details" class="form-label">تفاصيل الصحة</label>
                    <textarea id="health_details" name="health_details"
                        class="form-control">{{ old('health_details', $woman->profile->health_details ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="sleep_problems" class="form-label">مشاكل النوم</label>
                    <input type="text" id="sleep_problems" name="sleep_problems" class="form-control"
                        value="{{ old('sleep_problems', $woman->profile->sleep_problems ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="parents_status" class="form-label">حالة الوالدين</label>
                    <input type="text" id="parents_status" name="parents_status" class="form-control"
                        value="{{ old('parents_status', $woman->profile->parents_status ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="self_description" class="form-label">الوصف الذاتي</label>
                    <textarea id="self_description" name="self_description"
                        class="form-control">{{ old('self_description', $woman->profile->self_description ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="non_negotiables" class="form-label">غير قابل للتفاوض</label>
                    <textarea id="non_negotiables" name="non_negotiables"
                        class="form-control">{{ old('non_negotiables', $woman->profile->non_negotiables ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="negotiables" class="form-label">قابل للتفاوض</label>
                    <textarea id="negotiables" name="negotiables"
                        class="form-control">{{ old('negotiables', $woman->profile->negotiables ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="personal_view" class="form-label">الرؤية الشخصية</label>
                    <textarea id="personal_view" name="personal_view"
                        class="form-control">{{ old('personal_view', $woman->profile->personal_view ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="partner_preferences" class="form-label">تفضيلات الشريك</label>
                    <textarea id="partner_preferences" name="partner_preferences"
                        class="form-control">{{ old('partner_preferences', $woman->profile->partner_preferences ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="hajj_performed" class="form-label">هل أديت الحج؟</label>
                    <select id="hajj_performed" name="hajj_performed" class="form-select">
                        <option value="0" {{ old('hajj_performed', $woman->profile->hajj_performed ?? 0) == 0 ? 'selected' : '' }}>لا</option>
                        <option value="1" {{ old('hajj_performed', $woman->profile->hajj_performed ?? 0) == 1 ? 'selected' : '' }}>نعم</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="multiple_marriage_acceptance" class="form-label">قبول الزواج المتعدد</label>
                    <input type="text" name="multiple_marriage_acceptance" id="multiple_marriage_acceptance"
                        class="form-control"
                        value="{{ old('multiple_marriage_acceptance', $woman->profile->multiple_marriage_acceptance ?? '') }}">
                </div>
            </div>
            <button type="submit" class="button-primary mt-3">حفظ التعديلات</button>
        </form>
        @if($errors->any())
            <div class="error-list">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </main>
</div>
@endsection
