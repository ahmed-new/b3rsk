@extends('layouts.admin')

@section('title', __('إدارة الأدوار'))

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-key"></i>
            {{ __('إدارة الأدوار والصلاحيات') }}
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.roles.create') }}" class="btn">
                <i class="fa-solid fa-plus"></i>
                {{ __('إضافة دور جديد') }}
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

    <div class="admin-card">
        <div class="admin-card-head">
            <div style="font-weight:900;">
                {{ __('قائمة الأدوار') }}
                <span class="admin-muted" style="font-weight:800;">({{ $roles->total() }})</span>
            </div>
            <div class="admin-muted" style="font-weight:800;">{{ __('يمكنك تعديل الصلاحيات أو حذف الدور') }}</div>
        </div>

        <div class="admin-card-body">
            <div class="admin-table-wrap">
                <table class="admin-table" aria-label="Roles table">
                    <thead>
                        <tr>
                            <th style="width: 210px;">{{ __('اسم الدور') }}</th>
                            <th>{{ __('الصلاحيات') }}</th>
                            <th style="width: 160px; text-align:center;">{{ __('إجراءات') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($roles as $role)
                            <tr>
                                <td style="font-weight:950;">
                                    {{ __('roles.' . $role->name) }}
                                </td>

                                <td>
                                    @if(($role->permissions ?? collect())->count())
                                        <div class="admin-badges">
                                            @foreach($role->permissions as $perm)
                                                <span class="admin-badge">{{ __('roles.' . $perm->name) }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="admin-muted">{{ __('بدون صلاحيات') }}</span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    <div class="admin-actions" style="justify-content:center;">
                                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-outline btn-icon" title="{{ __('تعديل') }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('{{ __('هل أنت متأكد من الحذف؟') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon" title="{{ __('حذف') }}" aria-label="Delete role">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="admin-muted" style="text-align:center; padding: 18px;">
                                    {{ __('لا توجد أدوار بعد.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $roles->links() }}
            </div>
        </div>
    </div>
</div>
@endsection