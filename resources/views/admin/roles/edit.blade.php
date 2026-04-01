@extends('layouts.admin')

@section('title', __('تعديل الدور'))

@section('content')
@php
    $rolePermissions = $rolePermissions ?? (($role->permissions ?? collect())->pluck('name')->toArray());
@endphp

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-pen-to-square"></i>
            {{ __('تعديل الدور') }}
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">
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
            <div style="font-weight:950;">{{ __('بيانات الدور') }}</div>
            <div class="admin-muted" style="font-weight:800;">{{ __('حدد الصلاحيات ثم احفظ') }}</div>
        </div>

        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
                @csrf
                @method('PUT')

                <div class="admin-form-row">
                    <label class="admin-label" for="role_name">{{ __('اسم الدور') }}</label>
                    <input id="role_name" class="admin-input" type="text" name="name" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="admin-form-row">
                    <label class="admin-label">{{ __('الصلاحيات') }}</label>
                    <div class="admin-checkgrid">
                        @foreach($permissions as $permission)
                            <label class="admin-check">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                <span>{{ __('roles.' . $permission->name) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="admin-actions" style="margin-top: 16px;">
                    <button type="submit" class="btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ __('حفظ') }}
                    </button>

                    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">
                        <i class="fa-solid fa-xmark"></i>
                        {{ __('إلغاء') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection