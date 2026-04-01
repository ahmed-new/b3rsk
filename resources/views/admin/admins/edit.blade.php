@extends('layouts.admin')

@section('title', __('تعديل بيانات المدير'))

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-pen-to-square"></i>
            {{ __('تعديل بيانات المدير') }}
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.admins.index') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-right"></i>
                {{ __('رجوع') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert admin-alert-success">{{ session('success') }}</div>
    @endif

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
            <div class="admin-muted" style="font-weight:800;">{{ __('حدّث البيانات ثم احفظ') }}</div>
        </div>

        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.admins.update', $admin->id) }}">
                @csrf
                @method('PUT')

                <div class="admin-form-row">
                    <label class="admin-label" for="name">{{ __('الاسم') }}</label>
                    <input id="name" class="admin-input" type="text" name="name" value="{{ old('name', $admin->name) }}" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="email">{{ __('البريد الإلكتروني') }}</label>
                    <input id="email" class="admin-input" type="email" name="email" value="{{ old('email', $admin->email) }}" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="password">{{ __('كلمة مرور جديدة (اختياري)') }}</label>
                    <input id="password" class="admin-input" type="password" name="password">
                </div>

                <div class="admin-form-row">
                    <label class="admin-label" for="role">{{ __('الدور') }}</label>
                    <select id="role" name="role" class="admin-input" required>
                        <option value="">{{ __('اختيار الدور') }}</option>
                        <option value="Super Admin" {{ old('role', $admin->role) == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="Ops Admin" {{ old('role', $admin->role) == 'Ops Admin' ? 'selected' : '' }}>Ops Admin</option>
                        <option value="Reviewer" {{ old('role', $admin->role) == 'Reviewer' ? 'selected' : '' }}>Reviewer</option>
                        <option value="Finance" {{ old('role', $admin->role) == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Support" {{ old('role', $admin->role) == 'Support' ? 'selected' : '' }}>Support</option>
                        <option value="Account Manager" {{ old('role', $admin->role) == 'Account Manager' ? 'selected' : '' }}>Account Manager</option>
                        <option value="Mediator Manager" {{ old('role', $admin->role) == 'Mediator Manager' ? 'selected' : '' }}>Mediator Manager</option>
                    </select>
                </div>

                <div class="admin-actions" style="justify-content:flex-start; margin-top: 8px;">
                    <button type="submit" class="btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ __('حفظ التعديلات') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection