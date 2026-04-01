@extends('layouts.user')
@section('title', 'إضافة امرأة جديدة')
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
.text-danger {color: #d82e2e;}
</style>

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('mediator.dashboard') }}">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}" class="active">إضافة أنثى جديدة</a>
            <a href="{{ route('mediator.contactRequests') }}">الطلبات</a>
        </div>
    </nav>
    <main class="profile-main-area">
        <h1 class="page-header">إضافة امرأة جديدة</h1>
        <form method="POST" action="{{ route('mediator.storeWoman') }}">
            @csrf
            <div class="profile-form-fields">
                <div class="form-group">
                    <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">رقم الهاتف</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
            </div>

            <h4 class="mb-3 text-success" style="color:#5A936B;">استبيان المرأة</h4>
            <div class="profile-form-fields">
            @foreach($questions as $q)
                <div class="form-group">
                    <label class="form-label">{{ $q->text }}
                        @if($q->is_required)
                        <span class="text-danger">*</span>
                        @endif
                    </label>
                    @if($q->input_type === 'select')
                        <select name="answers[{{ $q->id }}]" class="form-select" {{ $q->is_required ? 'required' : '' }}>
                            <option value="">اختر...</option>
                            @foreach(is_array($q->options) ? $q->options : json_decode($q->options) as $option)
                                <option value="{{ $option }}" @selected(old('answers.' . $q->id) == $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @elseif($q->input_type === 'text')
                        <input type="text" name="answers[{{ $q->id }}]" class="form-control" {{ $q->is_required ? 'required' : '' }} value="{{ old('answers.' . $q->id) }}">
                    @elseif($q->input_type === 'number')
                        <input type="number" name="answers[{{ $q->id }}]" class="form-control" {{ $q->is_required ? 'required' : '' }} value="{{ old('answers.' . $q->id) }}">
                    @else
                        <input type="text" name="answers[{{ $q->id }}]" class="form-control" {{ $q->is_required ? 'required' : '' }} value="{{ old('answers.' . $q->id) }}">
                    @endif
                </div>
            @endforeach
            </div>
            <button type="submit" class="button-primary mt-3">حفظ</button>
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
