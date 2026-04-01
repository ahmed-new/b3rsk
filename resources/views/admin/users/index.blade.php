@extends('layouts.admin')

@section('title', 'إدارة المستخدمين')

@section('content')
<div class="admin-page">

    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fa-solid fa-users"></i>
            إدارة المستخدمين
        </h1>

        <div class="admin-actions">
            <a href="{{ route('admin.users.create') }}" class="admin-btn-primary">
                <i class="fa-solid fa-user-plus"></i>
                إضافة مستخدم جديد
            </a>

            <a href="{{ route('admin.admins.create') }}" class="admin-btn-secondary">
                <i class="fa-solid fa-user-plus"></i>
                إضافة مدير جديد
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert admin-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="admin-card">
        <div class="admin-card-head">
            <div style="font-weight:900;">
                قائمة المستخدمين
                <span class="admin-muted" style="font-weight:800;">
                    ({{ method_exists($users,'total') ? $users->total() : $users->count() }})
                </span>
            </div>
        </div>

        <div class="admin-card-body">

            <form method="GET" action="{{ route('admin.users.index') }}" class="admin-filters">
                <input type="text" name="search_name" placeholder="البحث بالاسم"
                       value="{{ request('search_name') }}" class="admin-input filter">

                <input type="text" name="search_phone" placeholder="البحث بالجوال"
                       value="{{ request('search_phone') }}" class="admin-input filter">

                <input type="email" name="search_email" placeholder="البحث بالايميل"
                       value="{{ request('search_email') }}" class="admin-input filter">

                <select name="search_role" class="admin-input filter">
                    <option value="">اختيار الدور</option>
                    <option value="male" {{ request('search_role') == 'male' ? 'selected' : '' }}>ذكر</option>
                    <option value="female" {{ request('search_role') == 'female' ? 'selected' : '' }}>أنثى</option>
                    <option value="mediator" {{ request('search_role') == 'mediator' ? 'selected' : '' }}>وسيط</option>
                </select>

                <button type="submit" class="admin-btn-secondary filter-btn">
                    <i class="fa-solid fa-magnifying-glass"></i> بحث
                </button>

                <a href="{{ route('admin.users.index') }}" class="admin-btn-danger filter-btn">
                    <i class="fa-solid fa-xmark"></i> مسح
                </a>
            </form>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الجوال</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>تاريخ الإنشاء</th>
                            <th style="width:320px; text-align:center;">عمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td style="font-weight:900;">{{ $user->name }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="admin-badge">{{ $user->role }}</span></td>
                            <td>{{ $user->created_at?->format('Y-m-d') }}</td>

                            <td style="text-align:center;">
                                <div class="user-actions-cell">

                                    <div class="user-actions-top">
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                           class="admin-btn-secondary btn-icon" title="تعديل">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('هل أنت متأكد من الحذف؟');"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-btn-danger btn-icon" title="حذف">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <form action="{{ route('admin.user.assign-account-manager', $user->id) }}"
                                          method="POST"
                                          class="user-actions-bottom">
                                        @csrf
                                        <select name="account_manager_id"
                                                class="admin-input user-am-select"
                                                onchange="this.form.submit()">
                                            <option value="">اختر مدير حساب</option>
                                            @foreach($accountManagers as $manager)
                                                <option value="{{ $manager->id }}"
                                                    {{ $user->account_manager_id == $manager->id ? 'selected' : '' }}>
                                                    {{ $manager->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="admin-muted" style="text-align:center; padding:18px;">
                                لا يوجد مستخدمين
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:14px;">
                {{ $users->appends(request()->query())->links() }}
            </div>

            @if(method_exists($users,'total') && $users->total() > 0)
                <div class="admin-muted" style="margin-top:8px; text-align:center; font-weight:800;">
                    عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }} من أصل {{ $users->total() }} مستخدم
                </div>
            @endif

        </div>
    </div>
</div>

<style>
.admin-filters{
    display:grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap:10px;
    margin-bottom:16px;
}

.user-actions-cell{
    display:flex;
    flex-direction:column;
    gap:10px;
    align-items:center;
}

.user-actions-top{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    flex-wrap:wrap;
}

.user-actions-bottom{
    width:100%;
    max-width:220px;
}

.user-am-select{
    min-width:180px;
}

.admin-btn-danger{
    background:#ef4444 !important;
    color:#fff !important;
    border:none !important;
    border-radius:14px !important;
    font-weight:900 !important;
    text-decoration:none !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:8px !important;
    cursor:pointer !important;
}

.admin-btn-danger:hover{
    background:#dc2626 !important;
}

.btn-icon{
    padding:10px 12px !important;
    border-radius:12px !important;
}

@media (max-width: 1200px){
    .admin-filters{
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 700px){
    .admin-filters{
        grid-template-columns: 1fr;
    }

    .user-actions-bottom{
        max-width:none;
    }
}
</style>
@endsection