@extends('layouts.user')
@section('title', 'الاستبيان')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif !important;
    background:#f6f8f6;
}

.survey-step-page{
    min-height:100vh;
    background:#f6f8f6;
}

.survey-hero-bg{
    position:relative;
    background:#5A936B;
    min-height:300px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    overflow:hidden;
}

.survey-hero-content{
    z-index:2;
    position:relative;
    color:#fff;
    text-align:center;
    max-width:760px;
    padding:38px 18px 34px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}

.survey-hero-logo{
    background:#fff;
    border-radius:24px;
    margin-bottom:14px;
    width:84px;
    height:84px;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 3px 22px rgba(90,147,107,0.12);
}

.survey-hero-logo img{
    width:58px;
    height:58px;
    object-fit:contain;
}

.survey-hero-title{
    font-size:2rem;
    font-weight:800;
    color:#fff;
    margin:0 0 10px 0;
}

.survey-hero-desc{
    font-size:1rem;
    color:#eef8f0;
    margin:0;
    font-weight:500;
    line-height:1.9;
}

.survey-wave{
    position:absolute;
    bottom:-2px;
    left:0;
    right:0;
    width:100%;
    height:54px;
    z-index:1;
}

.survey-section-main{
    background:#fff;
    border-radius:28px;
    box-shadow:0 16px 40px rgba(2,27,10,0.08);
    max-width:940px;
    margin:-10px auto 36px auto;
    padding:26px 24px 20px;
    position:relative;
    z-index:2;
    border:1px solid #edf2ee;
}

.survey-progress-top{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom:14px;
}

.survey-progress-chip{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#eef7ef;
    color:#245339;
    border:1px solid #d6e7d8;
    border-radius:999px;
    padding:8px 14px;
    font-size:.95rem;
    font-weight:800;
}

.survey-progress-percent{
    color:#5e7264;
    font-size:.94rem;
    font-weight:700;
}

.survey-progress-track{
    width:100%;
    height:10px;
    background:#ecf1ed;
    border-radius:999px;
    overflow:hidden;
    margin-bottom:24px;
    border:1px solid #e0e8e2;
}

.survey-progress-fill{
    height:100%;
    background:linear-gradient(90deg,#5A936B,#377d5a);
    border-radius:999px;
    transition:width .2s ease;
}

.question-wrap{
    max-width:760px;
    margin:0 auto;
}

.question-title{
    font-size:2rem;
    color:#1f3f2e;
    font-weight:800;
    margin-bottom:14px;
    text-align:right;
    line-height:1.7;
}

.required-star{
    color:#d13d3d;
    margin-right:5px;
}

.question-desc{
    font-size:.98rem;
    line-height:1.8;
    color:#5f7263;
    margin-bottom:1.15rem;
    text-align:right;
}

.options-list{
    display:flex;
    flex-direction:column;
    gap:14px;
    margin-top:8px;
}

.custom-choice{
    background-color:#fff;
    color:#5A936B;
    border:2px solid #5A936B;
    border-radius:32px;
    font-size:1.05rem;
    padding:17px 22px;
    font-weight:600;
    transition:background .18s, box-shadow .18s, border-color .18s, color .18s;
    text-align:right;
    cursor:pointer;
    margin:0;
    box-shadow:0 1px 8px rgba(90,147,107,0.06);
    outline:none;
    width:100%;
    display:flex;
    justify-content:flex-start;
    align-items:center;
    gap:10px;
}

.custom-choice.selected,
.custom-choice:focus,
.custom-choice:hover{
    background-color:#47884b;
    border-color:#245339;
    box-shadow:0 2px 12px rgba(80,125,87,0.08);
    color:#fff;
}

.custom-choice input[type="radio"],
.custom-choice input[type="checkbox"]{
    display:none;
}

.survey-text-input,
.survey-dropdown-input,
.survey-textarea{
    width:100%;
    max-width:100%;
    border:2px solid #dbe6dd;
    border-radius:22px;
    padding:16px 18px;
    font-size:1rem;
    background:#fff;
    color:#245339;
    outline:none;
    transition:border-color .18s, box-shadow .18s;
    box-sizing:border-box;
}

.survey-text-input:focus,
.survey-dropdown-input:focus,
.survey-textarea:focus{
    border-color:#5A936B;
    box-shadow:0 0 0 4px rgba(90,147,107,0.10);
}

.survey-text-input,
.survey-dropdown-input{
    min-height:58px;
}

.survey-textarea{
    min-height:160px;
    resize:vertical;
    line-height:1.8;
}

.other-input-wrap{
    margin:10px 0 2px 0;
}

.helper-note{
    text-align:right;
    margin-bottom:10px;
    color:#62796a;
    font-size:.95rem;
    font-weight:600;
}

.error-box{
    margin-top:22px;
    text-align:right;
}

.error-box ul{
    color:#a12424;
    background:#ffeaea;
    border:1px solid #eecece;
    border-radius:13px;
    padding:13px 18px;
    list-style:none;
    margin:0;
}

.survey-nav-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    flex-wrap:wrap;
    margin-top:24px;
    padding-top:16px;
    border-top:1px solid #edf2ed;
}

.survey-nav-note{
    color:#708271;
    font-size:.93rem;
    font-weight:600;
    text-align:right;
    flex:1 1 240px;
}

.survey-nav-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.survey-nav-btn{
    border:none;
    border-radius:14px;
    padding:11px 26px;
    cursor:pointer;
    font-size:1rem;
    font-weight:700;
    transition:.18s;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

.survey-nav-btn.primary{
    background:#377d5a;
    color:#fff;
}

.survey-nav-btn.primary:hover{
    background:#2f6e4f;
}

.survey-nav-btn.secondary{
    background:#edf1f3;
    color:#385868;
}

.survey-nav-btn.secondary:hover{
    background:#e2e8eb;
}

.survey-nav-btn.ghost{
    background:#fff;
    color:#377d5a;
    border:2px solid #5A936B;
}

.survey-nav-btn.ghost:hover{
    background:#f5fbf6;
}

.conditional-extra-box{
    margin-top:14px;
    padding:16px;
    border:1px solid #dfeadf;
    background:#f8fcf8;
    border-radius:22px;
}

.conditional-extra-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}

@media (max-width:768px){
    .survey-hero-content{
        padding:28px 14px 30px;
    }

    .survey-hero-logo{
        width:60px;
        height:60px;
        border-radius:18px;
    }

    .survey-hero-logo img{
        width:40px;
        height:40px;
    }

    .survey-hero-title{
        font-size:1.45rem;
    }

    .survey-wave{
        height:30px;
    }

    .survey-section-main{
        margin:-8px 10px 22px;
        padding:18px 14px 16px;
        border-radius:18px;
    }

    .question-title{
        font-size:1.3rem;
    }

    .options-list{
        gap:11px;
    }

    .custom-choice{
        font-size:1rem;
        padding:14px 14px;
    }

    .survey-progress-top,
    .survey-nav-row{
        flex-direction:column;
        align-items:stretch;
    }

    .survey-nav-actions{
        width:100%;
        flex-direction:column;
    }

    .survey-nav-btn{
        width:100%;
    }

    .conditional-extra-grid{
        grid-template-columns:1fr;
    }
}
</style>

@php
    $isRequired = (bool) ($question->is_required ?? true);

    if (is_array($question->options ?? null)) {
        $options = $question->options;
    } elseif (is_string($question->options ?? null)) {
        $decoded = json_decode($question->options, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            if (count($decoded) === 1 && is_string($decoded[0] ?? null)) {
                $decodedTwice = json_decode($decoded[0], true);
                $options = (json_last_error() === JSON_ERROR_NONE && is_array($decodedTwice)) ? $decodedTwice : $decoded;
            } else {
                $options = $decoded;
            }
        } else {
            $options = [];
        }
    } else {
        $options = [];
    }

    $otherLabels = ['غير ذلك', 'غير ذالك', 'Other', 'أخرى', 'اخرى'];
    $dropdownKeys = ['q_height', 'q_weight', 'q_city', 'q_children_count', 'q_region', 'q_origin_region'];

    $prefilledAnswer = old('answer', $savedAnswer ?? null);
    $prefilledOpenAnswer = old('open_answer', $savedOpenAnswer ?? '');
    $prefilledOriginRegion = old('origin_region', $savedOriginRegion ?? '');
    $prefilledHealthDiseases = old('health_disease', $savedHealthDiseases ?? []);

    if (!is_array($prefilledHealthDiseases)) {
        $prefilledHealthDiseases = [$prefilledHealthDiseases];
    }

    if (is_array($prefilledAnswer)) {
        $oldAnswers = $prefilledAnswer;
        $oldAnswerScalar = null;
    } else {
        $oldAnswers = $prefilledAnswer !== null && $prefilledAnswer !== '' ? [$prefilledAnswer] : [];
        $oldAnswerScalar = $prefilledAnswer;
    }

    $hasOtherOption = count(array_intersect($options, $otherLabels)) > 0;
    $otherSelected = count(array_intersect($oldAnswers, $otherLabels)) > 0;

    $questionKey = $question->question_key ?? '';
    $isOriginQuestion = in_array($questionKey, ['q_asl', 'q_origin', 'origin', 'asal'], true);
    $isMultiSelect = $question->input_type === 'checkbox';

    $tribalLabels = ['قبلي', 'قبيلي', 'قبلى', 'قبيلى'];
    $isTribalSelected = false;
    if (is_array($prefilledAnswer)) {
        foreach ($prefilledAnswer as $value) {
            if (in_array((string) $value, $tribalLabels, true)) {
                $isTribalSelected = true;
                break;
            }
        }
    } else {
        $isTribalSelected = in_array((string) $oldAnswerScalar, $tribalLabels, true);
    }

    $tribalRegions = !empty($originRegionOptions ?? []) ? array_values($originRegionOptions) : [
        'الرياض',
        'مكة المكرمة',
        'المدينة المنورة',
        'القصيم',
        'الشرقية',
        'عسير',
        'تبوك',
        'حائل',
        'الحدود الشمالية',
        'جازان',
        'نجران',
        'الباحة',
        'الجوف',
    ];

    $healthDiseases = property_exists($question, 'health_diseases') ? ($question->health_diseases ?: []) : [];
    if (is_string($healthDiseases)) {
        $decodedDiseases = json_decode($healthDiseases, true);
        $healthDiseases = is_array($decodedDiseases) ? $decodedDiseases : [];
    }
@endphp

