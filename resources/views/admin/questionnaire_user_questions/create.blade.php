@extends('layouts.admin')
@section('title', 'إضافة سؤال جديد')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
.form-wrapper{
    max-width: 860px;
    margin: 30px auto;
    padding: 0 20px;
}

.form-card{
    background: rgba(255,255,255,.78);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.45);
    border-radius: 22px;
    padding: 38px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.10);
}

.form-header{
    text-align: center;
    margin-bottom: 30px;
}

.form-header h1{
    font-size: 2rem;
    color: #0f172a;
    margin-bottom: 8px;
    font-weight: 800;
}

.form-header p{
    color: #64748b;
    font-size: 1rem;
    margin: 0;
}

.info-box{
    background: linear-gradient(135deg, rgba(236,253,245,.95), rgba(220,252,231,.92));
    border: 1px solid rgba(34,197,94,.22);
    border-radius: 16px;
    padding: 16px 18px;
    margin-bottom: 24px;
    color: #166534;
    box-shadow: 0 8px 20px rgba(34,197,94,.08);
}

.info-box i{
    color: #16a34a;
    margin-left: 8px;
}

.alert{
    padding: 16px 18px;
    border-radius: 14px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-weight: 500;
}

.alert-error{
    background: rgba(254,226,226,.95);
    color: #7f1d1d;
    border: 1px solid rgba(239,68,68,.18);
}

.form-group{
    margin-bottom: 24px;
}

.form-group label{
    display: block;
    font-weight: 800;
    margin-bottom: 10px;
    color: #0f172a;
    font-size: 1rem;
}

.form-group label i{
    color: #16a34a;
    margin-left: 8px;
}

.required-mark{
    color: #dc2626;
    margin-right: 4px;
}

.helper-text{
    display: block;
    font-size: 0.88rem;
    color: #64748b;
    margin-top: 8px;
    line-height: 1.6;
}

.form-input,
.form-select,
.form-textarea{
    width: 100%;
    padding: 14px 16px;
    border: 1px solid rgba(203,213,225,.9);
    border-radius: 14px;
    font-size: 1rem;
    transition: all .22s ease;
    font-family: inherit;
    background: rgba(255,255,255,.96);
    color: #0f172a;
    box-shadow: inset 0 1px 2px rgba(15,23,42,.03);
}

.form-input::placeholder,
.form-textarea::placeholder{
    color: #94a3b8;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus{
    outline: none;
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    background: #fff;
}

.form-textarea{
    min-height: 120px;
    resize: vertical;
}

.checkbox-group{
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 18px;
    background: rgba(248,250,252,.95);
    border: 1px solid rgba(203,213,225,.7);
    border-radius: 16px;
    cursor: pointer;
    transition: all .2s ease;
}

.checkbox-group:hover{
    background: rgba(240,253,244,.95);
    border-color: rgba(34,197,94,.22);
}

.checkbox-group input[type="checkbox"]{
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: #16a34a;
    flex-shrink: 0;
}

.checkbox-group label{
    margin: 0;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
}

.checkbox-group label i{
    color: #16a34a;
    margin-left: 8px;
}

.input-type-info{
    display: none;
    margin-top: 12px;
    padding: 14px 16px;
    background: linear-gradient(135deg, rgba(236,253,245,.96), rgba(240,253,244,.94));
    border: 1px solid rgba(34,197,94,.20);
    border-radius: 14px;
    color: #166534;
    line-height: 1.7;
}

.input-type-info.show{
    display: block;
}

.input-type-info i{
    color: #16a34a;
    margin-left: 8px;
}

.form-actions{
    display: flex;
    gap: 14px;
    justify-content: flex-end;
    margin-top: 34px;
    padding-top: 28px;
    border-top: 1px solid rgba(226,232,240,.9);
}

.btn{
    padding: 13px 28px;
    border-radius: 14px;
    border: none;
    font-weight: 800;
    font-size: 1rem;
    cursor: pointer;
    transition: all .22s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
}

.btn-primary{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    box-shadow: 0 12px 28px rgba(34,197,94,.24);
}

.btn-primary:hover{
    transform: translateY(-2px);
    box-shadow: 0 16px 34px rgba(34,197,94,.30);
}

.btn-secondary{
    background: rgba(226,232,240,.9);
    color: #334155;
}

.btn-secondary:hover{
    background: rgba(203,213,225,.95);
    transform: translateY(-1px);
}

@media (max-width: 768px){
    .form-wrapper{
        padding: 0 14px;
        margin: 20px auto;
    }

    .form-card{
        padding: 22px 18px;
        border-radius: 18px;
    }

    .form-header h1{
        font-size: 1.55rem;
    }

    .form-actions{
        flex-direction: column-reverse;
    }

    .btn{
        width: 100%;
    }
}
</style>

