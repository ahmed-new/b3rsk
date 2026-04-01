@extends('layouts.admin')

@section('title', 'إضافة مستخدم')

@section('content')
<style>
  .create-user-page{
    max-width: 1220px;
    margin: 0 auto;
  }

  .create-user-shell{
    background: rgba(255,255,255,.64);
    border: 1px solid rgba(255,255,255,.55);
    border-radius: 24px;
    box-shadow: 0 24px 70px rgba(15,23,42,.12);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 22px;
  }

  .create-user-header{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:20px;
  }

  .create-user-title-wrap{
    display:flex;
    align-items:center;
    gap:14px;
  }

  .create-user-title-icon{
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

  .create-user-title{
    margin:0;
    color:#0f172a;
    font-size:1.7rem;
    font-weight:950;
    line-height:1.2;
  }

  .create-user-subtitle{
    margin:6px 0 0;
    color:#64748b;
    font-size:.98rem;
    font-weight:700;
    line-height:1.6;
  }

  .create-user-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
  }

  .create-user-btn{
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
  }

  .create-user-btn:hover{
    transform: translateY(-1px);
    text-decoration:none;
  }

  .create-user-btn.outline{
    background: rgba(255,255,255,.85) !important;
    color: var(--brand-green) !important;
    border: 1px solid rgba(90,147,107,.35) !important;
    box-shadow: 0 14px 28px rgba(15,23,42,.08);
  }

  .create-user-alert{
    margin-bottom:18px;
  }

  .create-user-grid{
    display:grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap:16px;
    margin-bottom:14px;
  }

  .create-user-card{
    background: rgba(255,255,255,.78);
    border: 1px solid rgba(255,255,255,.55);
    border-radius: 22px;
    box-shadow: 0 20px 48px rgba(15,23,42,.10);
    overflow:hidden;
  }

  .create-user-card.soft{
    background: rgba(255,255,255,.72);
  }

  .create-user-card-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    flex-wrap:wrap;
    padding:16px 18px;
    border-bottom:1px solid rgba(15,23,42,.08);
    background: linear-gradient(180deg, rgba(90,147,107,.10), rgba(90,147,107,.04));
  }

  .create-user-card-title{
    display:flex;
    align-items:center;
    gap:10px;
    color:#0f172a;
    font-size:1.02rem;
    font-weight:950;
    margin:0;
  }

  .create-user-card-title i{
    color: var(--brand-green);
  }

  .create-user-card-body{
    padding:18px;
  }

  .admin-label{
    display:block;
    color:#0f172a;
    font-weight:900;
    margin-bottom:8px;
  }

  .field-required{
    color:#b91c1c;
  }

  .field-hint{
    color:#64748b;
    font-size:.87rem;
    font-weight:700;
    margin-top:8px;
    line-height:1.7;
  }

  .phone-grid{
    display:grid;
    grid-template-columns: minmax(0, 1fr) 132px;
    gap:10px;
    direction:ltr;
    align-items:stretch;
  }

  .phone-grid .admin-input{
    width:100%;
    min-width:0;
    height:46px;
    direction:ltr;
    text-align:left;
    unicode-bidi:isolate;
    font-variant-numeric: tabular-nums;
  }

  .phone-grid #phoneLocal{
    min-width:0;
  }

  .phone-preview{
    margin-top:10px;
    min-height:46px;
    border-radius:14px;
    background: rgba(90,147,107,.08);
    border:1px solid rgba(90,147,107,.14);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:0 14px;
    flex-wrap:wrap;
  }

  .phone-preview-label{
    color:#166534;
    font-size:.88rem;
    font-weight:900;
  }

  .phone-preview-value{
    direction:ltr;
    unicode-bidi:isolate;
    text-align:left;
    white-space:nowrap;
    font-variant-numeric: tabular-nums;
    color:#0f172a;
    font-size:.96rem;
    font-weight:950;
  }

  .questionnaire-section{
    margin-top:16px;
  }

  .questionnaire-section .create-user-card-head{
    padding:18px;
  }

  .questionnaire-section-meta{
    color:#64748b;
    font-size:.9rem;
    font-weight:700;
  }

  .q-grid{
    display:grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap:14px;
  }

  .q-span-all{
    grid-column: 1 / -1;
  }

  .question-card{
    background:#fff;
    border:1px solid rgba(15,23,42,.08);
    border-radius:18px;
    box-shadow: 0 10px 24px rgba(15,23,42,.06);
    overflow:hidden;
  }

  .question-card-body{
    padding:14px;
  }

  .q-options{
    display:flex;
    flex-wrap:wrap;
    gap:10px 14px;
    padding-top:4px;
  }

  .q-chip{
    display:inline-flex;
    align-items:center;
    gap:8px;
    min-height:42px;
    padding:0 14px;
    border-radius:999px;
    background: rgba(248,250,252,.95);
    border:1px solid rgba(15,23,42,.08);
    font-weight:850;
    color:#0f172a;
    cursor:pointer;
    transition: all .12s ease;
  }

  .q-chip:hover{
    background: rgba(90,147,107,.08);
    border-color: rgba(90,147,107,.18);
  }

  .q-chip input{
    accent-color: var(--brand-green);
  }

  .q-muted{
    color:#64748b;
    font-size:.85rem;
    margin-top:8px;
    line-height:1.7;
    font-weight:700;
  }

  .q-box{
    margin-top:12px;
    padding:14px;
    border:1px solid rgba(15,23,42,.08);
    border-radius:16px;
    background: rgba(248,250,252,.72);
  }

  .inner-grid-2{
    display:grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap:12px;
  }

  .section-empty{
    margin-top:12px;
  }

  .form-actions-bar{
    margin-top:18px;
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
  }

  .submit-btn{
    min-height:48px;
    padding:0 18px;
    border:none;
    border-radius:14px;
    font-size:.98rem;
    font-weight:950;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    cursor:pointer;
    background: linear-gradient(135deg, var(--brand-green), var(--accent-green));
    color:#fff;
    box-shadow: 0 16px 36px rgba(47,94,67,.22);
    transition: transform .12s ease, filter .12s ease;
  }

  .submit-btn:hover{
    transform: translateY(-1px);
    filter: brightness(1.02);
  }

  .cancel-btn{
    min-height:48px;
    padding:0 18px;
    border-radius:14px;
    font-size:.96rem;
    font-weight:900;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-decoration:none;
    background: rgba(255,255,255,.85);
    color: var(--brand-green);
    border: 1px solid rgba(90,147,107,.35);
    box-shadow: 0 14px 28px rgba(15,23,42,.08);
  }

  @media (max-width: 1100px){
    .create-user-grid{
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .q-grid{
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 760px){
    .create-user-shell{
      padding:16px;
      border-radius:20px;
    }

    .create-user-title{
      font-size:1.42rem;
    }

    .create-user-title-wrap{
      width:100%;
    }

    .create-user-actions{
      width:100%;
    }

    .create-user-actions .create-user-btn{
      width:100%;
    }

    .create-user-grid,
    .q-grid,
    .inner-grid-2{
      grid-template-columns: 1fr;
    }

    .phone-grid{
      grid-template-columns: 1fr;
    }

    .create-user-card-head,
    .create-user-card-body{
      padding:14px;
    }

    .phone-preview{
      align-items:flex-start;
      padding:12px 14px;
    }

    .form-actions-bar{
      flex-direction:column;
      align-items:stretch;
    }

    .submit-btn,
    .cancel-btn{
      width:100%;
    }
  }
</style>

@php
  $tribalKey   = 'q_asl';
  $regionKey   = 'q_region';
  $maritalKey  = 'q_marital_status';
  $childrenKey = 'q_children_count';
  $healthKey   = 'q_health';

  $roleLabels = [
    'male' => 'عريس',
    'female' => 'عروسة',
  ];

  $questionsByType = $questionsByType ?? collect([
    'male' => collect(),
    'female' => collect(),
  ]);

  $locationOptionsService = app(\App\Services\LocationOptionsService::class);
  $locationMap = $locationOptionsService->getAll();

  $decodeOptions = function ($raw) {
    if (is_array($raw)) return $raw;
    if (is_string($raw)) {
      $decoded = json_decode($raw, true);
      return is_array($decoded) ? $decoded : [];
    }
    return [];
  };

  $selectedRole = old('role', request('type', $type ?? 'male'));
  if (!in_array($selectedRole, ['male','female'])) $selectedRole = 'male';

  $otherLabels = ['غير ذلك', 'Other', 'أخرى', 'غير سليم', 'غير سليمة'];
  $oldPhoneFull = old('phone', '');

  $isAccountManager = auth('admin')->user()?->role === 'Account Manager';
  $backRoute = $isAccountManager ? route('admin.account.users') : route('admin.users.index');
@endphp

<div class="create-user-page">
  <div class="create-user-shell">
    <div class="create-user-header">
      <div class="create-user-title-wrap">
        <div class="create-user-title-icon">
          <i class="fa-solid fa-user-plus"></i>
        </div>

        <div>
          <h1 class="create-user-title">إضافة مستخدم جديد</h1>
          <p class="create-user-subtitle">
            إنشاء مستخدم جديد مع نفس منطق الاستبيان الحالي، وتوحيد واجهة الصفحة مع ثيم الأدمن.
          </p>
        </div>
      </div>

      <div class="create-user-actions">
        <a href="{{ $backRoute }}" class="create-user-btn outline">
          <i class="fa-solid fa-arrow-right"></i>
          <span>رجوع للقائمة</span>
        </a>
      </div>
    </div>

    @if ($errors->any())
      <div class="admin-alert admin-alert-danger create-user-alert">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <div>
          <div style="font-weight:900; margin-bottom:6px;">حدثت أخطاء</div>
          <ul style="margin:0; padding-right:18px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <form method="POST" action="{{ $isAccountManager ? route('admin.account_manager.users.store') : route('admin.users.store') }}" class="admin-form" id="adminUserCreateForm">
      @csrf
      <input type="hidden" name="name" id="derivedNameField" value="{{ old('name') }}">

      <div class="create-user-grid">
        <div class="create-user-card soft">
          <div class="create-user-card-head">
            <h3 class="create-user-card-title">
              <i class="fa-solid fa-envelope"></i>
              <span>البريد الإلكتروني</span>
            </h3>
          </div>

          <div class="create-user-card-body">
            <label class="admin-label">البريد الإلكتروني</label>
            <input class="admin-input" type="email" name="email" value="{{ old('email') }}">
            <div class="field-hint">اختياري.</div>
          </div>
        </div>

        <div class="create-user-card soft">
          <div class="create-user-card-head">
            <h3 class="create-user-card-title">
              <i class="fa-solid fa-phone"></i>
              <span>رقم الهاتف</span>
            </h3>
          </div>

          <div class="create-user-card-body">
            <label class="admin-label">رقم الهاتف <span class="field-required">*</span></label>

            <div class="phone-grid">
              <select class="admin-input" id="phoneCountryCode">
                <option value="+966" selected>+966 — السعودية</option>
                <option value="+965">+965 — الكويت</option>
                <option value="+971">+971 — الإمارات</option>
                <option value="+973">+973 — البحرين</option>
                <option value="+974">+974 — قطر</option>
                <option value="+968">+968 — عُمان</option>
                <option value="+20">+20 — مصر</option>
              </select>

              <input class="admin-input" type="text" id="phoneLocal" placeholder="5xxxxxxxx" value="">
            </div>

            <input type="hidden" name="phone" id="phoneFull" value="{{ $oldPhoneFull }}">

            <div class="phone-preview">
              <span class="phone-preview-label">الصيغة النهائية:</span>
              <span class="phone-preview-value" id="phonePreviewValue">{{ $oldPhoneFull ?: '+966' }}</span>
            </div>

            <div class="field-hint">
              سيتم حفظ الرقم بصيغة دولية مثل +9665xxxxxxx لضمان OTP وواتساب بشكل صحيح.
            </div>
          </div>
        </div>

        <div class="create-user-card soft">
          <div class="create-user-card-head">
            <h3 class="create-user-card-title">
              <i class="fa-solid fa-id-badge"></i>
              <span>نوع الاستبيان</span>
            </h3>
          </div>

          <div class="create-user-card-body">
            <label class="admin-label">نوع الاستبيان (الدور) <span class="field-required">*</span></label>
            <select class="admin-input" name="role" id="roleSelect" required>
              @foreach($roleLabels as $rk => $rl)
                <option value="{{ $rk }}" {{ $selectedRole === $rk ? 'selected' : '' }}>{{ $rl }}</option>
              @endforeach
            </select>
            <div class="field-hint">عند تغيير الدور ستظهر أسئلة الاستبيان المطابقة في نفس الصفحة.</div>
          </div>
        </div>
      </div>

      @foreach($roleLabels as $roleKey => $roleLabel)
        @php
          $questions = $questionsByType[$roleKey] ?? collect();
        @endphp

        <div class="create-user-card questionnaire-section" data-role-section="{{ $roleKey }}" style="display:none;">
          <div class="create-user-card-head">
            <h3 class="create-user-card-title">
              <i class="fa-solid fa-list-check"></i>
              <span>أسئلة استبيان: {{ $roleLabel }}</span>
            </h3>

            <div class="questionnaire-section-meta">
              3 حقول في الصف مع استجابة كاملة للشاشات الأصغر
            </div>
          </div>

          <div class="create-user-card-body">
            @if(!$questions || $questions->isEmpty())
              <div class="admin-alert admin-alert-danger section-empty">
                لا توجد أسئلة مفعلة لهذا النوع حاليًا.
              </div>
            @else
              <div class="q-grid">
                @foreach($questions as $question)
                  @php
                    $qkey = $question->question_key;
                    $options = $decodeOptions($question->options ?? []);
                    $fieldName = "questionnaire[{$qkey}]";
                    $oldValue  = old("questionnaire.{$qkey}");
                    $openFieldName = "questionnaire_open[{$qkey}]";
                    $oldOpen = old("questionnaire_open.{$qkey}");

                    $isTribal   = ($qkey === $tribalKey);
                    $isRegion   = ($qkey === $regionKey);
                    $isChildren = ($qkey === $childrenKey);
                    $isHealth   = ($qkey === $healthKey);

                    $isDob = (mb_strpos((string)$question->text, 'تاريخ') !== false && mb_strpos((string)$question->text, 'ميلاد') !== false);
                    $spanAll = ($question->input_type === 'textarea') || (mb_strlen((string)$question->text) > 60);
                  @endphp

                  <div class="question-card {{ $spanAll ? 'q-span-all' : '' }}"
                       data-question-card="{{ $qkey }}"
                       @if($isRegion) data-region-main="1" @endif
                       @if($isChildren) style="display:none;" @endif>
                    <div class="question-card-body">
                      <label class="admin-label">
                        {{ $question->text }}
                      </label>

                      @if(in_array($question->input_type, ['radio','select']) && count($options) > 0)
                        @if($question->input_type === 'radio')
                          <div class="q-options">
                            @foreach($options as $opt)
                              <label class="q-chip">
                                <input type="radio" name="{{ $fieldName }}" value="{{ $opt }}"
                                       {{ $oldValue == $opt ? 'checked' : '' }} data-qkey="{{ $qkey }}">
                                <span>{{ $opt }}</span>
                              </label>
                            @endforeach
                          </div>
                        @else
                          <select class="admin-input"
                                  name="{{ $fieldName }}"
                                  data-qkey="{{ $qkey }}"
                                  @if($qkey === 'q_nationality') data-nationality-select="1" @endif
                                  @if($isRegion) data-region-main-select="1" @endif
                                  @if($qkey === 'q_city') data-city-main-select="1" @endif>
                            <option value="">اختر</option>
                            @foreach($options as $opt)
                              <option value="{{ $opt }}" {{ $oldValue == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                          </select>
                        @endif

                      @elseif($question->input_type === 'checkbox' && count($options) > 0)
                        <div class="q-options" @if($isHealth) data-checkbox-group="health" @endif>
                          @foreach($options as $opt)
                            @php $checked = is_array($oldValue) ? in_array($opt, $oldValue) : false; @endphp
                            <label class="q-chip">
                              <input type="checkbox"
                                     name="{{ $fieldName }}[]"
                                     value="{{ $opt }}"
                                     {{ $checked ? 'checked' : '' }}
                                     data-qkey="{{ $qkey }}">
                              <span>{{ $opt }}</span>
                            </label>
                          @endforeach
                        </div>

                      @elseif($question->input_type === 'textarea')
                        <textarea class="admin-input" name="{{ $fieldName }}" rows="4" data-qkey="{{ $qkey }}">{{ $oldValue }}</textarea>

                      @else
                        @if($isDob)
                          <input class="admin-input" type="date" name="{{ $fieldName }}" value="{{ $oldValue }}" data-qkey="{{ $qkey }}">
                        @else
                          <input class="admin-input" type="text" name="{{ $fieldName }}" value="{{ $oldValue }}" data-qkey="{{ $qkey }}">
                        @endif
                      @endif

                      @if($isTribal)
                        @php
                          $oldTribe = old("questionnaire_open.{$qkey}", '');
                          $oldRegion = old("questionnaire.{$regionKey}", '');
                        @endphp

                        <div class="qabily-extra q-box" data-qkey="{{ $qkey }}" style="display:none;">
                          <div class="inner-grid-2">
                            <div>
                              <label class="admin-label">اسم القبيلة</label>
                              <input type="text"
                                     class="admin-input qabily-tribe"
                                     name="questionnaire_open[{{ $qkey }}]"
                                     value="{{ $oldTribe }}"
                                     placeholder="اسم القبيلة">
                            </div>

                            <div>
                              <label class="admin-label">المنطقة (إعادة اختيار عند قبيلي)</label>
                              <select class="admin-input" data-region-dup-select="1" data-origin-region-select="1" data-selected-value="{{ $oldRegion }}">
                                <option value="">اختر</option>
                              </select>

                              <div class="q-muted">هذه نسخة إضافية تظهر فقط عند "قبيلي" ويتم مزامنتها مع سؤال المنطقة الأساسي.</div>
                            </div>
                          </div>
                        </div>
                      @endif

                      @if(!$isTribal)
                        <input type="text"
                               class="admin-input other-input"
                               name="{{ $openFieldName }}"
                               value="{{ $oldOpen }}"
                               placeholder="اكتب الإجابة..."
                               style="margin-top:10px; display:none;"
                               data-qkey="{{ $qkey }}">
                      @endif

                      @if($isChildren)
                        <div class="q-muted">سيظهر فقط إذا الحالة الاجتماعية ليست "أعزب" أو "عزباء".</div>
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      @endforeach

      <div class="form-actions-bar">
        <button type="submit" class="submit-btn">
          <i class="fa-solid fa-floppy-disk"></i>
          <span>حفظ المستخدم</span>
        </button>

        <a href="{{ $backRoute }}" class="cancel-btn">
          <i class="fa-solid fa-ban"></i>
          <span>إلغاء</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const roleSelect = document.getElementById('roleSelect');
  const OTHER_LABELS = @json($otherLabels);
  const phoneCountry = document.getElementById('phoneCountryCode');
  const phoneLocal   = document.getElementById('phoneLocal');
  const phoneFull    = document.getElementById('phoneFull');
  const form         = document.getElementById('adminUserCreateForm');
  const phonePreview = document.getElementById('phonePreviewValue');
  const derivedNameField = document.getElementById('derivedNameField');
  const LOCATION_MAP = @json($locationMap, JSON_UNESCAPED_UNICODE);

  function normalize(v){
    return (v || '').toString().trim().replace(/\s+/g, ' ');
  }

  function normalizeArabic(v){
    return normalize(v)
      .replace(/أ|إ|آ/g, 'ا')
      .replace(/ة/g, 'ه')
      .replace(/ى/g, 'ي')
      .replace(/ؤ/g, 'و')
      .replace(/ئ/g, 'ي')
      .toLowerCase();
  }

  function isQabiliValue(v){
    const nv = normalizeArabic(v);
    return nv === 'قبيلي' || nv === 'قبلي' || nv === 'قبيلى' || nv === 'قبلى';
  }

  function isOtherValue(v){
    const nv = normalizeArabic(v);
    return OTHER_LABELS.some(x => normalizeArabic(x) === nv);
  }

  function isSalimValue(v){
    const nv = normalizeArabic(v);
    return nv === 'سليم' || nv === 'سليمه' || nv === 'سليمة';
  }

  function isSingleValue(v){
    const nv = normalizeArabic(v);
    return ['اعزب','عزباء','single','غير متزوج','غير متزوجه','غير متزوجة'].includes(nv);
  }

  function getValuesForKey(qkey, scopeEl){
    const radios = Array.from(scopeEl.querySelectorAll('input[type="radio"][data-qkey="'+qkey+'"]:checked'));
    const checks = Array.from(scopeEl.querySelectorAll('input[type="checkbox"][data-qkey="'+qkey+'"]:checked'));
    const select = scopeEl.querySelector('select[data-qkey="'+qkey+'"]');
    const values = [];

    radios.forEach(r => values.push(r.value));
    checks.forEach(c => values.push(c.value));
    if (select && select.value) values.push(select.value);

    return values;
  }

  function normalizeNationality(v){
    const nv = normalizeArabic(v);
    if (['سعودي','سعوديه','السعوديه'].includes(nv)) return 'السعودية';
    if (['بحريني','بحرينيه','البحرين'].includes(nv)) return 'البحرين';
    return normalize(v);
  }

  function getCountryRegions(country){
    const key = normalizeNationality(country);
    return LOCATION_MAP[key] ? Object.keys(LOCATION_MAP[key]) : [];
  }

  function getRegionCities(country, region){
    const key = normalizeNationality(country);
    const regions = LOCATION_MAP[key] || {};
    const target = normalizeArabic(region);

    for (const regionName of Object.keys(regions)) {
      if (normalizeArabic(regionName) === target) {
        return Array.isArray(regions[regionName]) ? regions[regionName] : [];
      }
    }

    return [];
  }

  function refillSelect(selectEl, options, selectedValue = '', placeholder = 'اختر'){
    if (!selectEl) return;

    const normalizedSelected = normalize(selectedValue);
    selectEl.innerHTML = '';

    const emptyOption = document.createElement('option');
    emptyOption.value = '';
    emptyOption.textContent = placeholder;
    selectEl.appendChild(emptyOption);

    let matched = false;

    (options || []).forEach(optionValue => {
      const option = document.createElement('option');
      option.value = optionValue;
      option.textContent = optionValue;

      if (normalize(optionValue) === normalizedSelected && normalizedSelected !== '') {
        option.selected = true;
        matched = true;
      }

      selectEl.appendChild(option);
    });

    if (!matched) {
      selectEl.value = '';
    }
  }

  function syncLocationFields(sectionEl, triggerKey = null){
    const nationality = (getValuesForKey('q_nationality', sectionEl)[0] || '').trim();
    const regionSelect = sectionEl.querySelector('[data-region-main-select="1"]');
    const citySelect = sectionEl.querySelector('[data-city-main-select="1"]');
    const originRegionSelect = sectionEl.querySelector('[data-origin-region-select="1"]');

    const currentRegion = regionSelect ? regionSelect.value : '';
    const currentCity = citySelect ? citySelect.value : '';
    const currentOriginRegion = originRegionSelect ? (originRegionSelect.value || originRegionSelect.dataset.selectedValue || '') : '';

    const regions = getCountryRegions(nationality);

    if (regionSelect) {
      refillSelect(
        regionSelect,
        regions,
        triggerKey === 'q_nationality' ? '' : currentRegion
      );
    }

    if (originRegionSelect) {
      refillSelect(
        originRegionSelect,
        regions,
        triggerKey === 'q_nationality' ? '' : currentOriginRegion
      );
      originRegionSelect.dataset.selectedValue = originRegionSelect.value || '';
    }

    const activeRegion = regionSelect ? regionSelect.value : '';
    const cities = getRegionCities(nationality, activeRegion);

    if (citySelect) {
      refillSelect(
        citySelect,
        cities,
        triggerKey === 'q_nationality' || triggerKey === 'q_region' ? '' : currentCity
      );
    }
  }

  function applyExclusiveSalimHealth(groupEl){
    if (groupEl.dataset.salimBound === '1') return;
    groupEl.dataset.salimBound = '1';

    const cbs = Array.from(groupEl.querySelectorAll('input[type="checkbox"]'));
    const salim = cbs.find(cb => isSalimValue(cb.value));
    if (!salim) return;

    cbs.forEach(cb => {
      cb.addEventListener('change', function(){
        if (this.checked && isSalimValue(this.value)) {
          cbs.forEach(x => { if (x !== this) x.checked = false; });
        } else if (this.checked && !isSalimValue(this.value)) {
          salim.checked = false;
        }
      });
    });
  }

  function updateKeyUI(qkey, sectionEl){
    const values = getValuesForKey(qkey, sectionEl);

    const otherInput = sectionEl.querySelector('.other-input[data-qkey="'+qkey+'"]');
    if (otherInput) {
      const showOther = values.some(isOtherValue);
      otherInput.style.display = showOther ? 'block' : 'none';
      if (!showOther) otherInput.value = '';
    }

    const extra = sectionEl.querySelector('.qabily-extra[data-qkey="'+qkey+'"]');
    if (extra) {
      const show = values.some(isQabiliValue);
      extra.style.display = show ? 'block' : 'none';

      const tribe = extra.querySelector('.qabily-tribe');
      if (!show && tribe) tribe.value = '';
    }

    if (qkey === 'q_asl') {
      const show = values.some(isQabiliValue);
      const mainSel = sectionEl.querySelector('[data-region-main-select="1"]');
      const dupSel  = sectionEl.querySelector('[data-region-dup-select="1"]');

      if (mainSel && dupSel) {
        if (show) {
          dupSel.value = dupSel.value || mainSel.value || '';
          dupSel.dataset.selectedValue = dupSel.value || '';
        } else {
          dupSel.value = '';
          dupSel.dataset.selectedValue = '';
        }
      }
    }
  }

  function bindRegionSync(sectionEl){
    if (sectionEl.dataset.regionSyncBound === '1') return;
    sectionEl.dataset.regionSyncBound = '1';

    const mainSel = sectionEl.querySelector('[data-region-main-select="1"]');
    const dupSel  = sectionEl.querySelector('[data-region-dup-select="1"]');
    if (!mainSel || !dupSel) return;

    mainSel.addEventListener('change', function(){
      dupSel.value = this.value || '';
      dupSel.dataset.selectedValue = dupSel.value || '';
    });

    dupSel.addEventListener('change', function(){
      mainSel.value = this.value || '';
      dupSel.dataset.selectedValue = this.value || '';
      mainSel.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }

  function updateChildrenVisibility(sectionEl){
    const maritalVals = getValuesForKey('q_marital_status', sectionEl);
    const maritalVal = maritalVals.length ? maritalVals[0] : '';
    const isSingle = isSingleValue(maritalVal);

    const card = sectionEl.querySelector('[data-question-card="q_children_count"]');
    if (!card) return;

    const inputs = card.querySelectorAll('input,select,textarea');

    if (isSingle) {
      card.style.display = 'none';
      inputs.forEach(el => {
        if (el.type === 'checkbox' || el.type === 'radio') {
          el.checked = false;
        } else {
          el.value = '';
        }
      });
    } else {
      card.style.display = '';
    }
  }

  function bindSection(sectionEl){
    if (sectionEl.dataset.bound === '1') {
      const keys = new Set();
      sectionEl.querySelectorAll('[data-qkey]').forEach(el => keys.add(el.getAttribute('data-qkey')));
      keys.forEach(k => updateKeyUI(k, sectionEl));
      updateChildrenVisibility(sectionEl);
      return;
    }

    sectionEl.dataset.bound = '1';

    sectionEl.querySelectorAll('[data-qkey]').forEach(el => {
      const qkey = el.getAttribute('data-qkey');
      el.addEventListener('change', () => {
        updateKeyUI(qkey, sectionEl);
        updateChildrenVisibility(sectionEl);

        if (['q_nationality', 'q_region', 'q_asl'].includes(qkey)) {
          syncLocationFields(sectionEl, qkey);
        }
      });
    });

    sectionEl.querySelectorAll('[data-checkbox-group="health"]').forEach(groupEl => {
      applyExclusiveSalimHealth(groupEl);
    });

    bindRegionSync(sectionEl);

    const keys = new Set();
    sectionEl.querySelectorAll('[data-qkey]').forEach(el => keys.add(el.getAttribute('data-qkey')));
    keys.forEach(k => updateKeyUI(k, sectionEl));
    syncLocationFields(sectionEl);
    updateChildrenVisibility(sectionEl);
  }

  function setSectionEnabled(sectionEl, enabled){
    sectionEl.querySelectorAll('input,select,textarea').forEach(el => el.disabled = !enabled);
  }

  function switchRole(role){
    document.querySelectorAll('.questionnaire-section').forEach(sec => {
      const show = (sec.getAttribute('data-role-section') === role);
      sec.style.display = show ? 'block' : 'none';
      setSectionEnabled(sec, show);
      if (show) bindSection(sec);
    });
  }

  function composePhone(){
    const code = (phoneCountry.value || '+966').trim();
    let local = (phoneLocal.value || '').toString();
    local = local.replace(/\D/g, '');
    if (local.startsWith('0')) local = local.replace(/^0+/, '');
    const full = (code.startsWith('+') ? code : ('+' + code)) + local;
    phoneFull.value = full;
    if (phonePreview) phonePreview.textContent = full || code || '+966';
  }

  function parseOldPhone(){
    const value = (phoneFull.value || '').trim();
    if (!value) return;

    const codes = ['+966', '+965', '+971', '+973', '+974', '+968', '+20'];
    const found = codes.find(code => value.startsWith(code));

    if (found) {
      phoneCountry.value = found;
      phoneLocal.value = value.substring(found.length);
    } else if (value.startsWith('+')) {
      phoneLocal.value = value.replace(/^\+\d{1,4}/, '');
    } else {
      phoneLocal.value = value;
    }
  }

  function syncDerivedName(){
    const candidates = [
      'input[name="questionnaire[q_full_name]"]',
      'input[name="questionnaire[q_name]"]',
      'input[name="questionnaire[name]"]',
      'input[name="questionnaire[full_name]"]'
    ];

    let found = null;

    for (const selector of candidates) {
      const el = document.querySelector(selector);
      if (el) {
        found = el;
        break;
      }
    }

    if (!found) {
      const fallback = Array.from(document.querySelectorAll('.questionnaire-section input[type="text"], .questionnaire-section textarea'))
        .find(el => {
          const name = el.getAttribute('name') || '';
          return /questionnaire\[(q_full_name|q_name|name|full_name)\]/.test(name);
        });

      found = fallback || null;
    }

    if (derivedNameField) {
      derivedNameField.value = found ? (found.value || '').trim() : '';
    }
  }

  function bindNameSync(){
    const selectors = [
      'input[name="questionnaire[q_full_name]"]',
      'input[name="questionnaire[q_name]"]',
      'input[name="questionnaire[name]"]',
      'input[name="questionnaire[full_name]"]'
    ];

    selectors.forEach(selector => {
      const el = document.querySelector(selector);
      if (el) {
        el.addEventListener('input', syncDerivedName);
        el.addEventListener('change', syncDerivedName);
      }
    });

    document.querySelectorAll('.questionnaire-section input, .questionnaire-section textarea, .questionnaire-section select')
      .forEach(el => {
        el.addEventListener('change', syncDerivedName);
        el.addEventListener('input', syncDerivedName);
      });
  }

  phoneCountry.addEventListener('change', composePhone);
  phoneLocal.addEventListener('input', composePhone);
  form.addEventListener('submit', function(){
    syncDerivedName();
    composePhone();
  });

  roleSelect.addEventListener('change', function(){
    switchRole(this.value);
    syncDerivedName();
  });

  parseOldPhone();
  switchRole(roleSelect.value || 'male');
  bindNameSync();
  syncDerivedName();
  composePhone();
});
</script>
@endpush