<div class="survey-step-page">
    <div class="survey-hero-bg">
        <div class="survey-hero-content">
            <div class="survey-hero-logo">
                <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار منصة بعرسك" />
            </div>
            <div class="survey-hero-title">الاستبيان الشخصي</div>
            <div class="survey-hero-desc">
                أجب بدقة وصدق، حتى نقدم لك تجربة تناسبك بشكل أفضل داخل المنصة.
            </div>
        </div>

        <svg class="survey-wave" viewBox="0 0 1440 48" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 14C211.5 54 498.5 38 900 14C1301.5 -10 1354.5 47.5 1440 33V48H0V14Z" fill="#f6f8f6"/>
        </svg>
    </div>

    <div class="survey-section-main">
        <div class="survey-progress-top">
            <span class="survey-progress-chip">الخطوة {{ $currentStepNumber ?? (($stepIndex ?? 0) + 1) }} من {{ $totalSteps ?? 1 }}</span>
            <span class="survey-progress-percent">{{ $progressPercent ?? 0 }}% مكتمل</span>
        </div>

        <div class="survey-progress-track">
            <div class="survey-progress-fill" style="width: {{ $progressPercent ?? 0 }}%;"></div>
        </div>

        <div class="question-wrap">
            <div class="question-title">
                {{ $question->text }}
                @if($isRequired)
                    <span class="required-star">*</span>
                @endif
            </div>

            @if($question->description)
                <div class="question-desc">{{ $question->description }}</div>
            @endif

            <form id="stepForm" method="POST" action="{{ route('questionnaire.postStep', ['id' => $question->id]) }}">
                @csrf

                @if(!empty($onlyMissing))
                    <input type="hidden" name="only_missing" value="1">
                @endif

                @if(in_array($question->question_key, $dropdownKeys, true) && count($options) > 0)
                    <div style="margin-bottom: 18px;">
                        <select
                            name="answer"
                            id="dropdownSelect"
                            class="survey-dropdown-input"
                            data-answer-control="1"
                            {{ $isRequired ? 'required' : '' }}
                        >
                            <option value="">اختر من القائمة</option>
                            @foreach($options as $option)
                                <option value="{{ $option }}" {{ (string) $oldAnswerScalar === (string) $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if($hasOtherOption)
                        <div
                            id="dropdown-other-wrap"
                            class="other-input-wrap"
                            data-other-wrap
                            data-other-for="dropdown"
                            style="display:{{ $otherSelected ? 'block' : 'none' }};"
                        >
                            <input
                                type="text"
                                name="open_answer"
                                class="survey-text-input"
                                placeholder="يرجى تحديد الخيار"
                                value="{{ $prefilledOpenAnswer }}"
                                autocomplete="off"
                                {{ $otherSelected ? 'required' : '' }}
                            >
                        </div>
                    @endif

                @elseif($question->input_type === 'textarea')
                    <textarea
                        name="answer"
                        class="survey-textarea"
                        {{ $isRequired ? 'required' : '' }}
                        placeholder="اكتب إجابتك هنا"
                    >{{ is_array($prefilledAnswer) ? '' : ($prefilledAnswer ?? '') }}</textarea>

                @elseif($question->input_type === 'checkbox' && count($options) > 0)
                    <div class="options-list">
                        @if($isMultiSelect)
                            <div class="helper-note">يمكنك اختيار أكثر من خيار</div>
                        @endif

                        @foreach($options as $index => $option)
                            @php
                                $checkboxId = 'checkbox_option_' . $question->id . '_' . $index;
                                $isChecked = in_array($option, $oldAnswers, true);
                                $isOtherOption = in_array($option, $otherLabels, true);
                                $isSalimOption = in_array($option, ['سليم', 'سليمة'], true);
                            @endphp

                            <label class="custom-choice{{ $isChecked ? ' selected' : '' }}" for="{{ $checkboxId }}" tabindex="0" data-choice-card>
                                <input
                                    id="{{ $checkboxId }}"
                                    type="checkbox"
                                    name="answer[]"
                                    value="{{ $option }}"
                                    {{ $isChecked ? 'checked' : '' }}
                                    data-answer-control="1"
                                    data-multi-select="1"
                                    data-is-required="{{ $isRequired ? '1' : '0' }}"
                                    @if($isSalimOption) data-salim="1" @endif
                                >
                                <span>{{ $option }}</span>
                            </label>

                            @if($isOtherOption)
                                <div
                                    class="other-input-wrap"
                                    data-other-wrap
                                    data-other-for="{{ $option }}"
                                    style="display:{{ $isChecked ? 'block' : 'none' }};"
                                >
                                    <input
                                        type="text"
                                        name="open_answer"
                                        class="survey-text-input"
                                        placeholder="يرجى تحديد الحالة"
                                        value="{{ $prefilledOpenAnswer }}"
                                        autocomplete="off"
                                        {{ $isChecked ? 'required' : '' }}
                                    >
                                </div>
                            @endif
                        @endforeach
                    </div>

                @elseif(in_array($question->input_type, ['select', 'radio'], true) && count($options) > 0)
                    <div class="options-list">
                        @foreach($options as $index => $option)
                            @php
                                $radioId = 'radio_option_' . $question->id . '_' . $index;
                                $isChecked = (string) $oldAnswerScalar === (string) $option;
                                $isOtherOption = in_array($option, $otherLabels, true);
                                $isTribalOption = in_array($option, $tribalLabels, true);
                            @endphp

                            <label class="custom-choice{{ $isChecked ? ' selected' : '' }}" for="{{ $radioId }}" tabindex="0" data-choice-card>
                                <input
                                    id="{{ $radioId }}"
                                    type="radio"
                                    name="answer"
                                    value="{{ $option }}"
                                    data-answer-control="1"
                                    {{ $isRequired ? 'required' : '' }}
                                    {{ $isChecked ? 'checked' : '' }}
                                >
                                <span>{{ $option }}</span>
                            </label>

                            @if($isOtherOption)
                                <div
                                    class="other-input-wrap"
                                    data-other-wrap
                                    data-other-for="{{ $option }}"
                                    style="display:{{ $isChecked ? 'block' : 'none' }};"
                                >
                                    <input
                                        type="text"
                                        name="open_answer"
                                        class="survey-text-input"
                                        placeholder="حدد {{ $question->text }}"
                                        value="{{ $prefilledOpenAnswer }}"
                                        autocomplete="off"
                                        {{ $isChecked ? 'required' : '' }}
                                    >
                                </div>
                            @endif

                            @if($isOriginQuestion && $isTribalOption)
                                <div
                                    id="origin-extra-wrap"
                                    class="conditional-extra-box"
                                    style="display: {{ $isChecked ? 'block' : 'none' }};"
                                >
                                    <div class="helper-note">إذا اخترت قبلي، اختر المنطقة واكتب اسم القبيلة</div>

                                    <div class="conditional-extra-grid">
                                        <div>
                                            <select
                                                name="origin_region"
                                                id="originRegionSelect"
                                                class="survey-dropdown-input"
                                                {{ $isChecked ? 'required' : '' }}
                                            >
                                                <option value="">اختر المنطقة</option>
                                                @foreach($tribalRegions as $region)
                                                    <option value="{{ $region }}" {{ (string) $prefilledOriginRegion === (string) $region ? 'selected' : '' }}>
                                                        {{ $region }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <input
                                                type="text"
                                                name="open_answer"
                                                id="originTribeNameInput"
                                                class="survey-text-input"
                                                placeholder="اكتب اسم القبيلة"
                                                value="{{ $prefilledOpenAnswer }}"
                                                autocomplete="off"
                                                {{ $isChecked ? 'required' : '' }}
                                            >
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                @elseif(in_array($question->input_type, ['number','text','date','password','email','tel'], true))
                    <input
                        id="textInput"
                        type="{{ $question->input_type }}"
                        name="answer"
                        class="survey-text-input"
                        value="{{ is_array($prefilledAnswer) ? '' : ($prefilledAnswer ?? '') }}"
                        @if($question->input_type === 'date') max="{{ date('Y-m-d') }}" @endif
                        {{ $isRequired ? 'required' : '' }}
                        autocomplete="off"
                    />

                @else
                    <div style="padding:20px; background:#fef5e7; border-radius:12px; color:#856404; text-align:center;">
                        <strong>لا توجد خيارات متاحة لهذا السؤال</strong>
                    </div>
                @endif

                <div class="survey-nav-row">
                    <div class="survey-nav-note">
                        يمكنك الرجوع وتعديل إجاباتك في أي وقت أثناء الاستبيان
                    </div>

                    <div class="survey-nav-actions">
                        @if($hasPrevious ?? false)
                            <button type="submit" name="nav" value="prev" class="survey-nav-btn secondary" formnovalidate>
                                السابق
                            </button>
                        @else
                            <a href="{{ route('questionnaire.showTypeSelection') }}" class="survey-nav-btn ghost">
                                تغيير النوع
                            </a>
                        @endif

                        <button type="submit" name="nav" value="next" class="survey-nav-btn primary">
                            التالي
                        </button>
                    </div>
                </div>
            </form>

            @if($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li style="margin-bottom:6px;">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('stepForm');
    if (!form) return;

    const otherLabels = ['غير ذلك', 'غير ذالك', 'Other', 'أخرى', 'اخرى'];
    const tribalLabels = ['قبلي', 'قبيلي', 'قبلى', 'قبيلى'];

    function getSelectedAnswerValue() {
        const radio = form.querySelector('input[type="radio"][name="answer"]:checked');
        if (radio) return radio.value;

        const dropdown = form.querySelector('#dropdownSelect');
        if (dropdown) return dropdown.value || '';

        return '';
    }

    function getCheckedAnswerValues() {
        return Array.from(form.querySelectorAll('input[type="checkbox"][name="answer[]"]:checked')).map(input => input.value);
    }

    function syncSelectedState() {
        form.querySelectorAll('[data-choice-card]').forEach(card => {
            const input = card.querySelector('input');
            if (!input) return;
            card.classList.toggle('selected', !!input.checked);
        });
    }

    function syncOtherInputs() {
        const selectedScalar = getSelectedAnswerValue();
        const checkedValues = getCheckedAnswerValues();
        const dropdown = form.querySelector('#dropdownSelect');

        form.querySelectorAll('[data-other-wrap]').forEach(wrap => {
            const matchValue = wrap.getAttribute('data-other-for');
            const input = wrap.querySelector('input[name="open_answer"]');

            let shouldShow = false;

            if (matchValue === 'dropdown') {
                shouldShow = dropdown ? otherLabels.includes(dropdown.value) : false;
            } else if (checkedValues.length) {
                shouldShow = checkedValues.includes(matchValue);
            } else {
                shouldShow = selectedScalar === matchValue;
            }

            const originWrap = document.getElementById('origin-extra-wrap');
            if (originWrap && originWrap.style.display !== 'none' && input && input.id === 'originTribeNameInput') {
                shouldShow = false;
            }

            wrap.style.display = shouldShow ? 'block' : 'none';

            if (input) {
                input.required = shouldShow;
                if (!shouldShow) {
                    input.value = '';
                }
            }
        });
    }

    function syncSalimRule() {
        const answerChecks = Array.from(form.querySelectorAll('input[type="checkbox"][name="answer[]"]'));
        if (!answerChecks.length) return;

        const salim = answerChecks.find(input => input.dataset.salim === '1');
        if (!salim) return;

        if (salim.checked) {
            answerChecks.forEach(input => {
                if (input !== salim) {
                    input.checked = false;
                }
            });
        } else {
            const anyOtherChecked = answerChecks.some(input => input !== salim && input.checked);
            if (anyOtherChecked) {
                salim.checked = false;
            }
        }
    }

    function syncOriginConditional() {
        const originWrap = document.getElementById('origin-extra-wrap');
        if (!originWrap) return;

        const selectedValue = getSelectedAnswerValue();
        const shouldShow = tribalLabels.includes(selectedValue);

        originWrap.style.display = shouldShow ? 'block' : 'none';

        const regionSelect = document.getElementById('originRegionSelect');
        const tribeInput = document.getElementById('originTribeNameInput');

        if (regionSelect) {
            regionSelect.required = shouldShow;
            if (!shouldShow) {
                regionSelect.value = '';
            }
        }

        if (tribeInput) {
            tribeInput.required = shouldShow;
            if (!shouldShow) {
                tribeInput.value = '';
            }
        }
    }

    function runAllSync() {
        syncSalimRule();
        syncSelectedState();
        syncOtherInputs();
        syncOriginConditional();
    }

    form.querySelectorAll('[data-choice-card]').forEach(card => {
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const input = card.querySelector('input');
                if (input) {
                    input.click();
                }
            }
        });
    });

    form.addEventListener('change', function (e) {
        const target = e.target;

        if (target.matches('input[type="checkbox"][name="answer[]"]')) {
            if (target.dataset.salim === '1' && target.checked) {
                form.querySelectorAll('input[type="checkbox"][name="answer[]"]').forEach(input => {
                    if (input !== target) {
                        input.checked = false;
                    }
                });
            } else {
                const salim = form.querySelector('input[type="checkbox"][name="answer[]"][data-salim="1"]');
                if (salim && target.checked) {
                    salim.checked = false;
                }
            }
        }

        runAllSync();
    });

    form.addEventListener('submit', function (e) {
        const submitter = e.submitter;

        if (submitter && submitter.value === 'prev') {
            return;
        }

        const checkboxInputs = Array.from(form.querySelectorAll('input[type="checkbox"][name="answer[]"]'));
        if (checkboxInputs.length) {
            const isRequired = checkboxInputs.some(input => input.dataset.isRequired === '1');
            if (isRequired) {
                const hasChecked = checkboxInputs.some(input => input.checked);
                if (!hasChecked) {
                    e.preventDefault();
                    alert('من فضلك اختر خياراً واحداً على الأقل');
                    return;
                }
            }
        }

        const originWrap = document.getElementById('origin-extra-wrap');
        if (originWrap && originWrap.style.display !== 'none') {
            const regionSelect = document.getElementById('originRegionSelect');
            const tribeInput = document.getElementById('originTribeNameInput');

            if (regionSelect && !regionSelect.value) {
                e.preventDefault();
                alert('من فضلك اختر المنطقة');
                regionSelect.focus();
                return;
            }

            if (tribeInput && !tribeInput.value.trim()) {
                e.preventDefault();
                alert('من فضلك اكتب اسم القبيلة');
                tribeInput.focus();
                return;
            }
        }

        const visibleOtherInput = Array.from(form.querySelectorAll('[data-other-wrap] input[name="open_answer"]'))
            .find(input => input.closest('[data-other-wrap]') && input.closest('[data-other-wrap]').style.display !== 'none');

        if (visibleOtherInput && !visibleOtherInput.value.trim()) {
            e.preventDefault();
            alert('من فضلك اكتب التوضيح المطلوب');
            visibleOtherInput.focus();
            return;
        }
    });

    runAllSync();
});
</script>

@endsection