<div class="form-wrapper">
    <div class="form-card">
        <div class="form-header">
            <h1><i class="fas fa-plus-circle"></i> إضافة سؤال جديد</h1>
            <p>أضف سؤالًا جديدًا إلى استبيان المستخدمين بنفس تنسيق لوحة التحكم الموحد</p>
        </div>

        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            <strong>ملاحظة:</strong> سيتم إضافة السؤال في نهاية القائمة. يمكنك ترتيب الأسئلة لاحقاً بالسحب والإفلات من الصفحة الرئيسية.
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.questionnaire_user_questions.store') }}" id="questionForm">
            @csrf

            <div class="form-group">
                <label for="type">
                    <i class="fas fa-users"></i>
                    <span class="required-mark">*</span>
                    نوع السؤال
                </label>
                <select name="type" id="type" class="form-select" required>
                    <option value="male" {{ old('type') == 'male' ? 'selected' : '' }}>رجال</option>
                    <option value="female" {{ old('type') == 'female' ? 'selected' : '' }}>نساء</option>
                    <option value="mediator" {{ old('type') == 'mediator' ? 'selected' : '' }}>وسطاء</option>
                </select>
                <small class="helper-text">لا يمكن تغيير نوع السؤال بعد الإنشاء.</small>
            </div>

            <div class="form-group">
                <label for="question_key">
                    <i class="fas fa-key"></i>
                    <span class="required-mark">*</span>
                    مفتاح السؤال
                </label>
                <input type="text"
                       name="question_key"
                       id="question_key"
                       class="form-input"
                       value="{{ old('question_key') }}"
                       placeholder="q_full_name"
                       pattern="[a-z_]+"
                       required>
                <small class="helper-text">
                    أحرف إنجليزية صغيرة وشرطة سفلية فقط (مثال: q_age)
                </small>
            </div>

            <div class="form-group">
                <label for="text">
                    <i class="fas fa-question-circle"></i>
                    <span class="required-mark">*</span>
                    نص السؤال
                </label>
                <textarea name="text"
                          id="text"
                          class="form-textarea"
                          required
                          placeholder="ما هو اسمك الكامل؟">{{ old('text') }}</textarea>
            </div>

            <div class="form-group">
                <label for="input_type">
                    <i class="fas fa-keyboard"></i>
                    <span class="required-mark">*</span>
                    نوع الإدخال
                </label>
                <select name="input_type" id="input_type" class="form-select" required>
                    <option value="text" {{ old('input_type') == 'text' ? 'selected' : '' }}>نص حر</option>
                    <option value="number" {{ old('input_type') == 'number' ? 'selected' : '' }}>رقم</option>
                    <option value="date" {{ old('input_type') == 'date' ? 'selected' : '' }}>تاريخ</option>
                    <option value="email" {{ old('input_type') == 'email' ? 'selected' : '' }}>بريد إلكتروني</option>
                    <option value="tel" {{ old('input_type') == 'tel' ? 'selected' : '' }}>رقم هاتف</option>
                    <option value="password" {{ old('input_type') == 'password' ? 'selected' : '' }}>كلمة مرور</option>
                    <option value="select" {{ old('input_type') == 'select' ? 'selected' : '' }}>قائمة منسدلة (اختيار واحد)</option>
                    <option value="radio" {{ old('input_type') == 'radio' ? 'selected' : '' }}>أزرار اختيار (اختيار واحد)</option>
                    <option value="checkbox" {{ old('input_type') == 'checkbox' ? 'selected' : '' }}>مربعات اختيار (اختيار متعدد)</option>
                </select>
                <div id="input-type-hint" class="input-type-info"></div>
            </div>

            <div class="form-group" id="options-group">
                <label for="options">
                    <i class="fas fa-list"></i>
                    خيارات الإجابة
                </label>
                <input type="text"
                       name="options"
                       id="options"
                       class="form-input"
                       value="{{ old('options') }}"
                       placeholder="خيار 1, خيار 2, خيار 3">
                <small class="helper-text">افصل بين الخيارات بفاصلة (,)</small>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox"
                           name="is_required"
                           id="is_required"
                           value="1"
                           {{ old('is_required') ? 'checked' : '' }}>
                    <label for="is_required">
                        <i class="fas fa-asterisk"></i>
                        سؤال مطلوب
                    </label>
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox"
                           name="is_active"
                           id="is_active"
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}>
                    <label for="is_active">
                        <i class="fas fa-toggle-on"></i>
                        سؤال نشط
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.questionnaire_user_questions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    حفظ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const inputTypeHints = {
    text: 'حقل نصي حر - يسمح بإدخال أي نص',
    number: 'حقل رقمي - يقبل الأرقام فقط',
    date: 'أداة اختيار التاريخ',
    email: 'حقل بريد إلكتروني مع التحقق',
    tel: 'حقل رقم هاتف',
    password: 'حقل كلمة مرور (مخفي)',
    select: 'قائمة منسدلة - اختيار واحد فقط - يجب إدخال الخيارات',
    radio: 'أزرار اختيار - اختيار واحد فقط - يجب إدخال الخيارات',
    checkbox: 'مربعات اختيار - يسمح باختيار متعدد - يجب إدخال الخيارات'
};

const inputTypeEl = document.getElementById('input_type');
const hintEl = document.getElementById('input-type-hint');
const optionsGroup = document.getElementById('options-group');
const optionsInput = document.getElementById('options');

function updateDisplay() {
    const type = inputTypeEl.value;
    hintEl.innerHTML = `<i class="fas fa-info-circle"></i> ${inputTypeHints[type]}`;
    hintEl.classList.add('show');

    const needsOptions = ['select', 'radio', 'checkbox'].includes(type);
    optionsGroup.style.display = needsOptions ? 'block' : 'none';
    optionsInput.required = needsOptions;
}

inputTypeEl.addEventListener('change', updateDisplay);
updateDisplay();

document.getElementById('question_key').addEventListener('input', function() {
    this.value = this.value.toLowerCase().replace(/[^a-z_]/g, '');
});
</script>
@endsection