@extends('layouts.admin')

@section('title', 'تفاصيل الملف للمستخدم')

@section('content')
<style>
    .user-show-page{
        max-width: 1240px;
        margin: 0 auto;
    }

    .user-show-shell{
        background: rgba(255,255,255,.64);
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 24px;
        box-shadow: 0 24px 70px rgba(15,23,42,.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 22px;
    }

    .user-show-header{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:20px;
    }

    .user-show-title-wrap{
        display:flex;
        align-items:center;
        gap:14px;
    }

    .user-show-title-icon{
        width:58px;
        height:58px;
        border-radius:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
        color:#fff;
        font-size:1.45rem;
        box-shadow: 0 18px 36px rgba(47,94,67,.24);
        flex-shrink:0;
    }

    .user-show-title{
        margin:0;
        color:#0f172a;
        font-size:1.7rem;
        font-weight:950;
        line-height:1.2;
    }

    .user-show-subtitle{
        margin:6px 0 0;
        color:#64748b;
        font-size:.98rem;
        font-weight:700;
        line-height:1.6;
    }

    .user-show-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:center;
    }

    .user-show-btn{
        min-height:46px;
        padding:0 16px;
        border-radius:14px;
        font-size:.95rem;
        font-weight:900;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        text-decoration:none;
        white-space:nowrap;
        transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
        cursor:pointer;
        border:none;
    }

    .user-show-btn:hover{
        transform: translateY(-1px);
    }

    .user-show-btn.primary{
        background: linear-gradient(135deg, var(--brand-green), var(--accent-green)) !important;
        color:#fff !important;
        box-shadow: 0 16px 36px rgba(47,94,67,.22);
    }

    .user-show-btn.outline{
        background: rgba(255,255,255,.85) !important;
        color: var(--brand-green) !important;
        border: 1px solid rgba(90,147,107,.35) !important;
        box-shadow: 0 14px 28px rgba(15,23,42,.08);
    }

    .user-show-btn.danger-soft{
        background: rgba(239,68,68,.10) !important;
        color:#b91c1c !important;
        border:1px solid rgba(239,68,68,.18) !important;
        box-shadow: 0 12px 24px rgba(239,68,68,.08);
    }

    .user-meta-grid{
        display:grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap:16px;
        margin-bottom:24px;
    }

    .meta-card{
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 20px;
        box-shadow: 0 20px 48px rgba(15,23,42,.10);
        overflow:hidden;
        min-height: 132px;
    }

    .meta-card-body{
        padding:18px;
        display:flex;
        flex-direction:column;
        gap:10px;
        justify-content:center;
        height:100%;
    }

    .meta-label{
        color:#64748b;
        font-size:.9rem;
        font-weight:900;
    }

    .meta-value{
        color:#0f172a;
        font-size:1rem;
        font-weight:950;
        line-height:1.7;
        word-break:break-word;
    }

    .meta-value.ltr{
        direction:ltr;
        unicode-bidi:isolate;
        text-align:left;
        font-variant-numeric: tabular-nums;
    }

    .role-pill,
    .status-pill{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:7px 12px;
        border-radius:999px;
        font-weight:900;
        font-size:.9rem;
        white-space:nowrap;
        background: rgba(90,147,107,.10);
        border:1px solid rgba(90,147,107,.18);
        color:#166534;
        width: fit-content;
    }

    .status-pill.gray{
        background: rgba(148,163,184,.12);
        border-color: rgba(148,163,184,.18);
        color:#475569;
    }

    .section-card{
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(255,255,255,.55);
        border-radius: 22px;
        box-shadow: 0 20px 48px rgba(15,23,42,.10);
        overflow:hidden;
        margin-bottom:24px;
    }

    .section-head{
        padding: 16px 18px;
        border-bottom:1px solid rgba(15,23,42,.08);
        background: linear-gradient(180deg, rgba(90,147,107,.10), rgba(90,147,107,.04));
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
    }

    .section-title{
        display:flex;
        align-items:center;
        gap:10px;
        color:#0f172a;
        font-size:1.08rem;
        font-weight:950;
        margin:0;
    }

    .section-title i{
        color: var(--brand-green);
    }

    .section-note{
        color:#64748b;
        font-size:.9rem;
        font-weight:700;
    }

    .profile-grid{
        padding:18px;
        display:grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap:14px;
    }

    .profile-item{
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:16px;
        box-shadow: 0 10px 24px rgba(15,23,42,.06);
        padding:14px;
    }

    .profile-item-label{
        color:#64748b;
        font-size:.88rem;
        font-weight:900;
        margin-bottom:6px;
        line-height:1.6;
    }

    .profile-item-value{
        color:#0f172a;
        font-size:.96rem;
        font-weight:850;
        line-height:1.8;
        word-break:break-word;
    }

    .table-wrap{
        overflow:auto;
        padding:18px;
    }

    .admin-data-table{
        width:100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 0;
        background: transparent;
    }

    .admin-data-table thead th{
        position: sticky;
        top: 0;
        z-index: 1;
        background: rgba(248,250,252,.94);
        color:#0f172a;
        font-size:.95rem;
        font-weight:950;
        text-align:center;
        padding:14px 12px;
        border-bottom:1px solid rgba(15,23,42,.10);
        white-space:nowrap;
    }

    .admin-data-table tbody td{
        padding:16px 12px;
        text-align:center;
        vertical-align:middle;
        color:#0f172a;
        border-bottom:1px solid rgba(15,23,42,.06);
        font-weight:700;
        background: rgba(255,255,255,.50);
    }

    .admin-data-table tbody tr:hover td{
        background: rgba(90,147,107,.06);
    }

    .table-cell-ltr{
        direction:ltr;
        unicode-bidi:isolate;
        text-align:center;
        font-variant-numeric: tabular-nums;
    }

    .compatibility-score{
        display:inline-flex;
        align-items:center;
        gap:8px;
        min-height:38px;
        padding:0 14px;
        border-radius:999px;
        background: rgba(34,197,94,.10);
        border:1px solid rgba(34,197,94,.20);
        color:#166534;
        font-size:.92rem;
        font-weight:950;
        white-space:nowrap;
    }

    .collapse-button{
        cursor:pointer;
        min-height:40px;
        padding:0 14px;
        border-radius:12px;
        background: rgba(255,255,255,.85);
        color: var(--brand-green);
        border: 1px solid rgba(90,147,107,.35);
        box-shadow: 0 10px 20px rgba(15,23,42,.06);
        font-weight:900;
        font-size:.9rem;
    }

    .collapsible-content{
        max-height:0;
        overflow:hidden;
        transition:max-height .3s ease-out;
        text-align:right;
    }

    .collapsible-inner{
        margin-top:10px;
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:14px;
        padding:12px 14px;
    }

    .collapsible-inner ul{
        margin:0;
        padding-right:18px;
    }

    .collapsible-inner li{
        color:#334155;
        line-height:1.8;
        margin-bottom:6px;
        font-weight:800;
    }

    .notes-wrap{
        padding:18px;
        display:grid;
        gap:14px;
    }

    .notes-title-inline{
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .notes-count{
        background: rgba(90,147,107,.10);
        color:#166534;
        padding:3px 10px;
        border-radius:999px;
        font-size:.88rem;
        font-weight:900;
        border:1px solid rgba(90,147,107,.18);
    }

    .note-item{
        background:#fff;
        border-radius:16px;
        padding:16px;
        border:1px solid rgba(15,23,42,.08);
        box-shadow: 0 10px 24px rgba(15,23,42,.06);
    }

    .note-item.blocked{
        border-right:4px solid #dc2626;
        background: rgba(254,242,242,.88);
    }

    .note-header{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:12px;
        margin-bottom:10px;
        flex-wrap:wrap;
    }

    .note-author{
        display:flex;
        align-items:flex-start;
        gap:10px;
    }

    .note-author-icon{
        color:#5b8f6c;
        font-size:1.2rem;
        margin-top:2px;
    }

    .note-author-name{
        font-weight:900;
        color:#0f172a;
        margin:0 0 3px;
    }

    .note-meta{
        font-size:.85rem;
        color:#64748b;
        line-height:1.6;
    }

    .note-content{
        color:#334155;
        line-height:1.8;
        white-space:pre-wrap;
        font-weight:700;
    }

    .block-badge{
        background:#dc2626;
        color:white;
        padding:3px 8px;
        border-radius:6px;
        font-size:.78rem;
        display:inline-flex;
        align-items:center;
        gap:6px;
        font-weight:900;
        margin-bottom:6px;
    }

    .empty-state{
        text-align:center;
        padding:40px 20px;
        color:#64748b;
    }

    .empty-state i{
        font-size:2.3rem;
        margin-bottom:14px;
        opacity:.6;
        color: var(--brand-green);
    }

    .empty-state p{
        margin:0;
        font-size:.98rem;
        font-weight:800;
    }

    @media (max-width: 1100px){
        .user-meta-grid,
        .profile-grid{
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px){
        .user-show-shell{
            padding:16px;
            border-radius:20px;
        }

        .user-show-title{
            font-size:1.42rem;
        }

        .user-show-title-wrap{
            width:100%;
        }

        .user-show-actions{
            width:100%;
        }

        .user-show-actions .user-show-btn{
            width:100%;
        }

        .user-meta-grid,
        .profile-grid{
            grid-template-columns: 1fr;
        }

        .section-head,
        .table-wrap,
        .notes-wrap{
            padding:14px;
        }

        .admin-data-table{
            min-width: 660px;
        }
    }
</style>

@php
    $displayName = $user->full_name ?? $user->name;

    $roleMap = [
        'male' => 'عريس',
        'female' => 'عروسة',
        'mediator' => 'وسيط',
        'admin' => 'مشرف',
        'super_admin' => 'سوبر أدمن',
        'account_manager' => 'مدير حساب',
    ];

    $roleIcons = [
        'male' => 'fa-solid fa-person',
        'female' => 'fa-solid fa-person-dress',
        'mediator' => 'fa-solid fa-handshake',
        'admin' => 'fa-solid fa-user-shield',
        'super_admin' => 'fa-solid fa-crown',
        'account_manager' => 'fa-solid fa-user-tie',
    ];

    $displayRole = $roleMap[$user->role] ?? $user->role;
    $roleIcon = $roleIcons[$user->role] ?? 'fa-solid fa-user';

    $notes = $user->notes()->with('creator:id,name,email')->orderBy('created_at', 'desc')->get();
@endphp

<div class="user-show-page">
    <div class="user-show-shell">
        <div class="user-show-header">
            <div class="user-show-title-wrap">
                <div class="user-show-title-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>

                <div>
                    <h1 class="user-show-title">تفاصيل الملف: {{ $displayName }}</h1>
                    <p class="user-show-subtitle">
                        عرض كامل للبيانات الأساسية والملف الشخصي والاستبيان والملاحظات ونتائج التوافق
                    </p>
                </div>
            </div>

            <div class="user-show-actions">
                <a href="{{ route('admin.account.supervised.users') }}" class="user-show-btn outline">
                    <i class="fa-solid fa-arrow-right"></i>
                    <span>رجوع للقائمة</span>
                </a>
            </div>
        </div>

        <div class="user-meta-grid">
            <div class="meta-card">
                <div class="meta-card-body">
                    <div class="meta-label">البريد الإلكتروني</div>
                    <div class="meta-value ltr">{{ $user->email ?: '—' }}</div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-card-body">
                    <div class="meta-label">رقم الهاتف</div>
                    <div class="meta-value ltr">{{ $user->phone ?: '—' }}</div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-card-body">
                    <div class="meta-label">الدور</div>
                    <div class="role-pill">
                        <i class="{{ $roleIcon }}"></i>
                        {{ $displayRole }}
                    </div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-card-body">
                    <div class="meta-label">تاريخ الإنشاء</div>
                    <div class="meta-value">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '—' }}</div>
                </div>
            </div>

            <div class="meta-card">
                <div class="meta-card-body">
                    <div class="meta-label">الإشراف بواسطة وسيط</div>
                    <div class="status-pill {{ $user->mediator_id ? '' : 'gray' }}">
                        <i class="fa-solid {{ $user->mediator_id ? 'fa-circle-check' : 'fa-circle-minus' }}"></i>
                        {{ $user->mediator_id ? 'نعم' : 'لا' }}
                    </div>
                </div>
            </div>
        </div>

        @if($user->role !== 'mediator')
            <section class="section-card">
                <div class="section-head">
                    <h2 class="section-title">
                        <i class="fa-solid fa-user"></i>
                        <span>الملف الشخصي</span>
                    </h2>

                    <div class="section-note">عرض منظم لبيانات البروفايل الحالية</div>
                </div>

                @if(!empty($profileData) && count($profileData))
                    <div class="profile-grid">
                        @foreach($profileData as $label => $value)
                            <div class="profile-item">
                                <div class="profile-item-label">{{ $label }}</div>
                                <div class="profile-item-value">{{ $value ?: '—' }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-id-badge"></i>
                        <p>لا توجد بيانات ملف شخصي حالياً</p>
                    </div>
                @endif
            </section>

            <section class="section-card">
                <div class="section-head">
                    <h2 class="section-title">
                        <i class="fa-solid fa-list-check"></i>
                        <span>الأسئلة الاستبيانية والإجابات</span>
                    </h2>

                    <div class="section-note">عرض الإجابات المسجلة للمستخدم</div>
                </div>

                @if(!empty($activeQuestions) && count($activeQuestions))
                    <div class="table-wrap">
                        <table class="admin-data-table" aria-label="Questionnaire Answers">
                            <thead>
                                <tr>
                                    <th>السؤال</th>
                                    <th>الإجابة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeQuestions ?? [] as $question)
                                    <tr>
                                        <td>{{ $question->text }}</td>
                                        <td>{{ $userAnswers[$question->question_key] ?? 'لم يتم الإجابة' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-clipboard-question"></i>
                        <p>لا توجد أسئلة استبيان مفعلة حالياً</p>
                    </div>
                @endif
            </section>
        @endif

        @if($user->role == 'male' || $user->role == 'female')
            <section class="section-card">
                <div class="section-head">
                    <h2 class="section-title">
                        <i class="fa-solid fa-heart-circle-check"></i>
                        <span>نتائج التوافق</span>
                    </h2>

                    <div class="section-note">المستخدمون الأكثر توافقًا مع هذا الملف</div>
                </div>

                <div class="table-wrap">
                    <table class="admin-data-table" aria-label="Compatibility results">
                        <thead>
                            <tr>
                                <th>اسم المتوافق</th>
                                <th>رقم الجوال</th>
                                <th>البريد الإلكتروني</th>
                                <th>درجة التوافق</th>
                                <th>التفاصيل</th>
                                <th>إخفاء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compatibleUsers ?? [] as $compatibleUser)
                                <tr id="compatible-user-{{ $compatibleUser->id }}">
                                    <td>{{ $compatibleUser->profile->full_name ?? $compatibleUser->name }}</td>
                                    <td class="table-cell-ltr">{{ $compatibleUser->phone ?: '—' }}</td>
                                    <td class="table-cell-ltr">{{ $compatibleUser->email ?: '—' }}</td>
                                    <td>
                                        <span class="compatibility-score">
                                            <i class="fa-solid fa-percent"></i>
                                            {{ $compatibilityPercentages[$compatibleUser->id] ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="collapse-button" type="button" onclick="toggleCollapse('unmatched-{{ $compatibleUser->id }}')">
                                            عرض / إخفاء
                                        </button>

                                        <div id="unmatched-{{ $compatibleUser->id }}" class="collapsible-content">
                                            <div class="collapsible-inner">
                                                @if(!empty($compatibilityDetails[$compatibleUser->id]['unmatched']))
                                                    <ul>
                                                        @foreach($compatibilityDetails[$compatibleUser->id]['unmatched'] ?? [] as $unmatched)
                                                            <li>{{ $unmatched }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <div class="empty-state" style="padding:16px 0 4px;">
                                                        <p>لا توجد تفاصيل إضافية</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="user-show-btn danger-soft" type="button" onclick="hideCompatibleUser({{ $compatibleUser->id }})">
                                            <i class="fa-solid fa-eye-slash"></i>
                                            <span>إخفاء</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center; font-weight:900; color:#64748b;">
                                        لا توجد نتائج توافق.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="section-card">
            <div class="section-head">
                <div class="notes-title-inline">
                    <h2 class="section-title" style="margin:0;">
                        <i class="fas fa-sticky-note"></i>
                        <span>ملاحظات المستخدم</span>
                    </h2>
                    <span class="notes-count">{{ $notes->count() }}</span>
                </div>

                <div class="section-note">آخر الملاحظات المضافة على هذا المستخدم</div>
            </div>

            <div id="notesList" class="notes-wrap">
                @if($notes->count() > 0)
                    @foreach($notes as $note)
                        <div class="note-item {{ $note->is_blocked ? 'blocked' : '' }}" id="note-{{ $note->id }}">
                            <div class="note-header">
                                <div>
                                    @if($note->is_blocked)
                                        <span class="block-badge">
                                            <i class="fas fa-ban"></i>
                                            محظور
                                        </span>
                                    @endif

                                    <div class="note-author">
                                        <i class="fas fa-user-circle note-author-icon"></i>
                                        <div>
                                            <p class="note-author-name">
                                                {{ $note->creator->name ?? 'مشرف' }}
                                            </p>

                                            @if($note->creator && $note->creator->email)
                                                <div class="note-meta">{{ $note->creator->email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="note-meta">
                                    <i class="fas fa-clock"></i>
                                    {{ $note->created_at->diffForHumans() }}
                                    ({{ $note->created_at->format('Y-m-d H:i') }})
                                </div>
                            </div>

                            <div class="note-content">
                                {{ $note->note }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="fas fa-sticky-note"></i>
                        <p>لا توجد ملاحظات لهذا المستخدم</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

<script>
function toggleCollapse(id) {
    var content = document.getElementById(id);
    if (!content) return;

    if (content.style.maxHeight) {
        content.style.maxHeight = null;
    } else {
        content.style.maxHeight = content.scrollHeight + "px";
    }
}

function hideCompatibleUser(userId) {
    fetch(`/admin/account_manager/hide-compatible-user/${userId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`compatible-user-${userId}`);
            if (row) row.style.display = 'none';
        } else {
            alert('حدث خطأ، يرجى المحاولة لاحقاً');
        }
    })
    .catch(() => {
        alert('حدث خطأ، يرجى المحاولة لاحقاً');
    });
}
</script>
@endsection