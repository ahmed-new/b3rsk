@extends('layouts.admin')

@section('title', ($pageMode ?? 'portfolio') === 'supervised' ? 'الحسابات تحت إشرافك' : 'الحسابات الخاصة بك')

@section('content')
@php
    $pageMode = $pageMode ?? 'portfolio';
    $isSupervisedPage = $pageMode === 'supervised';
    $stats = $stats ?? [];

    $pageTitle = $isSupervisedPage ? 'الحسابات تحت إشرافك' : 'الحسابات الخاصة بك';
    $pageSubtitle = $isSupervisedPage
        ? 'هذه الصفحة مخصصة للمتابعة فقط، وتعرض الحسابات التي تم وضعها تحت إشرافك حاليًا.'
        : 'هذه الصفحة تعرض فقط المستخدمين المرتبطين بك: المسندين لك من السوبر أدمن أو الذين أنشأتهم بنفسك.';
    $pageBadge = $isSupervisedPage ? 'متابعة الحسابات' : 'إدارة محفظتك';
    $pageCardTitle = $isSupervisedPage ? 'قائمة الحسابات تحت إشرافك' : 'قائمة حساباتك';
    $pageCardNote = $isSupervisedPage
        ? 'هذه القائمة مخصصة للمراجعة والمتابعة السريعة للحسابات الواقعة تحت إشرافك.'
        : 'لا تظهر هنا إلا الحسابات المرتبطة بك فقط، مع أدوات الإدارة الكاملة والبحث والتصفية.';

    $currentListUrl = request()->url();

    $editRouteName = null;
    if (\Illuminate\Support\Facades\Route::has('admin.account.users.edit')) {
        $editRouteName = 'admin.account.users.edit';
    } elseif (\Illuminate\Support\Facades\Route::has('admin.account_manager.users.edit')) {
        $editRouteName = 'admin.account_manager.users.edit';
    }

    $totalInCurrentList = method_exists($users, 'total') ? $users->total() : $users->count();
@endphp

<div class="am-users-page">
    <div class="am-users-shell">
        <div class="am-users-header">
            <div class="am-users-hero">
                <div class="am-users-hero-icon">
                    <i class="fa-solid {{ $isSupervisedPage ? 'fa-user-shield' : 'fa-users-gear' }}"></i>
                </div>

                <div class="am-users-hero-text">
                    <span class="am-users-eyebrow">
                        <i class="fa-solid fa-sparkles"></i>
                        {{ $pageBadge }}
                    </span>

                    <h1 class="am-users-title">{{ $pageTitle }}</h1>
                    <p class="am-users-subtitle">{{ $pageSubtitle }}</p>
                </div>
            </div>

            <div class="am-users-actions">
                @if(!$isSupervisedPage)
                    <a href="{{ route('admin.account_manager.users.create') }}" class="am-users-btn am-users-btn-primary">
                        <i class="fa-solid fa-user-plus"></i>
                        إضافة مستخدم جديد
                    </a>

                    <button type="button" class="am-users-btn am-users-btn-secondary" onclick="openExcelImportModal()">
                        <i class="fa-solid fa-file-excel"></i>
                        استيراد Excel
                    </button>

                    <a href="{{ route('admin.account_manager.users.import.template', 'male') }}" class="am-users-btn am-users-btn-secondary">
                        <i class="fa-solid fa-download"></i>
                        قالب الرجال
                    </a>

                    <a href="{{ route('admin.account_manager.users.import.template', 'female') }}" class="am-users-btn am-users-btn-secondary">
                        <i class="fa-solid fa-download"></i>
                        قالب النساء
                    </a>
                @endif

                <a href="{{ $isSupervisedPage ? route('admin.account.users') : route('admin.account.supervised.users') }}" class="am-users-btn am-users-btn-ghost">
                    <i class="fa-solid {{ $isSupervisedPage ? 'fa-briefcase' : 'fa-user-shield' }}"></i>
                    {{ $isSupervisedPage ? 'عرض كل حساباتك' : 'الانتقال إلى الحسابات تحت إشرافك' }}
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="am-users-alert am-users-alert-success">
                <div class="am-users-alert-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="am-users-alert am-users-alert-danger">
                <div class="am-users-alert-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('import_errors') && is_array(session('import_errors')))
            <div class="am-users-alert am-users-alert-danger">
                <div class="am-users-alert-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div class="am-import-errors-wrap">
                    <div class="am-import-errors-title">بعض الصفوف لم يتم استيرادها:</div>
                    <ul class="am-import-errors-list">
                        @foreach(session('import_errors') as $importError)
                            <li>{{ $importError }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="am-users-alert am-users-alert-danger">
                <div class="am-users-alert-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <div class="am-users-overview-grid am-users-overview-grid--{{ $pageMode }}">
            <div class="am-users-overview-card">
                <div class="am-users-overview-top">
                    <span class="am-users-overview-badge">
                        <i class="fa-solid fa-users"></i>
                        {{ $isSupervisedPage ? 'الحسابات تحت إشرافك' : 'إجمالي حساباتك' }}
                    </span>

                    <div class="am-users-overview-icon"><i class="fa-solid fa-chart-column"></i></div>
                </div>

                <div class="am-users-overview-value">
                    {{ $isSupervisedPage ? ($stats['supervised_total'] ?? $totalInCurrentList) : ($stats['portfolio_total'] ?? $totalInCurrentList) }}
                </div>

                <div class="am-users-overview-label">
                    {{ $isSupervisedPage ? 'عدد الحسابات الموجودة فعليًا في نطاق المتابعة' : 'عدد المستخدمين المرتبطين بك داخل النظام' }}
                </div>
            </div>

            <div class="am-users-overview-card">
                <div class="am-users-overview-top">
                    <span class="am-users-overview-badge">
                        <i class="fa-solid {{ $isSupervisedPage ? 'fa-filter-circle-dollar' : 'fa-user-check' }}"></i>
                        {{ $isSupervisedPage ? 'الفلاتر المفعلة' : 'المسنّدون لك' }}
                    </span>

                    <div class="am-users-overview-icon"><i class="fa-solid {{ $isSupervisedPage ? 'fa-sliders' : 'fa-user-tie' }}"></i></div>
                </div>

                <div class="am-users-overview-value">
                    {{ $isSupervisedPage ? ($stats['active_filters'] ?? 0) : ($stats['assigned_total'] ?? $totalInCurrentList) }}
                </div>

                <div class="am-users-overview-label">
                    {{ $isSupervisedPage ? 'عدد الفلاتر المطبقة على هذه الصفحة' : 'المستخدمون المرتبطون بحسابك عبر account_manager_id' }}
                </div>
            </div>

            <div class="am-users-overview-card">
                <div class="am-users-overview-top">
                    <span class="am-users-overview-badge">
                        <i class="fa-solid {{ $isSupervisedPage ? 'fa-list-check' : 'fa-user-plus' }}"></i>
                        {{ $isSupervisedPage ? 'النتائج الحالية' : 'الذين أنشأتهم بنفسك' }}
                    </span>

                    <div class="am-users-overview-icon"><i class="fa-solid {{ $isSupervisedPage ? 'fa-table-list' : 'fa-user-pen' }}"></i></div>
                </div>

                <div class="am-users-overview-value">
                    {{ $isSupervisedPage ? $totalInCurrentList : ($stats['self_created_total'] ?? 0) }}
                </div>

                <div class="am-users-overview-label">
                    {{ $isSupervisedPage ? 'عدد المستخدمين الظاهرين الآن بعد التصفية' : 'يظهر هذا الرقم فقط إذا كان عمود created_by موجودًا ومستخدمًا' }}
                </div>
            </div>
        </div>

        <div class="am-users-card">
            <div class="am-users-card-head">
                <div>
                    <h2 class="am-users-card-title">{{ $pageCardTitle }}</h2>
                    <p class="am-users-card-note">{{ $pageCardNote }}</p>
                </div>

                <div class="am-users-list-count">
                    <i class="fa-solid fa-list"></i>
                    <span>{{ $totalInCurrentList }}</span>
                </div>
            </div>

            <div class="am-users-card-body">
                <form method="GET" action="{{ $currentListUrl }}" class="am-users-filters">
                    <div class="am-users-filter-field">
                        <label class="am-users-filter-label">الاسم</label>
                        <div class="am-users-input-wrap">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="search_name" placeholder="البحث بالاسم" value="{{ request('search_name') }}" class="admin-input am-users-input">
                        </div>
                    </div>

                    <div class="am-users-filter-field">
                        <label class="am-users-filter-label">الجوال</label>
                        <div class="am-users-input-wrap">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" name="search_phone" placeholder="البحث بالجوال" value="{{ request('search_phone') }}" class="admin-input am-users-input">
                        </div>
                    </div>

                    <div class="am-users-filter-field">
                        <label class="am-users-filter-label">البريد الإلكتروني</label>
                        <div class="am-users-input-wrap">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="search_email" placeholder="البحث بالإيميل" value="{{ request('search_email') }}" class="admin-input am-users-input">
                        </div>
                    </div>

                    <div class="am-users-filter-field">
                        <label class="am-users-filter-label">الدور</label>
                        <div class="am-users-input-wrap">
                            <i class="fa-solid fa-id-badge"></i>
                            <select name="search_role" class="admin-input am-users-input">
                                <option value="">اختيار الدور</option>
                                <option value="male" {{ request('search_role') == 'male' ? 'selected' : '' }}>ذكر</option>
                                <option value="female" {{ request('search_role') == 'female' ? 'selected' : '' }}>أنثى</option>
                                <option value="mediator" {{ request('search_role') == 'mediator' ? 'selected' : '' }}>وسيط</option>
                            </select>
                        </div>
                    </div>

                    <div class="am-users-filter-actions">
                        <button type="submit" class="am-users-btn am-users-btn-secondary am-users-filter-btn">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            بحث
                        </button>

                        <a href="{{ $currentListUrl }}" class="am-users-btn am-users-btn-danger am-users-filter-btn">
                            <i class="fa-solid fa-xmark"></i>
                            مسح
                        </a>
                    </div>
                </form>

                <div class="am-users-table-wrap">
                    <table class="admin-table am-users-table">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>الجوال</th>
                                <th>البريد الإلكتروني</th>
                                <th>الدور</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="am-users-name-cell">
                                        <div class="am-users-avatar">{{ mb_substr($user->name ?? 'U', 0, 1) }}</div>
                                        <div class="am-users-name-text">
                                            <div class="am-users-name">{{ $user->name ?: 'بدون اسم' }}</div>
                                            <div class="am-users-mini-id">#{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="am-users-text-chip"><i class="fa-solid fa-phone"></i>{{ $user->phone ?: '---' }}</span>
                                </td>

                                <td><span class="am-users-email">{{ $user->email ?: '---' }}</span></td>

                                <td><span class="am-users-role-badge">{{ $user->role ?: '---' }}</span></td>

                                <td>
                                    <span class="am-users-date-chip">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $user->created_at?->format('Y-m-d') ?: '---' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="am-users-action-cell">
                                        @if($editRouteName)
                                            <a href="{{ route($editRouteName, $user->id) }}" class="am-users-btn am-users-btn-secondary am-users-action-btn">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                {{ $isSupervisedPage ? 'مراجعة / تعديل' : 'تعديل' }}
                                            </a>
                                        @else
                                            <span class="am-users-no-action">لا يوجد مسار تعديل متاح</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="am-users-empty">
                                        <div class="am-users-empty-icon"><i class="fa-solid fa-inbox"></i></div>
                                        <div class="am-users-empty-title">لا يوجد مستخدمون</div>
                                        <div class="am-users-empty-text">لم يتم العثور على نتائج مطابقة في القائمة الحالية.</div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="am-users-pagination-wrap">
                    {{ $users->appends(request()->query())->links() }}
                </div>

                @if(method_exists($users,'total') && $users->total() > 0)
                    <div class="am-users-results-note">
                        عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }} من أصل {{ $users->total() }} مستخدم
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(!$isSupervisedPage)
<div id="excelImportModal" class="am-import-modal" aria-hidden="true">
    <div class="am-import-backdrop" onclick="closeExcelImportModal()"></div>

    <div class="am-import-dialog" role="dialog" aria-modal="true" aria-labelledby="amImportTitle">
        <div class="am-import-head">
            <div>
                <h3 id="amImportTitle" class="am-import-title">استيراد مستخدمين من Excel</h3>
                <p class="am-import-subtitle">اختر النوع أولًا لأن قالب الرجال يختلف عن قالب النساء، ثم ارفع الملف. سيتم التحقق من الصفوف وإظهار أي أخطاء بعد الاستيراد.</p>
            </div>

            <button type="button" class="am-import-close" onclick="closeExcelImportModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" id="amImportForm" action="{{ route('admin.account_manager.users.import', 'male') }}" enctype="multipart/form-data" class="am-import-form">
            @csrf

            <div class="am-import-grid">
                <div class="am-import-field">
                    <label class="am-import-label">نوع القالب</label>
                    <div class="am-import-type-switch" role="radiogroup" aria-label="نوع الاستيراد">
                        <label class="am-import-type-option is-active" data-role-option="male">
                            <input type="radio" name="import_role" value="male" checked>
                            <span><i class="fa-solid fa-person"></i> رجال</span>
                        </label>
                        <label class="am-import-type-option" data-role-option="female">
                            <input type="radio" name="import_role" value="female">
                            <span><i class="fa-solid fa-person-dress"></i> نساء</span>
                        </label>
                    </div>
                </div>

                <div class="am-import-dropzone-wrap">
                    <label class="am-import-label">ملف Excel</label>
                    <div id="amImportDropzone" class="am-import-dropzone" tabindex="0">
                        <input type="file" name="file" id="amImportFile" accept=".xlsx,.xls,.csv" required hidden>
                        <div class="am-import-dropzone-icon"><i class="fa-solid fa-file-arrow-up"></i></div>
                        <div class="am-import-dropzone-title">اسحب الملف هنا أو اضغط للاختيار</div>
                        <div class="am-import-dropzone-note">الامتدادات المدعومة: XLSX / XLS / CSV</div>
                        <div id="amImportFileName" class="am-import-file-name"></div>
                    </div>
                </div>
            </div>

            <div class="am-import-footer">
                <div class="am-import-footer-links">
                    <a href="{{ route('admin.account_manager.users.import.template', 'male') }}" class="am-users-btn am-users-btn-secondary">
                        <i class="fa-solid fa-download"></i>
                        تحميل قالب الرجال
                    </a>
                    <a href="{{ route('admin.account_manager.users.import.template', 'female') }}" class="am-users-btn am-users-btn-secondary">
                        <i class="fa-solid fa-download"></i>
                        تحميل قالب النساء
                    </a>
                </div>

                <div class="am-import-footer-actions">
                    <button type="button" class="am-users-btn am-users-btn-danger" onclick="closeExcelImportModal()">
                        <i class="fa-solid fa-xmark"></i>
                        إلغاء
                    </button>
                    <button type="submit" class="am-users-btn am-users-btn-primary">
                        <i class="fa-solid fa-file-import"></i>
                        رفع الملف
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<style>
.am-users-page{max-width:1320px;margin:0 auto;}
.am-users-shell{background:rgba(255,255,255,.62);border:1px solid rgba(255,255,255,.58);border-radius:28px;padding:24px;box-shadow:0 24px 70px rgba(15,23,42,.12);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px)}
.am-users-header{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;flex-wrap:wrap;margin-bottom:22px}
.am-users-hero{display:flex;align-items:flex-start;gap:16px;flex:1 1 420px}
.am-users-hero-icon{width:64px;height:64px;border-radius:20px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--brand-green),var(--accent-green));color:#fff;font-size:1.45rem;box-shadow:0 18px 36px rgba(47,94,67,.24);flex-shrink:0}
.am-users-hero-text{display:flex;flex-direction:column;gap:8px}
.am-users-eyebrow{display:inline-flex;align-items:center;gap:8px;width:max-content;padding:8px 14px;border-radius:999px;background:rgba(90,147,107,.12);color:#166534;font-size:.88rem;font-weight:900;border:1px solid rgba(90,147,107,.18)}
.am-users-title{margin:0;font-size:2rem;font-weight:950;color:#0f172a;line-height:1.15}
.am-users-subtitle{margin:0;color:#475569;font-size:1rem;font-weight:700;line-height:1.8;max-width:760px}
.am-users-actions{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end}
.am-users-btn{min-height:48px;padding:0 16px;border-radius:14px;font-size:.95rem;font-weight:900;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;border:none;cursor:pointer;white-space:nowrap;transition:transform .14s ease, box-shadow .14s ease, filter .14s ease}
.am-users-btn:hover{transform:translateY(-1px)}
.am-users-btn-primary{background:linear-gradient(135deg,var(--brand-green),var(--accent-green))!important;color:#fff!important;box-shadow:0 18px 38px rgba(47,94,67,.22)}
.am-users-btn-secondary{background:rgba(255,255,255,.88)!important;color:var(--brand-green)!important;border:1px solid rgba(90,147,107,.34)!important;box-shadow:0 12px 24px rgba(15,23,42,.08)}
.am-users-btn-danger{background:rgba(255,255,255,.88)!important;color:#b91c1c!important;border:1px solid rgba(239,68,68,.24)!important;box-shadow:0 12px 24px rgba(15,23,42,.08)}
.am-users-btn-ghost{background:rgba(15,23,42,.04)!important;color:#0f172a!important;border:1px dashed rgba(15,23,42,.14)!important}
.am-users-alert{display:flex;align-items:flex-start;gap:12px;border-radius:18px;padding:14px 16px;font-weight:800;margin-bottom:16px}
.am-users-alert-success{background:rgba(34,197,94,.10);color:#166534;border:1px solid rgba(34,197,94,.16)}
.am-users-alert-danger{background:rgba(239,68,68,.10);color:#991b1b;border:1px solid rgba(239,68,68,.16)}
.am-users-alert-icon{width:24px;height:24px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
.am-import-errors-wrap{display:flex;flex-direction:column;gap:8px}.am-import-errors-title{font-weight:900}.am-import-errors-list{margin:0;padding-inline-start:18px}
.am-users-overview-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:22px}
.am-users-overview-card{background:rgba(255,255,255,.80);border:1px solid rgba(255,255,255,.62);border-radius:22px;padding:18px;box-shadow:0 18px 44px rgba(15,23,42,.08)}
.am-users-overview-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}.am-users-overview-badge{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:rgba(90,147,107,.10);color:#166534;font-weight:900;font-size:.86rem}.am-users-overview-icon{width:46px;height:46px;border-radius:16px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--brand-green),var(--accent-green));color:#fff;box-shadow:0 16px 30px rgba(47,94,67,.22)}
.am-users-overview-value{font-size:2.2rem;font-weight:950;color:#0f172a;line-height:1}.am-users-overview-label{margin-top:8px;color:#64748b;font-size:.94rem;font-weight:800;line-height:1.7}
.am-users-card{background:rgba(255,255,255,.78);border:1px solid rgba(255,255,255,.58);border-radius:24px;box-shadow:0 20px 54px rgba(15,23,42,.10);overflow:hidden}.am-users-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:18px 20px;border-bottom:1px solid rgba(15,23,42,.08);background:linear-gradient(180deg,rgba(90,147,107,.10),rgba(90,147,107,.04))}.am-users-card-title{margin:0;color:#0f172a;font-size:1.18rem;font-weight:950}.am-users-card-note{margin:6px 0 0;color:#64748b;font-size:.93rem;font-weight:800}.am-users-list-count{display:inline-flex;align-items:center;gap:8px;min-height:42px;padding:0 14px;border-radius:999px;background:rgba(90,147,107,.10);color:#166534;border:1px solid rgba(90,147,107,.18);font-weight:900}
.am-users-card-body{padding:18px}.am-users-filters{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-bottom:18px;padding:16px;background:rgba(255,255,255,.70);border:1px solid rgba(15,23,42,.08);border-radius:20px}.am-users-filter-field{display:flex;flex-direction:column;gap:8px}.am-users-filter-label{font-size:.88rem;font-weight:900;color:#0f172a}.am-users-input-wrap{position:relative}.am-users-input-wrap i{position:absolute;top:50%;transform:translateY(-50%);right:14px;color:#64748b}.am-users-input{width:100%;min-height:46px;border-radius:14px;padding:0 42px 0 14px;background:#fff}.am-users-filter-actions{display:flex;align-items:end;gap:10px;flex-wrap:wrap}.am-users-filter-btn{min-width:120px}
.am-users-table-wrap{overflow:auto}.am-users-table{width:100%;min-width:960px;border-collapse:separate;border-spacing:0;background:transparent}.am-users-table thead th{position:sticky;top:0;z-index:1;background:rgba(248,250,252,.95);color:#0f172a;font-size:.94rem;font-weight:950;text-align:center;padding:14px 12px;border-bottom:1px solid rgba(15,23,42,.10);white-space:nowrap}.am-users-table tbody td{padding:16px 12px;text-align:center;vertical-align:middle;color:#0f172a;border-bottom:1px solid rgba(15,23,42,.06);font-weight:700;background:rgba(255,255,255,.52)}.am-users-table tbody tr:hover td{background:rgba(90,147,107,.06)}
.am-users-name-cell{display:flex;align-items:center;gap:12px}.am-users-avatar{width:42px;height:42px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--brand-green),var(--accent-green));color:#fff;font-weight:900;flex-shrink:0}.am-users-name-text{display:flex;flex-direction:column;gap:4px;align-items:flex-start}.am-users-name{font-weight:950;color:#0f172a}.am-users-mini-id{font-size:.82rem;color:#64748b;font-weight:800}.am-users-text-chip,.am-users-date-chip{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:rgba(15,23,42,.05);font-size:.9rem;font-weight:900}.am-users-email{direction:ltr;display:inline-block;max-width:260px;overflow-wrap:anywhere;color:#334155;font-weight:800}.am-users-role-badge{display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:999px;background:rgba(90,147,107,.10);color:#166534;border:1px solid rgba(90,147,107,.18);font-weight:900;font-size:.88rem}.am-users-action-cell{display:flex;justify-content:center}.am-users-action-btn{min-height:42px;padding:0 14px}.am-users-no-action{font-size:.88rem;color:#64748b;font-weight:800}.am-users-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:34px 12px}.am-users-empty-icon{width:56px;height:56px;border-radius:18px;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.05);color:#475569;font-size:1.2rem}.am-users-empty-title{font-size:1.08rem;font-weight:950;color:#0f172a}.am-users-empty-text{font-size:.93rem;color:#64748b;font-weight:800}.am-users-pagination-wrap{margin-top:18px}.am-users-results-note{margin-top:12px;color:#64748b;font-size:.92rem;font-weight:800;text-align:center}
.am-import-modal{position:fixed;inset:0;display:none;z-index:9999}.am-import-modal.show{display:block}.am-import-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}.am-import-dialog{position:relative;max-width:820px;width:min(92vw,820px);margin:5vh auto;background:#fff;border-radius:26px;box-shadow:0 28px 90px rgba(15,23,42,.26);overflow:hidden;border:1px solid rgba(255,255,255,.8)}.am-import-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:20px 22px;border-bottom:1px solid rgba(15,23,42,.08);background:linear-gradient(180deg,rgba(90,147,107,.12),rgba(90,147,107,.04))}.am-import-title{margin:0;color:#0f172a;font-size:1.15rem;font-weight:950}.am-import-subtitle{margin:8px 0 0;color:#64748b;font-weight:800;font-size:.93rem;line-height:1.7}.am-import-close{width:42px;height:42px;border:none;border-radius:14px;background:rgba(15,23,42,.05);color:#0f172a;display:flex;align-items:center;justify-content:center;cursor:pointer}.am-import-form{padding:22px}.am-import-grid{display:grid;grid-template-columns:1.05fr 1.4fr;gap:18px}.am-import-field{display:flex;flex-direction:column;gap:10px}.am-import-label{font-size:.9rem;font-weight:900;color:#0f172a}.am-import-type-switch{display:flex;gap:10px;flex-wrap:wrap}.am-import-type-option{flex:1 1 0;cursor:pointer}.am-import-type-option input{display:none}.am-import-type-option span{min-height:48px;border-radius:16px;display:flex;align-items:center;justify-content:center;gap:8px;background:rgba(15,23,42,.04);color:#0f172a;border:1px solid transparent;font-weight:900}.am-import-type-option.is-active span{background:rgba(90,147,107,.10);border-color:rgba(90,147,107,.24);color:#166534}.am-import-dropzone{border:2px dashed rgba(90,147,107,.30);border-radius:22px;padding:28px 18px;text-align:center;background:rgba(90,147,107,.04);cursor:pointer;transition:.15s}.am-import-dropzone:hover,.am-import-dropzone.is-dragover{background:rgba(90,147,107,.08);border-color:rgba(90,147,107,.46)}.am-import-dropzone-icon{width:64px;height:64px;border-radius:20px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--brand-green),var(--accent-green));color:#fff;font-size:1.35rem;box-shadow:0 18px 36px rgba(47,94,67,.22)}.am-import-dropzone-title{font-size:1rem;font-weight:950;color:#0f172a}.am-import-dropzone-note{margin-top:6px;font-size:.9rem;color:#64748b;font-weight:800}.am-import-file-name{margin-top:10px;font-size:.9rem;color:#166534;font-weight:900}.am-import-footer{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:18px;padding-top:18px;border-top:1px solid rgba(15,23,42,.08)}.am-import-footer-links,.am-import-footer-actions{display:flex;gap:10px;flex-wrap:wrap}
@media (max-width: 1100px){.am-users-overview-grid{grid-template-columns:1fr}.am-users-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.am-import-grid{grid-template-columns:1fr}}
@media (max-width: 768px){.am-users-shell{padding:16px}.am-users-title{font-size:1.5rem}.am-users-actions,.am-users-filter-actions,.am-import-footer,.am-import-footer-links,.am-import-footer-actions{width:100%}.am-users-btn,.am-users-filter-btn{width:100%}.am-users-filters{grid-template-columns:1fr}.am-users-name-cell{justify-content:center}.am-users-name-text{align-items:center}.am-import-dialog{width:min(95vw,820px);margin:3vh auto}}
</style>

@if(!$isSupervisedPage)
<script>
    function openExcelImportModal(){
        const modal = document.getElementById('excelImportModal');
        if(modal){ modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); }
    }
    function closeExcelImportModal(){
        const modal = document.getElementById('excelImportModal');
        if(modal){ modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); }
    }
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('excelImportModal');
        const fileInput = document.getElementById('amImportFile');
        const fileName = document.getElementById('amImportFileName');
        const dropzone = document.getElementById('amImportDropzone');
        const form = document.getElementById('amImportForm');
        const options = document.querySelectorAll('.am-import-type-option');
        const maleImportUrl = @json(route('admin.account_manager.users.import', 'male'));
        const femaleImportUrl = @json(route('admin.account_manager.users.import', 'female'));

        if(dropzone && fileInput){
            dropzone.addEventListener('click', () => fileInput.click());
            dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('is-dragover'); });
            dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
                if(e.dataTransfer.files.length){
                    fileInput.files = e.dataTransfer.files;
                    fileName.textContent = e.dataTransfer.files[0].name;
                }
            });
            fileInput.addEventListener('change', () => {
                fileName.textContent = fileInput.files.length ? fileInput.files[0].name : '';
            });
        }

        options.forEach(option => {
            option.addEventListener('click', () => {
                options.forEach(item => item.classList.remove('is-active'));
                option.classList.add('is-active');
                const input = option.querySelector('input');
                if(input){
                    input.checked = true;
                    if(form){
                        form.action = input.value === 'female' ? femaleImportUrl : maleImportUrl;
                    }
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
                closeExcelImportModal();
            }
        });
    });
</script>
@endif
@endsection
