@extends('layouts.user')
@section('title', 'تعديل الملف الشخصي للأنثى')

@section('content')
@php
    $fmt = fn($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
    $missingProfileKeys = collect($missingProfileItems ?? [])->pluck('key')->all();
    $missingQuestionKeys = collect($missingQuestionItems ?? [])->pluck('key')->all();
    $textareaFields = ['notes','non_negotiables','negotiables','self_description','education_details','religion_details','health_details','partner_preferences','personal_view'];
    $yesNoFields = ['ready_to_move','veil','multiple_marriage_acceptance'];
    $answeredQuestionItems = $answeredQuestionItems ?? [];
@endphp

<style>
.profile-wrapper{display:flex;gap:24px;max-width:1280px;margin:32px auto;padding:0 16px;align-items:flex-start}
.profile-sidebar{width:250px;background:#fff;border-radius:20px;padding:20px 16px;box-shadow:0 10px 30px rgba(90,147,107,.10);border:1px solid rgba(90,147,107,.10);position:sticky;top:90px}
.sidebar-menu{display:flex;flex-direction:column;gap:10px}
.sidebar-menu a{display:block;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:800;color:#245339;background:#fff;border:1px solid #d6eadc;transition:.2s ease}
.sidebar-menu a.active,.sidebar-menu a:hover{background:#e8f4ec;color:#245339;border-color:#bcd9c5}
.profile-main-area{flex:1;background:#fff;border-radius:24px;padding:28px;border:1px solid rgba(90,147,107,.10);box-shadow:0 10px 30px rgba(90,147,107,.10)}
.page-hero{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.page-hero-title{display:flex;align-items:center;gap:14px}
.page-hero-icon{width:58px;height:58px;border-radius:18px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#5A936B,#22c55e);color:#fff;font-size:1.4rem;box-shadow:0 16px 30px rgba(90,147,107,.22)}
.page-hero h1{font-size:1.65rem;font-weight:900;color:#0f172a;margin:0}
.page-hero p{margin:6px 0 0;color:#64748b;font-size:.98rem;line-height:1.8;font-weight:700}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap}
.ui-btn{min-height:46px;padding:0 18px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;font-size:.95rem;font-weight:900;border:none;cursor:pointer;transition:transform .12s ease, box-shadow .12s ease}
.ui-btn:hover{transform:translateY(-1px)}
.ui-btn.primary{background:linear-gradient(135deg,#5A936B,#22c55e);color:#fff !important;box-shadow:0 14px 28px rgba(90,147,107,.22)}
.ui-btn.outline{background:#fff;color:#245339 !important;border:1px solid rgba(90,147,107,.25);box-shadow:0 10px 20px rgba(15,23,42,.05)}
.notice{border-radius:14px;padding:14px 16px;margin:14px 0;font-weight:800;line-height:1.8}
.notice-success{background:#e8f7ee;border:1px solid #bfe3cc;color:#245339}
.notice-error{background:#fff2f2;border:1px solid #f7c7c7;color:#a33}
.notice-warn{background:#fff7e6;border:1px solid #f1d3a6;color:#8a5b00}
.section-card{background:#fcfefd;border:1px solid rgba(90,147,107,.10);border-radius:20px;box-shadow:0 10px 24px rgba(15,23,42,.05);overflow:hidden;margin-top:18px}
.section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 18px;border-bottom:1px solid rgba(15,23,42,.06);background:linear-gradient(180deg,rgba(90,147,107,.10),rgba(90,147,107,.04))}
.section-title{display:flex;align-items:center;gap:10px;font-size:1.08rem;font-weight:900;color:#0f172a;margin:0;text-align:right}
.section-title i{color:#5A936B}
.section-note{color:#64748b;font-size:.9rem;font-weight:700}
.card-body{padding:18px}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.field-card{background:#fff;border:1px solid rgba(15,23,42,.08);border-radius:16px;padding:14px;box-shadow:0 8px 20px rgba(15,23,42,.04)}
.field-card.full-span{grid-column:1 / -1}
.form-group label{display:block;text-align:right;font-weight:900;color:#245339;margin-bottom:8px;line-height:1.7}
.form-control,.form-select{width:100%;border:1px solid #dbe6de;border-radius:12px;padding:12px 14px;font-size:1rem;background:#f8fbf9;color:#24392C;font-weight:700;transition:border-color .12s ease, box-shadow .12s ease}
.form-control:focus,.form-select:focus{border-color:#5A936B;outline:none;box-shadow:0 0 0 4px rgba(90,147,107,.10)}
.field-card.is-missing{border-color:#eab308;background:#fffdf0;box-shadow:0 0 0 3px rgba(234,179,8,.12)}
.field-help{display:block;margin-top:8px;color:#8a5b00;font-size:.85rem;font-weight:800}
.smart-progress-grid{display:grid;gap:16px}
.smart-progress-top{display:grid;grid-template-columns:180px 1fr;gap:18px;align-items:center}
.smart-progress-ring{width:140px;height:140px;margin:auto;position:relative;border-radius:50%;background:conic-gradient(#5A936B calc(var(--percent) * 1%), #e7efe9 0);display:flex;align-items:center;justify-content:center;box-shadow:inset 0 0 0 10px rgba(90,147,107,.08)}
.smart-progress-ring::before{content:'';width:94px;height:94px;border-radius:50%;background:#fff;border:1px solid rgba(90,147,107,.10);box-shadow:0 8px 18px rgba(15,23,42,.05)}
.smart-progress-ring span{position:absolute;font-size:1.35rem;font-weight:900;color:#245339}
.smart-progress-copy h3{margin:0 0 8px;font-size:1.15rem;color:#0f172a;font-weight:900}
.smart-progress-copy p{margin:0;color:#64748b;line-height:1.9;font-weight:700}
.smart-progress-bars{display:grid;gap:12px}
.progress-row{background:#fff;border:1px solid rgba(15,23,42,.08);border-radius:16px;padding:12px 14px;box-shadow:0 8px 20px rgba(15,23,42,.04)}
.progress-row-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;font-weight:900;color:#245339}
.progress-meta{font-size:.9rem;color:#64748b;font-weight:800}
.progress-track{height:8px;border-radius:999px;background:#e9f1ec;overflow:hidden}
.progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#5A936B,#22c55e)}
.missing-list{background:#fffdf3;border:1px solid #f1df9c;color:#7a5d00;padding:14px 16px;border-radius:16px}
.missing-list h4{margin:0 0 8px;font-size:1rem;font-weight:900}
.missing-list ul{margin:0;padding-right:18px}
.missing-list li{margin-bottom:6px;font-weight:700}
.choice-wrap{display:flex;flex-wrap:wrap;gap:10px}
.choice-chip{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid #d8e5dc;border-radius:999px;background:#fff;cursor:pointer;font-weight:800;color:#245339}
.choice-chip input{margin:0}
.actions-row{display:flex;justify-content:flex-start;gap:10px;flex-wrap:wrap;margin-top:18px}
@media (max-width: 900px){.profile-wrapper{flex-direction:column}.profile-sidebar{width:100%;position:static}.smart-progress-top{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}}
</style>

<div class="profile-wrapper">
    <aside class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('female.profile') }}">الملف الشخصي</a>
            <a href="{{ route('female.profile.edit') }}" class="active">تعديل الملف الشخصي</a>
        </div>
    </aside>

    <main class="profile-main-area">
        <div class="page-hero">
            <div class="page-hero-title">
                <div class="page-hero-icon"><i class="fas fa-user-edit"></i></div>
                <div>
                    <h1>تعديل الملف الشخصي</h1>
                    <p>تم تنظيم الصفحة لتجربة تعديل أوضح، مع نفس منطق اكتمال الملف والتنبيه على الحقول الناقصة بعد التسجيل.</p>
                </div>
            </div>
            <div class="hero-actions">
                <a href="{{ route('female.profile') }}" class="ui-btn outline"><i class="fas fa-arrow-right"></i> الرجوع للملف الشخصي</a>
            </div>
        </div>

        @if(session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="notice notice-error">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title"><i class="fas fa-chart-line"></i> نسبة اكتمال الملف</h2>
                <div class="section-note">النسبة الكلية تشمل الاستبيان + البيانات الإضافية.</div>
            </div>
            <div class="card-body">
                <div class="smart-progress-grid">
                    <div class="smart-progress-top">
                        <div class="smart-progress-ring" style="--percent: {{ max(0, min(100, (float) $completionPercent)) }};">
                            <span>{{ $fmt($completionPercent) }}%</span>
                        </div>
                        <div class="smart-progress-copy">
                            <h3>مؤشر اكتمال ملفك</h3>
                            <p>هذا الجزء اختياري بعد التسجيل، لكنه يرفع نسبة اكتمال الملف الشخصي النهائي ويسهّل فهم ما ينقصك قبل الحفظ.</p>
                        </div>
                    </div>

                    <div class="smart-progress-bars">
                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>إجمالي اكتمال الملف</span>
                                <span>{{ $fmt($completionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $completionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['filled'] ?? 0 }} / {{ $completionData['total'] ?? 0 }}</div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال الاستبيان</span>
                                <span>{{ $fmt($questionnaireCompletionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $questionnaireCompletionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['questionnaire_filled'] ?? 0 }} / {{ $completionData['questionnaire_total'] ?? 0 }}</div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال البيانات الإضافية بعد التسجيل</span>
                                <span>{{ $fmt($profileExtrasCompletionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $profileExtrasCompletionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['profile_filled'] ?? 0 }} / {{ $completionData['profile_total'] ?? 0 }}</div>
                        </div>
                    </div>

                    @if(!empty($missingProfileItems))
                        <div class="missing-list">
                            <h4>الحقول الناقصة في الجزء الإضافي</h4>
                            <ul>
                                @foreach($missingProfileItems as $item)
                                    <li><a href="#field-{{ $item['key'] }}" style="color:inherit;text-decoration:none;">{{ $item['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <form method="POST" action="{{ route('female.profile.update') }}">
            @csrf
            @method('PUT')

            <section class="section-card">
                <div class="section-head">
                    <h2 class="section-title"><i class="fas fa-id-card"></i> بيانات الملف الشخصي</h2>
                    <div class="section-note">يمكنك تعديل بيانات البروفايل الإضافية هنا، وتم حذف أي حقول مكررة مع الاستبيان.</div>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="field-card">
                            <div class="form-group">
                                <label for="phone">رقم الجوال</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" readonly>
                            </div>
                        </div>

                        @foreach($filteredProfileFields as $field => $label)
                            @continue($field === 'phone')
                            @php
                                $isMissing = in_array($field, $missingProfileKeys, true);
                                $isFull = in_array($field, ['notes','non_negotiables','self_description','health_details','partner_preferences','personal_view']);
                                $value = old($field, match($field) {
                                    'full_name' => ($profile?->full_name ?: $user->name),
                                    'phone' => $user->phone,
                                    default => $profile?->{$field} ?? '',
                                });
                            @endphp
                            <div id="field-{{ $field }}" class="field-card {{ $isMissing ? 'is-missing' : '' }} {{ $isFull ? 'full-span' : '' }}">
                                <div class="form-group">
                                    <label for="{{ $field }}">{{ $label }}</label>

                                    @if($field === 'sleep_problems')
                                        <div class="choice-wrap">
                                            @foreach($sleepOptions as $option)
                                                <label class="choice-chip">
                                                    <input type="checkbox" name="sleep_problems[]" value="{{ $option }}" {{ in_array($option, old('sleep_problems', $sleepState['selected'] ?? []), true) ? 'checked' : '' }}>
                                                    <span>{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <input type="text" id="sleep_other" name="sleep_other" value="{{ old('sleep_other', $sleepState['other'] ?? '') }}" class="form-control" style="margin-top:10px;{{ in_array('غير ذلك', old('sleep_problems', $sleepState['selected'] ?? []), true) ? "" : "display:none;" }}" placeholder="إذا اخترتِ غير ذلك اكتبي التفاصيل">
                                    @elseif($field === 'parents_status')
                                        <select id="{{ $field }}" name="{{ $field }}" class="form-select">
                                            <option value="">اختر...</option>
                                            @foreach($parentsOptions as $option)
                                                <option value="{{ $option }}" {{ (string) $value === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif(in_array($field, $textareaFields, true))
                                        <textarea id="{{ $field }}" name="{{ $field }}" class="form-control" rows="4">{{ $value }}</textarea>
                                    @elseif(in_array($field, ['hajj_performed'], true))
                                        <select id="{{ $field }}" name="{{ $field }}" class="form-select">
                                            <option value="">اختر...</option>
                                            <option value="1" {{ (string) $value === '1' ? 'selected' : '' }}>نعم</option>
                                            <option value="0" {{ (string) $value === '0' ? 'selected' : '' }}>لا</option>
                                        </select>
                                    @elseif(in_array($field, $yesNoFields, true))
                                        <select id="{{ $field }}" name="{{ $field }}" class="form-select">
                                            <option value="">اختر...</option>
                                            <option value="نعم" {{ (string) $value === 'نعم' ? 'selected' : '' }}>نعم</option>
                                            <option value="لا" {{ (string) $value === 'لا' ? 'selected' : '' }}>لا</option>
                                        </select>
                                    @else
                                        <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ $value }}" class="form-control">
                                    @endif

                                    @if($isMissing)
                                        <small class="field-help">هذا الحقل يدخل في نسبة اكتمال البيانات الإضافية.</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="actions-row">
                        <button type="submit" class="ui-btn primary">حفظ التعديلات</button>
                        <a href="{{ route('female.profile') }}" class="ui-btn outline">إلغاء</a>
                    </div>
                </div>
            </section>

            <section class="section-card">
                <div class="section-head">
                    <h2 class="section-title"><i class="fas fa-list"></i> الاستبيان</h2>
                    <div class="section-note">هذا الجزء يعرض إجابات الاستبيان الحالية، بما فيها التوضيحات التابعة لاختيار "غير ذلك" متى كانت محفوظة.</div>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        @foreach($answeredQuestionItems as $item)
                            @php
                                $answerText = (string) ($item['answer'] ?? '');
                                $isLongAnswer = mb_strlen($answerText) > 60 || str_contains($answerText, 'غير ذلك:') || str_contains($answerText, '،');
                            @endphp
                            <div class="field-card {{ in_array($item['key'], $missingQuestionKeys, true) ? 'is-missing' : '' }} {{ $isLongAnswer ? 'full-span' : '' }}">
                                <div class="form-group">
                                    <label>{{ $item['label'] }}</label>
                                    @if($isLongAnswer)
                                        <textarea class="form-control" rows="3" readonly>{{ $answerText }}</textarea>
                                    @else
                                        <input type="text" class="form-control" value="{{ $answerText }}" readonly>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </form>
    </main>
</div>
<script>
(function(){
    const sleepBoxes = Array.from(document.querySelectorAll('input[name="sleep_problems[]"]'));
    const otherInput = document.getElementById('sleep_other');
    if (!sleepBoxes.length || !otherInput) {
        return;
    }

    function syncSleepUi(changed) {
        const noOption = sleepBoxes.find(el => el.value === 'لا يوجد');
        const otherOption = sleepBoxes.find(el => el.value === 'غير ذلك');

        if (changed && changed.value === 'لا يوجد' && changed.checked) {
            sleepBoxes.forEach(el => {
                if (el !== changed) {
                    el.checked = false;
                }
            });
        }

        if (changed && changed.value !== 'لا يوجد' && changed.checked && noOption) {
            noOption.checked = false;
        }

        const shouldShowOther = !!(otherOption && otherOption.checked);
        otherInput.style.display = shouldShowOther ? '' : 'none';
        if (!shouldShowOther) {
            otherInput.value = '';
        }
    }

    sleepBoxes.forEach(el => el.addEventListener('change', function(){ syncSleepUi(this); }));
    syncSleepUi();
})();
</script>
@endsection
