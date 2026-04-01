@extends('layouts.admin')

@section('title', __('إضافة مدير جديد'))

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-user-plus"></i>
            {{ __('إضافة مدير جديد') }}
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.admins.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-right"></i>
                {{ __('رجوع') }}
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="admin-alert admin-alert-danger">
            <div style="font-weight:900; margin-bottom:6px;">{{ __('حدثت أخطاء، راجع البيانات.') }}</div>
            <ul style="margin:0; padding-right:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-card" style="max-width: 900px; margin: 0 auto;">
        <div class="admin-card-head">
            <div style="font-weight:950;">{{ __('بيانات المدير') }}</div>
            <div class="admin-muted" style="font-weight:800;">{{ __('أدخل البيانات ثم احفظ') }}</div>
        </div>

        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.admins.store') }}">
                @csrf

                <div class="admin-form-row">
                    <label class="admin-label" for="name">{{ __('الاسم') }}</label>
                    <input id="name" class="admin-input" type="text" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="email">{{ __('البريد الإلكتروني') }}</label>
                    <input id="email" class="admin-input" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="password">{{ __('كلمة المرور') }}</label>
                    <input id="password" class="admin-input" type="password" name="password" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="password_confirmation">{{ __('تأكيد كلمة المرور') }}</label>
                    <input id="password_confirmation" class="admin-input" type="password" name="password_confirmation" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="role">{{ __('الدور') }}</label>
                    <select id="role" name="role" class="admin-input" required>
                        <option value="">{{ __('اختيار الدور') }}</option>
                        <option value="Super Admin" {{ old('role') == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="Ops Admin" {{ old('role') == 'Ops Admin' ? 'selected' : '' }}>Ops Admin</option>
                        <option value="Reviewer" {{ old('role') == 'Reviewer' ? 'selected' : '' }}>Reviewer</option>
                        <option value="Finance" {{ old('role') == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Support" {{ old('role') == 'Support' ? 'selected' : '' }}>Support</option>
                        <option value="Account Manager" {{ old('role') == 'Account Manager' ? 'selected' : '' }}>Account Manager</option>
                        <option value="Mediator Manager" {{ old('role') == 'Mediator Manager' ? 'selected' : '' }}>Mediator Manager</option>
                    </select>
                </div>

                <div class="admin-actions" style="justify-content:flex-start; margin-top: 8px;">
                    <button type="submit" class="btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ __('حفظ') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection