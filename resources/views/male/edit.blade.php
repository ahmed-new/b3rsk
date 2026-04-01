@extends('layouts.user')
@section('title', 'تعديل الملف الشخصي للذكر')

@section('content')
<style>
    .profile-wrapper{
        display:flex;
        gap:24px;
        max-width:1280px;
        margin:32px auto;
        padding:0 16px;
        align-items:flex-start;
    }

    .profile-sidebar{
        width:250px;
        background:#fff;
        border-radius:20px;
        padding:20px 16px;
        box-shadow:0 10px 30px rgba(90,147,107,.10);
        border:1px solid rgba(90,147,107,.10);
        position:sticky;
        top:90px;
    }

    .sidebar-menu{
        display:flex;
        flex-direction:column;
        gap:10px;
    }

    .sidebar-menu a{
        display:block;
        padding:12px 16px;
        border-radius:12px;
        text-decoration:none;
        font-weight:800;
        color:#245339;
        background:#fff;
        border:1px solid #d6eadc;
        transition:.2s ease;
    }

    .sidebar-menu a.active,
    .sidebar-menu a:hover{
        background:#e8f4ec;
        color:#245339;
        border-color:#bcd9c5;
    }

    .profile-main-area{
        flex:1;
        background:#fff;
        border-radius:24px;
        padding:28px;
        border:1px solid rgba(90,147,107,.10);
        box-shadow:0 10px 30px rgba(90,147,107,.10);
    }

    .page-hero{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .page-hero-title{
        display:flex;
        align-items:center;
        gap:14px;
    }

    .page-hero-icon{
        width:58px;
        height:58px;
        border-radius:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg,#5A936B,#22c55e);
        color:#fff;
        font-size:1.4rem;
        box-shadow:0 16px 30px rgba(90,147,107,.22);
    }

    .page-hero h1{
        font-size:1.65rem;
        font-weight:900;
        color:#0f172a;
        margin:0;
        text-align:right;
    }

    .page-hero p{
        margin:6px 0 0;
        color:#64748b;
        font-size:.98rem;
        line-height:1.8;
        font-weight:700;
    }

    .hero-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
    }

    .ui-btn{
        min-height:46px;
        padding:0 18px;
        border-radius:14px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        text-decoration:none;
        font-size:.95rem;
        font-weight:900;
        border:none;
        cursor:pointer;
        transition:transform .12s ease, box-shadow .12s ease;
    }

    .ui-btn:hover{
        transform:translateY(-1px);
    }

    .ui-btn.primary{
        background:linear-gradient(135deg,#5A936B,#22c55e);
        color:#fff !important;
        box-shadow:0 14px 28px rgba(90,147,107,.22);
    }

    .ui-btn.outline{
        background:#fff;
        color:#245339 !important;
        border:1px solid rgba(90,147,107,.25);
        box-shadow:0 10px 20px rgba(15,23,42,.05);
    }

    .notice{
        border-radius:14px;
        padding:14px 16px;
        margin:14px 0;
        font-weight:800;
        line-height:1.8;
    }

    .notice-success{
        background:#e8f7ee;
        border:1px solid #bfe3cc;
        color:#245339;
    }

    .notice-warn{
        background:#fff7e6;
        border:1px solid #f1d3a6;
        color:#8a5b00;
    }

    .notice-info{
        background:#eef6ff;
        border:1px solid #cfe3ff;
        color:#0b4f7a;
    }

    .section-card{
        background:#fcfefd;
        border:1px solid rgba(90,147,107,.10);
        border-radius:20px;
        box-shadow:0 10px 24px rgba(15,23,42,.05);
        overflow:hidden;
        margin-top:18px;
    }

    .section-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        padding:16px 18px;
        border-bottom:1px solid rgba(15,23,42,.06);
        background:linear-gradient(180deg,rgba(90,147,107,.10),rgba(90,147,107,.04));
    }

    .section-title{
        display:flex;
        align-items:center;
        gap:10px;
        font-size:1.08rem;
        font-weight:900;
        color:#0f172a;
        margin:0;
        text-align:right;
    }

    .section-title i{
        color:#5A936B;
    }

    .section-note{
        color:#64748b;
        font-size:.9rem;
        font-weight:700;
    }

    .card-body{
        padding:18px;
    }

    .form-grid{
        display:grid;
        grid-template-columns:repeat(2, minmax(0,1fr));
        gap:16px;
    }

    .field-card{
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:16px;
        padding:14px;
        box-shadow:0 8px 20px rgba(15,23,42,.04);
    }

    .field-card.full-span{
        grid-column:1 / -1;
    }

    .form-group{
        margin:0;
    }

    .form-group label{
        display:block;
        text-align:right;
        font-weight:900;
        color:#245339;
        margin-bottom:8px;
        line-height:1.7;
    }

    .form-control{
        width:100%;
        border:1px solid #dbe6de;
        border-radius:12px;
        padding:12px 14px;
        font-size:1rem;
        background:#f8fbf9;
        color:#24392C;
        font-weight:700;
        transition:border-color .12s ease, box-shadow .12s ease;
    }

    .form-control:focus{
        border-color:#5A936B;
        outline:none;
        box-shadow:0 0 0 4px rgba(90,147,107,.10);
        background:#fff;
    }

    textarea.form-control{
        min-height:120px;
        resize:vertical;
    }

    .text-danger{
        color:#d82e2e;
        font-weight:700;
        text-align:right;
        margin-top:6px;
    }

    .hint{
        margin-top:8px;
        color:#64748b;
        font-size:.87rem;
        font-weight:700;
        line-height:1.8;
    }

    .options-wrap{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
    }

    .opt-item{
        display:inline-flex;
        align-items:center;
        justify-content:flex-end;
        gap:10px;
        background:#fff;
        border:1px solid #d6eadc;
        border-radius:999px;
        padding:10px 14px;
        min-height:42px;
        cursor:pointer;
        transition:.15s ease;
    }

    .opt-item:hover{
        background:#f3faf5;
        border-color:#bcd9c5;
    }

    .opt-item label{
        margin:0;
        font-weight:800;
        color:#245339;
        cursor:pointer;
    }

    .opt-item input{
        width:18px;
        height:18px;
        accent-color:#5A936B;
        cursor:pointer;
    }


    .missing-summary{
        background:#fffaf0;
        border:1px solid #fbd38d;
        border-radius:16px;
        padding:16px;
        margin-top:16px;
    }

    .missing-summary h4{
        margin:0 0 10px;
        color:#7c4a03;
        font-size:1rem;
        font-weight:900;
    }

    .missing-summary-chips{
        display:flex;
        flex-wrap:wrap;
        gap:8px;
    }

    .missing-summary-chips a{
        display:inline-flex;
        align-items:center;
        gap:6px;
        min-height:36px;
        padding:0 12px;
        border-radius:999px;
        text-decoration:none;
        background:#fff;
        border:1px solid #f6d28b;
        color:#8a5b00;
        font-weight:800;
        font-size:.88rem;
    }

    .field-card.is-missing,
    .question-card.is-missing{
        border-color:#fecaca;
        box-shadow:0 10px 22px rgba(220,38,38,.08);
    }

    .field-anchor{
        scroll-margin-top:110px;
    }

    .missing-chip{
        display:inline-flex;
        align-items:center;
        gap:6px;
        background:#fff5f5;
        border:1px solid #fecaca;
        color:#c53030;
        padding:6px 10px;
        border-radius:999px;
        font-weight:800;
        font-size:.85rem;
        margin-top:10px;
        width:fit-content;
    }

    .questionnaire-grid{
        display:grid;
        grid-template-columns:repeat(2, minmax(0,1fr));
        gap:16px;
    }

    .question-card{
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:16px;
        padding:14px;
        box-shadow:0 8px 20px rgba(15,23,42,.04);
    }

    .question-card.full-span{
        grid-column:1 / -1;
    }

    .question-card.hidden-rule{
        display:none;
    }

    .smart-progress{
        display:grid;
        gap:14px;
    }

    .smart-progress-overview{
        display:grid;
        grid-template-columns:180px 1fr;
        gap:18px;
        align-items:center;
    }

    .smart-progress-ring{
        width:140px;
        height:140px;
        margin:auto;
        position:relative;
        border-radius:50%;
        background:conic-gradient(#5A936B calc(var(--percent) * 1%), #e7efe9 0);
        display:flex;
        align-items:center;
        justify-content:center;
        box-shadow:inset 0 0 0 10px rgba(90,147,107,.08);
    }

    .smart-progress-ring::before{
        content:'';
        width:94px;
        height:94px;
        border-radius:50%;
        background:#fff;
        border:1px solid rgba(90,147,107,.10);
        box-shadow:0 8px 18px rgba(15,23,42,.05);
    }

    .smart-progress-ring span{
        position:absolute;
        font-size:1.35rem;
        font-weight:900;
        color:#245339;
    }

    .smart-progress-copy h3{
        margin:0 0 8px;
        color:#0f172a;
        font-size:1.15rem;
        font-weight:900;
    }

    .smart-progress-copy p{
        margin:0;
        color:#64748b;
        line-height:1.9;
        font-weight:700;
    }

    .smart-progress-bars{
        display:grid;
        gap:12px;
    }

    .progress-row{
        background:#fff;
        border:1px solid rgba(15,23,42,.08);
        border-radius:16px;
        padding:12px 14px;
        box-shadow:0 8px 20px rgba(15,23,42,.04);
    }

    .progress-row-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        margin-bottom:10px;
        color:#245339;
        font-weight:900;
    }

    .progress-track{
        width:100%;
        height:10px;
        border-radius:999px;
        background:#eaf2ec;
        overflow:hidden;
    }

    .progress-fill{
        height:100%;
        border-radius:999px;
        background:linear-gradient(135deg,#5A936B,#22c55e);
        width:0;
    }

    .progress-meta{
        margin-top:8px;
        color:#64748b;
        font-size:.88rem;
        font-weight:700;
        display:flex;
        justify-content:space-between;
        gap:10px;
        flex-wrap:wrap;
    }

    .field-actions{
        margin-top:22px;
        display:flex;
        gap:10px;
        justify-content:flex-end;
        flex-wrap:wrap;
    }

    @media (max-width: 980px){
        .profile-wrapper{
            flex-direction:column;
        }

        .profile-sidebar{
            width:100%;
            position:static;
        }
    }

    @media (max-width: 720px){
        .profile-main-area,
        .profile-sidebar{
            padding:16px;
        }

        .form-grid,
        .questionnaire-grid,
        .smart-progress-overview{
            grid-template-columns:1fr;
        }

        .hero-actions{
            width:100%;
        }

        .hero-actions .ui-btn,
        .field-actions .ui-btn{
            width:100%;
        }
    }
</style>

@php
    $isMissing = function($field) use ($missingProfileFields) {
        return in_array($field, $missingProfileFields ?? []);
    };

    $displayCompletionPercent = max(0, min(100, (float) ($completionPercent ?? 0)));
    $displayQuestionnaireCompletionPercent = max(0, min(100, (float) ($questionnaireCompletionPercent ?? $displayCompletionPercent)));
    $displayProfileExtrasCompletionPercent = max(0, min(100, (float) ($profileExtrasCompletionPercent ?? 0)));
    $displayQuestionnaireFilled = (int) ($questionnaireFilled ?? 0);
    $displayQuestionnaireTotal = (int) ($questionnaireTotal ?? 0);
    $displayProfileExtrasFilled = (int) ($profileExtrasFilled ?? 0);
    $displayProfileExtrasTotal = (int) ($profileExtrasTotal ?? 0);

    $sleepOptions = ['لا يوجد', 'الشخير', 'المشي أثناء النوم', 'الكلام أثناء النوم', 'غير ذلك'];
    $parentsOptions = [
        'كلا الوالدين على قيد الحياة (أطال الله أعمارهم)',
        'أحد الوالدين متوفى (رحمه الله)',
        'كلا الوالدين متوفيان (رحمهم الله)',
    ];

    $sleepSelected = $sleepState['selected'] ?? [];
    $sleepOther = old('sleep_other', $sleepState['other'] ?? '');

    $missingProfileItems = $missingProfileItems ?? [];
    $missingQuestionItems = $missingQuestionItems ?? [];
    $normalizeRegion = function($v) {
        return preg_replace('/^منطقة\s+/u', '', trim((string) $v));
    };

    $displayQuestions = collect($questions ?? []);
    $decodeStoredAnswer = function($value) {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }
        return $value;
    };

    $isBirthDateQuestion = function($question) {
        $key = $question->question_key ?? '';
        $text = (string) ($question->text ?? '');

        return in_array($key, ['q_birth_date', 'q_birth_date_gregorian', 'q_dob'], true)
            || (mb_strpos($text, 'تاريخ') !== false && mb_strpos($text, 'الميلاد') !== false);
    };
