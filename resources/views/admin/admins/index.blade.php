@extends('layouts.admin')

@section('title', __('إدارة المسؤولين'))

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-user-shield"></i>
            {{ __('إدارة المسؤولين') }}
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.admins.create') }}" class="btn">
                <i class="fa-solid fa-user-plus"></i>
                {{ __('إضافة مدير جديد') }}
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
                {{ __('قائمة المسؤولين') }}
                <span class="admin-muted" style="font-weight:800;">
                    ({{ method_exists($admins, 'total') ? $admins->total() : $admins->count() }})
                </span>
            </div>
            <div class="admin-muted" style="font-weight:800;">
                {{ __('إدارة الحسابات وصلاحياتها') }}
            </div>
        </div>

        <div class="admin-card-body">

            {{-- Filters --}}
            <form method="GET" action="{{ route('admin.admins.index') }}"
                  style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:14px;">

                <input type="text" name="search_name" placeholder="{{ __('البحث بالاسم') }}"
                       value="{{ request('search_name') }}" class="admin-input" style="max-width:260px;" />

                <input type="email" name="search_email" placeholder="{{ __('البريد الإلكتروني') }}"
                       value="{{ request('search_email') }}" class="admin-input" style="max-width:260px;" />

                <select name="search_role" class="admin-input" style="max-width:260px;">
                    <option value="">{{ __('اختيار الدور') }}</option>
                    <option value="Super Admin" {{ request('search_role') == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="Ops Admin" {{ request('search_role') == 'Ops Admin' ? 'selected' : '' }}>Ops Admin</option>
                    <option value="Reviewer" {{ request('search_role') == 'Reviewer' ? 'selected' : '' }}>Reviewer</option>
                    <option value="Finance" {{ request('search_role') == 'Finance' ? 'selected' : '' }}>Finance</option>
                    <option value="Support" {{ request('search_role') == 'Support' ? 'selected' : '' }}>Support</option>
                    <option value="Account Manager" {{ request('search_role') == 'Account Manager' ? 'selected' : '' }}>Account Manager</option>
                    <option value="Mediator Manager" {{ request('search_role') == 'Mediator Manager' ? 'selected' : '' }}>Mediator Manager</option>
                </select>

                <button type="submit" class="btn btn-outline" style="height:44px;">
                    <i class="fa-solid fa-magnifying-glass"></i> {{ __('بحث') }}
                </button>

                {{-- سيبتها زي ما كانت في ملفك القديم عشان ما نكسرش أي route عندك --}}
                <a href="{{ route('admin.users.index') }}" class="btn btn-danger" style="height:44px;">
                    {{ __('مسح الفلاتر') }}
                </a>
            </form>

            @if($admins->count())
                <div class="admin-table-wrap">
                    <table class="admin-table" aria-label="Admins table">
                        <thead>
                            <tr>
                                <th>{{ __('الاسم') }}</th>
                                <th>{{ __('البريد الإلكتروني') }}</th>
                                <th>{{ __('الدور') }}</th>
                                <th>{{ __('تاريخ الإنشاء') }}</th>
                                <th style="width:160px; text-align:center;">{{ __('عمليات') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($admins as $admin)
                                <tr>
                                    <td style="font-weight:950;">{{ $admin->name }}</td>
                                    <td>{{ $admin->email }}</td>
                                    <td>
                                        {{-- لو عندك role string --}}
                                        <div class="admin-badges">
                                            <span class="admin-badge">{{ $admin->role }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $admin->created_at ? $admin->created_at->format('Y-m-d') : '' }}</td>

                                    <td style="text-align:center;">
                                        <div class="admin-actions" style="justify-content:center;">
                                            <a href="{{ route('admin.admins.edit', $admin->id) }}"
                                               class="btn btn-outline btn-icon" title="{{ __('تعديل') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="{{ route('admin.admins.destroy', $admin->id) }}"
                                                  method="POST" style="display:inline;"
                                                  onsubmit="return confirm('{{ __('هل أنت متأكد من الحذف؟') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon" title="{{ __('حذف') }}">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:14px;">
                    {{ $admins->appends(request()->query())->links() }}
                </div>
            @else
                <div class="admin-muted" style="text-align:center; padding:18px;">
                    {{ __('لا يوجد مسؤولين حتى الآن.') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection