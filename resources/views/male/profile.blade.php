@extends('layouts.user')
@section('title', 'ملفك الشخصي')
@section('content')

<style>
.profile-wrapper{
    background:#f6faf7;
    padding:24px 0 0 0;
    display:flex;
    gap:24px;
}
.profile-sidebar{
    background:#fff;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(90,147,107,.10);
    padding:24px 16px;
    min-width:220px;
    margin-right:24px;
    height:fit-content;
    position:sticky;
    top:80px;
    border:1px solid rgba(90,147,107,.10);
}
.profile-sidebar .sidebar-menu{
    display:flex;
    flex-direction:column;
    gap:10px;
}
.profile-sidebar .sidebar-menu a{
    display:block;
    color:#245339;
    font-weight:700;
    font-size:1rem;
    padding:12px 18px;
    border-radius:12px;
    text-decoration:none;
    transition:.2s ease;
}
.profile-sidebar .sidebar-menu a.active,
.profile-sidebar .sidebar-menu a:hover{
    background:#e5f3eb;
    color:#5A936B;
}
.profile-main-area{
    flex:1;
    background:#fff;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(90,147,107,.10);
    padding:28px;
    margin:0 24px 24px 0;
    border:1px solid rgba(90,147,107,.10);
}
.profile-hero{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:24px;
}
.profile-hero-title{
    display:flex;
    align-items:center;
    gap:14px;
}
.profile-hero-icon{
    width:56px;
    height:56px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#5A936B,#22c55e);
    color:#fff;
    font-size:1.35rem;
    box-shadow:0 14px 30px rgba(90,147,107,.22);
}
.profile-hero h1{
    color:#0f172a;
    font-size:1.55rem;
    font-weight:900;
    margin:0;
}
.profile-hero p{
    margin:6px 0 0;
    color:#64748b;
    font-size:.98rem;
    font-weight:700;
    line-height:1.7;
}
.profile-hero-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.profile-btn{
    min-height:44px;
    padding:0 18px;
    border-radius:14px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    font-size:.95rem;
    font-weight:900;
    text-decoration:none;
    border:none;
    cursor:pointer;
}
.profile-btn.primary{
    background:linear-gradient(135deg,#5A936B,#22c55e);
    color:#fff !important;
    box-shadow:0 14px 28px rgba(90,147,107,.22);
}
.profile-btn.outline{
    background:#fff;
    color:#245339 !important;
    border:1px solid rgba(90,147,107,.25);
}
.alert-success{
    background:#e5fbe6;
    color:#245339;
    border:0;
    border-radius:12px;
    padding:12px 18px;
    font-weight:800;
    margin-bottom:18px;
}
.section-card{
    background:rgba(255,255,255,.88);
    border:1px solid rgba(90,147,107,.10);
    border-radius:20px;
    box-shadow:0 10px 24px rgba(15,23,42,.05);
    overflow:hidden;
    margin-bottom:22px;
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
    margin:0;
    color:#0f172a;
    font-size:1.08rem;
    font-weight:900;
}
.section-title i{
    color:#5A936B;
}
.section-note{
    color:#64748b;
    font-size:.9rem;
    font-weight:700;
}
.progress-card{
    padding:22px;
    text-align:center;
}
.circular-progress{
    width:120px;
    height:120px;
    margin:14px auto 10px;
}
.circular-chart{display:block;margin:0 auto;max-width:100%;max-height:250px;}
.circle-bg{fill:none;stroke:#e5e7eb;stroke-width:3.8;}
.circle{fill:none;stroke-width:3.8;stroke-linecap:round;stroke:#5A936B;transition:stroke-dasharray .6s ease 0s;}
.percentage{fill:#245339;font-family:Arial,sans-serif;font-size:.5em;text-anchor:middle;font-weight:700;}
.smart-progress-grid{
    display:grid;
    gap:16px;
}
.smart-progress-top{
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
    font-size:1.15rem;
    color:#0f172a;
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

.missing-summary{
    margin-top:16px;
    padding:16px;
    border:1px solid #fbd38d;
    background:#fffaf0;
    border-radius:16px;
    text-align:right;
}
.missing-summary h4{
    margin:0 0 10px;
    color:#7c4a03;
    font-weight:900;
    font-size:1rem;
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
.progress-help{
    color:#64748b;
    font-size:.95rem;
    font-weight:700;
    line-height:1.8;
}
.cta-box{
    margin-top:16px;
    padding:22px;
    border-radius:18px;
    background:linear-gradient(135deg,#5A936B,#3f7f53);
    text-align:center;
    color:#fff;
}
.cta-box h2{
    margin:0 0 8px;
    font-size:1.25rem;
    font-weight:900;
}
.cta-box p{
    margin:0 0 16px;
    color:#ecfdf5;
    font-size:1rem;
    line-height:1.8;
    font-weight:700;
}
.cta-box a{
    background:#fff;
    color:#245339;
    padding:12px 24px;
    border-radius:12px;
    text-decoration:none;
    font-weight:900;
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.profile-form-fields{
    padding:18px;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:16px;
}
.form-group{
    display:flex;
    flex-direction:column;
}
.form-label{
    color:#245339;
    font-weight:800;
    margin-bottom:8px;
    display:block;
    text-align:right;
}
.form-control{
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:12px 14px;
    font-size:1rem;
    background:#f8fafc;
    color:#24392C;
}
.form-control:focus{
    border-color:#5A936B;
    outline:none;
}
.form-control[readonly],
.form-control[disabled]{
    background:#f8fafc;
    opacity:1;
}
.missing-badge{
    display:inline-block;
    background:#fff5f5;
    border:1px solid #fecaca;
    color:#c53030;
    padding:6px 10px;
    border-radius:10px;
    font-weight:800;
    font-size:.86rem;
    margin-top:8px;
    width:fit-content;
}
.warning-box{
    background:#fffaf0;
    border:1px solid #fbd38d;
    padding:14px 16px;
    border-radius:12px;
    margin:18px;
    color:#744210;
    line-height:1.8;
    font-weight:700;
}
.empty-state{
    text-align:center;
    padding:32px 18px;
    color:#64748b;
}
.empty-state i{
    font-size:2rem;
    color:#5A936B;
    opacity:.7;
    margin-bottom:10px;
}
.sleep-tags{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}
.sleep-tag{
    display:inline-flex;
    align-items:center;
    gap:6px;
    min-height:34px;
    padding:0 12px;
    border-radius:999px;
    background:rgba(90,147,107,.10);
    border:1px solid rgba(90,147,107,.18);
    color:#166534;
    font-size:.88rem;
    font-weight:800;
}
.delete-card{
    background:#f7fbf7;
    border:1px solid #cce4d3;
    border-radius:16px;
    padding:20px;
    margin-top:30px;
    box-shadow:0 6px 18px rgba(0,0,0,.04);
}
.delete-card h3{
    color:#c53030;
    font-weight:900;
    margin-bottom:18px;
    text-align:center;
    font-size:1.2rem;
    padding-bottom:10px;
    border-bottom:2px solid #fed7d7;
}
.delete-warning{
    background:#fff5f5;
    border:1px solid #fed7d7;
    border-radius:12px;
    padding:15px;
    margin-bottom:20px;
    color:#742a2a;
    line-height:1.8;
    font-size:.95rem;
    font-weight:700;
}
.delete-actions{
    display:flex;
    gap:12px;
    justify-content:center;
    padding-top:14px;
}
.delete-btn{
    background-color:#c53030;
    color:white;
    border:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:800;
    cursor:pointer;
}
.cancel-btn{
    background-color:#718096;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:12px;
    font-weight:800;
    cursor:pointer;
}
@media (max-width: 900px){
    .profile-wrapper{flex-direction:column;padding:14px 0 0 0;}
    .profile-sidebar{margin:0 14px;position:static;}
    .profile-main-area{margin:0 14px 20px;}
}
@media (max-width:700px){
    .profile-form-fields,.smart-progress-top{grid-template-columns:1fr;}
    .profile-main-area,.profile-sidebar{padding:14px;}
    .profile-hero-actions{width:100%;}
    .profile-hero-actions .profile-btn{width:100%;}
}
</style>

@php
    $normalizeArabicValue = function($value) {
        return mb_strtolower(trim(str_replace(['أ','إ','آ','ة','ى','ؤ','ئ'], ['ا','ا','ا','ه','ي','و','ي'], (string) $value)));
    };

    $displayAnswer = function($value) {
        if (is_array($value)) {
            return implode('، ', array_filter(array_map(fn($item) => trim((string) $item), $value), fn($item) => $item !== ''));
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return implode('، ', array_filter(array_map(fn($item) => trim((string) $item), $decoded), fn($item) => $item !== ''));
            }
        }

        return trim((string) $value);
    };

    $originAnswerRaw = $userAnswers['q_asl'] ?? null;
    $originAnswerNormalized = $normalizeArabicValue($originAnswerRaw);
    $isTribalOrigin = in_array($originAnswerNormalized, ['قبلي', 'قبيلي', 'قبلى', 'قبيلى'], true) || str_contains($originAnswerNormalized, 'قبيل');
    $displayCompletionPercent = max(0, min(100, (float) ($completionPercent ?? 0)));
    $displayQuestionnaireCompletionPercent = max(0, min(100, (float) ($questionnaireCompletionPercent ?? $displayCompletionPercent)));
    $displayProfileExtrasCompletionPercent = max(0, min(100, (float) ($profileExtrasCompletionPercent ?? 0)));
    $displayQuestionnaireFilled = (int) ($questionnaireFilled ?? 0);
    $displayQuestionnaireTotal = (int) ($questionnaireTotal ?? 0);
    $displayProfileExtrasFilled = (int) ($profileExtrasFilled ?? 0);
    $displayProfileExtrasTotal = (int) ($profileExtrasTotal ?? 0);
    $missingProfileItems = $missingProfileItems ?? [];
    $missingQuestionItems = $missingQuestionItems ?? [];
@endphp

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('male.profile') }}" class="active">الملف الشخصي</a>
            <a href="{{ route('male.profile.edit') }}">تعديل الملف الشخصي</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <div class="profile-hero">
            <div class="profile-hero-title">
                <div class="profile-hero-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h1>الملف الشخصي للذكر</h1>
                    <p>عرض منظم لبياناتك الأساسية والاستبيان ونسبة الاكتمال، مع نفس منطق الحقول المستخدم في صفحة التعديل.</p>
                </div>
            </div>

            <div class="profile-hero-actions">
                <a href="{{ route('male.profile.edit') }}" class="profile-btn primary">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>تعديل الملف الشخصي</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>نسبة إتمام الملف</span>
                </h2>
                <div class="section-note">كلما أكملت بياناتك أكثر، زادت فرص التوافق</div>
            </div>

            <div class="progress-card">
                <div class="smart-progress-grid">
                    <div class="smart-progress-top">
                        <div class="smart-progress-ring" style="--percent: {{ $displayCompletionPercent }};">
                            <span>{{ rtrim(rtrim(number_format($displayCompletionPercent, 2, '.', ''), '0'), '.') }}%</span>
                        </div>

                        <div class="smart-progress-copy">
                            <h3>نسبة اكتمال الملف الشخصي</h3>
                            <p>النسبة الكلية هنا مبنية على جزئين واضحين: الاستبيان الأساسي والبيانات الإضافية بعد التسجيل، عشان تعرف بسهولة إيه اللي مكتمل وإيه اللي لسه ناقص.</p>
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
                                <span>الحقول غير المكررة خارج الاستبيان</span>
                                <span>{{ $displayProfileExtrasFilled }} / {{ $displayProfileExtrasTotal }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="progress-help">
                        أكمل بيانات الملف الشخصي والاستبيان لتحسين فرص ظهورك في نتائج التوافق بشكل أفضل.
                    </div>

                    <div class="cta-box">
                        <h2>🚀 أكمل ملفك الشخصي</h2>
                        <p>كلما أكملت بياناتك أكثر، زادت فرصك في إيجاد الشريك المناسب.</p>
                        <a href="{{ route('male.profile.edit') }}">
                            <i class="fa-solid fa-pen"></i>
                            <span>ابدأ الآن</span>
                        </a>
                    </div>

                    @if(!empty($missingProfileItems) || !empty($missingQuestionItems))
                        <div class="missing-summary">
                            <h4>لسه ناقص تكمل الحقول دي</h4>
                            <div class="missing-summary-chips">
                                @foreach($missingProfileItems as $item)
                                    <a href="{{ route('male.profile.edit', ['only_missing' => 1]) }}#field-{{ $item['key'] }}">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                                @foreach($missingQuestionItems as $item)
                                    <a href="{{ route('male.profile.edit', ['only_missing' => 1]) }}#question-{{ $item['key'] }}">
                                        <i class="fa-solid fa-list-check"></i>
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title">
                    <i class="fa-solid fa-user"></i>
                    <span>بيانات ملف التعريف</span>
                </h2>
                <div class="section-note">يعرض فقط الحقول غير المكررة مع الاستبيان</div>
            </div>

            <div class="profile-form-fields">
                <div class="form-group">
                    <label for="phone" class="form-label">رقم الجوال</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" readonly disabled>
                </div>

                @foreach($filteredProfileFields as $field => $label)
                    @if(in_array($field, [
                        'birth_date_hijri',
                        'birth_date_gregorian',
                        'hair_color',
                        'eye_color',
                        'education_details',
                        'religion_details',
                        'origin',
                        'negotiables',
                    ], true))
                        @continue
                    @endif

                    <div class="form-group">
                        <label for="{{ $field }}" class="form-label">{{ $label }}</label>

                        @if($field === 'sleep_problems')
                            @if(!empty($sleepState['selected']))
                                <div class="sleep-tags">
                                    @foreach($sleepState['selected'] as $item)
                                        <span class="sleep-tag">
                                            <i class="fa-solid fa-moon"></i>
                                            <span>{{ $item }}</span>
                                        </span>
                                    @endforeach
                                    @if(!empty($sleepState['other']))
                                        <span class="sleep-tag">
                                            <i class="fa-solid fa-pen"></i>
                                            <span>{{ $sleepState['other'] }}</span>
                                        </span>
                                    @endif
                                </div>
                            @else
                                <input id="{{ $field }}" value="—" class="form-control" readonly disabled />
                            @endif

                        @elseif(in_array($field, ['health_details','self_description','non_negotiables','partner_preferences'], true))
                            <textarea id="{{ $field }}" rows="3" class="form-control" readonly disabled>{{ old($field, $profile->$field ?? '') }}</textarea>
                        @else
                            <input id="{{ $field }}" value="{{ old($field, $profile->$field ?? '') }}" class="form-control" readonly disabled/>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        @php
            $missingCount = 0;
            $missingKeys = [];

            foreach(($questions ?? []) as $q) {
                $ans = $userAnswers[$q->question_key] ?? null;

                if ($q->question_key == 'q_children_count' && (($userAnswers['q_marital_status'] ?? '') == 'أعزب')) {
                    continue;
                }

                if (in_array($q->question_key, ['q_asl_open', 'q_origin_region'], true)) {
                    continue;
                }

                $formattedAnswer = $displayAnswer($ans);
                if ($formattedAnswer === '') {
                    $missingCount++;
                    $missingKeys[] = $q->question_key;
                }
            }
        @endphp

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title">
                    <i class="fa-solid fa-list-check"></i>
                    <span>بيانات الاستبيان</span>
                </h2>
                <div class="section-note">الأسئلة الحالية وإجاباتك المسجلة</div>
            </div>

            @if($missingCount > 0)
                <div class="warning-box">
                    لديك <strong>{{ $missingCount }}</strong> سؤال/أسئلة غير مكتملة في الاستبيان.
                    <div style="margin-top:12px; text-align:center;">
                        <a href="{{ route('male.profile.edit', ['only_missing' => 1]) }}" class="profile-btn primary" style="display:inline-flex; text-decoration:none;">
                            إكمال البيانات الناقصة فقط
                        </a>
                    </div>
                </div>
            @endif

            <div class="profile-form-fields">
                @foreach(($questions ?? []) as $question)
                    @php
                        if (in_array($question->question_key, ['q_asl_open', 'q_origin_region'], true)) {
                            continue;
                        }

                        $answer = $userAnswers[$question->question_key] ?? null;
                        $isChildrenNotApplicable = ($question->question_key == 'q_children_count' && (($userAnswers['q_marital_status'] ?? '') == 'أعزب'));
                        $isNotApplicable = $isChildrenNotApplicable;
                        $formattedAnswer = $displayAnswer($answer);

                        if ($question->question_key === 'q_asl' && $isTribalOrigin) {
                            $tribeName = $displayAnswer($userAnswers['q_asl_open'] ?? '');
                            $originRegion = $displayAnswer($userAnswers['q_origin_region'] ?? '');

                            if ($tribeName !== '') {
                                $formattedAnswer .= ' - القبيلة: ' . $tribeName;
                            }

                            if ($originRegion !== '') {
                                $formattedAnswer .= ' - المنطقة: ' . $originRegion;
                            }
                        }

                        $isMissing = ($formattedAnswer === '');
                    @endphp

                    @if($isNotApplicable)
                        @continue
                    @endif

                    <div class="form-group">
                        <label class="form-label">{{ $question->text }}</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $isMissing ? 'غير مكتمل' : $formattedAnswer }}"
                               readonly
                               disabled />

                        @if($isMissing)
                            <span class="missing-badge">غير مكتمل</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <div style="margin-top:22px; text-align:left;">
            <a href="{{ route('male.profile.edit') }}" class="profile-btn primary">
                <i class="fa-solid fa-pen"></i>
                <span>تعديل الملف الشخصي</span>
            </a>
        </div>

        <div class="delete-card">
            <h3>🗑️ حذف الحساب</h3>

            <div class="delete-warning">
                ⚠️ <strong>تنبيه:</strong> طلب حذف الحساب يتطلب موافقة الإدارة. بعد تقديم الطلب، سيتم مراجعته من قبل المسؤول. لا يمكن التراجع عن عملية الحذف بعد الموافقة.
            </div>

            @php
                $hasPendingDeletionRequest = auth()->user()->deletionRequests()
                    ->where('status', 'pending')
                    ->exists();
            @endphp

            @if($hasPendingDeletionRequest)
                <div style="background:#e6fffa; border:1px solid #4fd1c7; padding:20px; border-radius:12px; text-align:center; color:#234e52; margin-top:10px;">
                    <p style="margin-bottom:15px; font-weight:700;">
                        لديك طلب حذف قيد الانتظار. سيتم مراجعته من قبل الإدارة قريبًا.
                    </p>
                    <form method="POST" action="{{ route('male.deletion.cancel') }}">
                        @csrf
                        <button type="submit" class="cancel-btn">إلغاء طلب الحذف</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('male.deletion.request') }}" id="deleteForm">
                    @csrf

                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reason" class="form-label">سبب طلب الحذف (مطلوب)</label>
                        <textarea
                            id="reason"
                            name="reason"
                            class="form-control"
                            style="min-height:120px; resize:vertical;"
                            placeholder="يرجى كتابة سبب طلب حذف الحساب..."
                            required
                        >{{ old('reason') }}</textarea>

                        @error('reason')
                            <small style="color:#c53030; font-size:.9rem; margin-top:6px; display:block;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="delete-actions">
                        <button type="button" onclick="confirmDeletion()" class="delete-btn">
                            تقديم طلب حذف الحساب
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </main>
</div>

<script>
function confirmDeletion() {
    if (confirm('هل أنت متأكد من رغبتك في تقديم طلب حذف الحساب؟ سيتم إرسال الطلب للإدارة للموافقة.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>

@endsection