@endphp

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('male.profile') }}">الملف الشخصي</a>
            <a href="{{ route('male.profile.edit') }}" class="active">تعديل الملف الشخصي</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <div class="page-hero">
            <div class="page-hero-title">
                <div class="page-hero-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h1>تعديل الملف الشخصي</h1>
                    <p>تم توحيد ترتيب الحقول وتجربة التعديل لتطابق منطق الأدمن، مع تحديث مشاكل النوم وحالة الوالدين وتاريخ الميلاد داخل الاستبيان.</p>
                </div>
            </div>

            <div class="hero-actions">
                <a href="{{ route('male.profile') }}" class="ui-btn outline">
                    <i class="fa-solid fa-arrow-right"></i>
                    <span>الرجوع للملف الشخصي</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if($onlyMissing && empty($missingProfileFields) && empty($missingQuestionKeys))
            <div class="notice notice-info">
                لا توجد بيانات ناقصة حاليًا ✅
            </div>
        @elseif($onlyMissing && empty($missingProfileFields) && !empty($missingQuestionKeys))
            <div class="notice notice-warn">
                لا توجد بيانات ناقصة في ملف التعريف، لكن يوجد بيانات ناقصة في الاستبيان.
                <div style="margin-top:10px; text-align:left;">
                    <a class="ui-btn primary" href="{{ route('questionnaire.start', ['only_missing' => 1]) }}">استكمال الاستبيان</a>
                </div>
            </div>
        @elseif($onlyMissing && !empty($missingProfileFields))
            <div class="notice notice-warn">
                أنت الآن في وضع <strong>تعديل البيانات الناقصة فقط</strong>، وسيتم عرض الحقول غير المكتملة فقط.
            </div>
        @endif

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>نسبة اكتمال الملف</span>
                </h2>
                <div class="section-note">النسبة الكلية تشمل الاستبيان + البيانات الإضافية</div>
            </div>

            <div class="card-body">
                <div class="smart-progress">
                    <div class="smart-progress-overview">
                        <div class="smart-progress-ring" style="--percent: {{ $displayCompletionPercent }};">
                            <span>{{ rtrim(rtrim(number_format($displayCompletionPercent, 2, '.', ''), '0'), '.') }}%</span>
                        </div>

                        <div class="smart-progress-copy">
                            <h3>نسبة اكتمال الملف الشخصي</h3>
                            <p>النسبة الكلية تعتمد على قسمين: الاستبيان الأساسي + البيانات الإضافية بعد التسجيل، عشان المستخدم يعرف فورًا إيه المكتمل وإيه اللي لسه ناقص.</p>
                        </div>
                    </div>

                    <div class="smart-progress-bars">
                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>إجمالي اكتمال الملف</span>
                                <span>{{ rtrim(rtrim(number_format($displayCompletionPercent, 2, '.', ''), '0'), '.') }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $displayCompletionPercent }}%;"></div>
                            </div>
                            <div class="progress-meta">
                                <span>الاستبيان + البيانات الإضافية</span>
                                <span>{{ $displayQuestionnaireFilled + $displayProfileExtrasFilled }} / {{ $displayQuestionnaireTotal + $displayProfileExtrasTotal }}</span>
                            </div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال الاستبيان</span>
                                <span>{{ rtrim(rtrim(number_format($displayQuestionnaireCompletionPercent, 2, '.', ''), '0'), '.') }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $displayQuestionnaireCompletionPercent }}%;"></div>
                            </div>
                            <div class="progress-meta">
                                <span>الأسئلة الأساسية المطلوبة</span>
                                <span>{{ $displayQuestionnaireFilled }} / {{ $displayQuestionnaireTotal }}</span>
                            </div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال البيانات الإضافية بعد التسجيل</span>
                                <span>{{ rtrim(rtrim(number_format($displayProfileExtrasCompletionPercent, 2, '.', ''), '0'), '.') }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $displayProfileExtrasCompletionPercent }}%;"></div>
                            </div>
                            <div class="progress-meta">
                                <span>هذا الجزء اختياري لكنه يدخل في اكتمال الملف النهائي.</span>
                                <span>{{ $displayProfileExtrasFilled }} / {{ $displayProfileExtrasTotal }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if(!empty($missingProfileItems) || !empty($missingQuestionItems))
            <section class="missing-summary">
                <h4>الحقول الناقصة التي تحتاج إكمال</h4>
                <div class="missing-summary-chips">
                    @foreach($missingProfileItems as $item)
                        <a href="#field-{{ $item['key'] }}">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                    @foreach($missingQuestionItems as $item)
                        <a href="#question-{{ $item['key'] }}">
                            <i class="fa-solid fa-list-check"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <form method="POST" action="{{ route('male.profile.update') }}" id="maleProfileEditForm">
            @csrf
            @method('PUT')

            @if(!$onlyMissing || !empty($missingProfileFields))
                <section class="section-card">
                    <div class="section-head">
                        <h2 class="section-title">
                            <i class="fa-solid fa-id-card"></i>
                            <span>بيانات الملف الشخصي</span>
                        </h2>
                        <div class="section-note">يعرض فقط الحقول الفعلية المطلوبة أعلى الصفحة</div>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">
                            @if(!$onlyMissing || $isMissing('phone'))
                                <div id="field-phone" class="field-card field-anchor {{ $isMissing('phone') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>رقم الهاتف</label>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                        @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('phone'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('full_name'))
                                <div id="field-full_name" class="field-card field-anchor {{ $isMissing('full_name') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>الاسم الكامل</label>
                                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', optional($profile)->full_name) }}">
                                        @error('full_name') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('full_name'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('hair_type'))
                                <div id="field-hair_type" class="field-card field-anchor {{ $isMissing('hair_type') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>طبيعة الشعر</label>
                                        <input type="text" name="hair_type" class="form-control" value="{{ old('hair_type', optional($profile)->hair_type) }}">
                                        @error('hair_type') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('hair_type'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('health_details'))
                                <div id="field-health_details" class="field-card full-span field-anchor {{ $isMissing('health_details') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>الحالة الصحية بالتفصيل</label>
                                        <textarea name="health_details" class="form-control" rows="4">{{ old('health_details', optional($profile)->health_details) }}</textarea>
                                        @error('health_details') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('health_details'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('sleep_problems'))
                                <div id="field-sleep_problems" class="field-card full-span field-anchor {{ $isMissing('sleep_problems') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>هل لديك مشاكل بالنوم؟</label>

                                        <div class="options-wrap" id="sleepOptionsWrap">
                                            @foreach($sleepOptions as $opt)
                                                <div class="opt-item">
                                                    <label for="sleep_{{ $loop->index }}">{{ $opt }}</label>
                                                    <input
                                                        id="sleep_{{ $loop->index }}"
                                                        type="checkbox"
                                                        name="sleep_problems[]"
                                                        value="{{ $opt }}"
                                                        {{ in_array($opt, $sleepSelected) ? 'checked' : '' }}
                                                        data-sleep-option="1"
                                                    >
                                                </div>
                                            @endforeach
                                        </div>

                                        <input
                                            type="text"
                                            name="sleep_other"
                                            id="sleep_other_wrap"
                                            class="form-control"
                                            placeholder="اكتب المشكلة..."
                                            value="{{ $sleepOther }}"
                                            style="margin-top:12px; display:none;"
                                        >

                                        <div class="hint">
                                            إذا اخترت "لا يوجد" فلن يمكن اختيار أي خيار آخر، وإذا اخترت "غير ذلك" سيظهر حقل كتابة.
                                        </div>

                                        @error('sleep_problems') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('sleep_problems'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('parents_status'))
                                <div id="field-parents_status" class="field-card field-anchor {{ $isMissing('parents_status') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>حالة الوالدين</label>
                                        <select name="parents_status" class="form-control">
                                            <option value="">اختر</option>
                                            @foreach($parentsOptions as $opt)
                                                <option value="{{ $opt }}" {{ old('parents_status', optional($profile)->parents_status) == $opt ? 'selected' : '' }}>
                                                    {{ $opt }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parents_status') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('parents_status'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('personal_view'))
                                <div id="field-personal_view" class="field-card field-anchor {{ $isMissing('personal_view') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>كيف تصف نفسك</label>
                                        <input type="text" name="personal_view" class="form-control" value="{{ old('personal_view', optional($profile)->personal_view) }}">
                                        @error('personal_view') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('personal_view'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('self_description'))
                                <div id="field-self_description" class="field-card full-span field-anchor {{ $isMissing('self_description') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>عن نفسك</label>
                                        <textarea name="self_description" class="form-control" rows="4">{{ old('self_description', optional($profile)->self_description) }}</textarea>
                                        @error('self_description') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('self_description'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('non_negotiables'))
                                <div id="field-non_negotiables" class="field-card full-span field-anchor {{ $isMissing('non_negotiables') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>أمور غير قابلة للتنازل في الشريك</label>
                                        <textarea name="non_negotiables" class="form-control" rows="4">{{ old('non_negotiables', optional($profile)->non_negotiables) }}</textarea>
                                        @error('non_negotiables') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('non_negotiables'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(!$onlyMissing || $isMissing('partner_preferences'))
                                <div id="field-partner_preferences" class="field-card full-span field-anchor {{ $isMissing('partner_preferences') ? 'is-missing' : '' }}">
                                    <div class="form-group">
                                        <label>ما تبحث عنه في الزوجة</label>
                                        <textarea name="partner_preferences" class="form-control" rows="4">{{ old('partner_preferences', optional($profile)->partner_preferences) }}</textarea>
                                        @error('partner_preferences') <div class="text-danger">{{ $message }}</div> @enderror
                                        @if($onlyMissing && $isMissing('partner_preferences'))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            @if(($questions ?? collect())->count())
                <section class="section-card">
                    <div class="section-head">
                        <h2 class="section-title">
                            <i class="fa-solid fa-list-check"></i>
                            <span>الاستبيان</span>
                        </h2>
                        <div class="section-note">يمكنك تعديل وإكمال أي سؤال ظاهر، بما في ذلك الأسئلة الجديدة التي تُضاف لاحقًا.</div>
                    </div>

                    <div class="card-body">
                        <div class="questionnaire-grid">
                            @foreach($displayQuestions as $question)
                                @php
                                    $key = $question->question_key;
                                    $rawValue = old('survey_answers.'.$key, $userAnswers[$key] ?? '');
                                    $value = $decodeStoredAnswer($rawValue);
                                    $options = is_array($question->options ?? null) ? $question->options : [];
                                    $fullSpan = mb_strlen((string)$question->text) > 55 || ($question->input_type === 'textarea');
                                @endphp

                                <div id="question-{{ $key }}" class="question-card {{ $fullSpan ? 'full-span' : '' }} {{ in_array($key, $missingQuestionKeys ?? []) ? 'is-missing' : '' }} field-anchor"
                                     data-question-card="{{ $key }}"
                                     @if($key === 'q_children_count') data-conditional="children" @endif
                                     @if(in_array($key, ['q_origin_region','q_asl_open'])) data-conditional="tribal" @endif>
                                    <div class="form-group">
                                        <label>{{ $question->text }}</label>

                                        @if(in_array($question->input_type, ['radio','select']) && count($options))
                                            @if($question->input_type === 'select')
                                                <select class="form-control" name="survey_answers[{{ $key }}]" data-question-key="{{ $key }}">
                                                    <option value="">اختر</option>
                                                    @foreach($options as $opt)
                                                        @php
                                                            $isSelected = $key === 'q_origin_region'
                                                                ? $normalizeRegion($value) === $normalizeRegion($opt)
                                                                : (string) $value === (string) $opt;
                                                        @endphp
                                                        <option value="{{ $opt }}" {{ $isSelected ? 'selected' : '' }}>{{ $opt }}</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <div class="options-wrap">
                                                    @foreach($options as $opt)
                                                        <div class="opt-item">
                                                            <label for="q_{{ $key }}_{{ $loop->index }}">{{ $opt }}</label>
                                                            <input id="q_{{ $key }}_{{ $loop->index }}" type="radio" name="survey_answers[{{ $key }}]" value="{{ $opt }}" {{ (string)$value === (string)$opt ? 'checked' : '' }} data-question-key="{{ $key }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @elseif($question->input_type === 'checkbox' && count($options))
                                            @php $selectedValues = is_array($value) ? $value : []; @endphp
                                            <div class="options-wrap" data-checkbox-group="{{ $key }}">
                                                @foreach($options as $opt)
                                                    <div class="opt-item">
                                                        <label for="q_{{ $key }}_{{ $loop->index }}">{{ $opt }}</label>
                                                        <input id="q_{{ $key }}_{{ $loop->index }}" type="checkbox" name="survey_answers[{{ $key }}][]" value="{{ $opt }}" {{ in_array($opt, $selectedValues, true) ? 'checked' : '' }} data-question-key="{{ $key }}" @if(in_array($opt,['سليم','سليمة'],true)) data-salim="1" @endif>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif($question->input_type === 'textarea')
                                            <textarea class="form-control" rows="4" name="survey_answers[{{ $key }}]">{{ is_array($value) ? '' : $value }}</textarea>
                                        @elseif($isBirthDateQuestion($question))
                                            <input type="date" class="form-control" name="survey_answers[{{ $key }}]" value="{{ is_array($value) ? '' : $value }}">
                                        @else
                                            <input type="text" class="form-control" name="survey_answers[{{ $key }}]" value="{{ is_array($value) ? '' : $value }}">
                                        @endif

                                        @if($question->question_key === 'q_asl_open')
                                            <div class="hint">هذا الحقل يظهر فقط عند اختيار الأصل: قبلي/قبيلي.</div>
                                        @elseif($question->question_key === 'q_origin_region')
                                            <div class="hint">هذا الحقل يظهر فقط عند اختيار الأصل: قبلي/قبيلي.</div>
                                        @elseif($question->question_key === 'q_children_count')
                                            <div class="hint">هذا الحقل يظهر فقط إذا كانت الحالة الاجتماعية ليست أعزب/عزباء.</div>
                                        @endif

                                        @if(in_array($key, $missingQuestionKeys ?? []))
                                            <span class="missing-chip">حقل ناقص</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <div class="field-actions">
                <a href="{{ route('male.profile') }}" class="ui-btn outline">إلغاء</a>
                <button type="submit" class="ui-btn primary">حفظ التعديلات</button>
            </div>
        </form>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = Array.from(document.querySelectorAll('input[data-sleep-option="1"]'));
    const noneOption = checkboxes.find(cb => cb.value === 'لا يوجد');
    const otherOption = checkboxes.find(cb => cb.value === 'غير ذلك');
    const otherInput = document.getElementById('sleep_other_wrap');

    function updateSleepState() {
        const noneChecked = !!(noneOption && noneOption.checked);

        checkboxes.forEach(cb => {
            if (cb !== noneOption) {
                cb.disabled = noneChecked;
                if (noneChecked) cb.checked = false;
            }
        });

        if (otherInput && otherOption) {
            otherInput.style.display = otherOption.checked ? '' : 'none';
            if (!otherOption.checked) {
                otherInput.value = '';
            }
        }
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            if (this !== noneOption && this.checked && noneOption) {
                noneOption.checked = false;
            }
            updateSleepState();
        });
    });

    function normalizeArabic(v) {
        return (v || '').toString().trim().replace(/\s+/g, ' ').replace(/أ|إ|آ/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي').replace(/ؤ/g, 'و').replace(/ئ/g, 'ي').toLowerCase();
    }

    function selectedValue(name) {
        const checked = document.querySelector('input[name="' + name + '"]:checked');
        if (checked) return checked.value;
        const select = document.querySelector('select[name="' + name + '"]');
        return select ? select.value : '';
    }

    function toggleConditionalQuestions() {
        const marital = normalizeArabic(selectedValue('survey_answers[q_marital_status]'));
        const origin = normalizeArabic(selectedValue('survey_answers[q_asl]'));
        const isSingle = ['اعزب', 'عزباء', 'غير متزوج', 'غير متزوجه', 'single'].includes(marital);
        const isTribal = ['قبلي', 'قبيلي', 'قبلى', 'قبيلى'].includes(origin);

        document.querySelectorAll('[data-conditional="children"]').forEach(el => {
            el.style.display = isSingle ? 'none' : '';
            if (isSingle) {
                el.querySelectorAll('input,select,textarea').forEach(inp => {
                    if (inp.type === 'checkbox' || inp.type === 'radio') inp.checked = false;
                    else inp.value = '';
                });
            }
        });

        document.querySelectorAll('[data-conditional="tribal"]').forEach(el => {
            el.style.display = isTribal ? '' : 'none';
            if (!isTribal) {
                el.querySelectorAll('input,select,textarea').forEach(inp => {
                    if (inp.type === 'checkbox' || inp.type === 'radio') inp.checked = false;
                    else inp.value = '';
                });
            }
        });
    }

    document.querySelectorAll('[data-question-key="q_marital_status"], [data-question-key="q_asl"]').forEach(el => {
        el.addEventListener('change', toggleConditionalQuestions);
    });

    document.querySelectorAll('[data-checkbox-group]').forEach(group => {
        const boxes = Array.from(group.querySelectorAll('input[type="checkbox"]'));
        const salim = boxes.find(cb => cb.dataset.salim === '1');
        if (!salim) return;
        boxes.forEach(cb => cb.addEventListener('change', function () {
            if (this.dataset.salim === '1' && this.checked) {
                boxes.forEach(x => { if (x !== this) x.checked = false; });
            } else if (this.checked) {
                salim.checked = false;
            }
        }));
    });

    updateSleepState();
    toggleConditionalQuestions();
});
</script>

@endsection