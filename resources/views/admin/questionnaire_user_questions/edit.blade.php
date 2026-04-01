@extends('layouts.admin')
@section('title', 'تعديل السؤال')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>

/* wrapper */

.form-wrapper{
max-width:820px;
margin:30px auto;
padding:0 20px;
}

/* card */

.form-card{
background:rgba(255,255,255,.75);
backdrop-filter:blur(12px);
border-radius:16px;
padding:40px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* header */

.form-header{
text-align:center;
margin-bottom:36px;
}

.form-header h1{
font-size:1.8rem;
font-weight:700;
margin-bottom:6px;
}

.form-header p{
color:#6b7280;
}

/* form */

.form-group{
margin-bottom:26px;
}

.form-group label{
display:block;
font-weight:700;
margin-bottom:8px;
}

.form-group label i{
color:#16a34a;
margin-left:6px;
}

/* inputs */

.form-input,
.form-select,
.form-textarea{

width:100%;
padding:14px 16px;
border-radius:10px;
border:1px solid #e5e7eb;
font-size:15px;
transition:.2s;
background:#fff;

}

.form-input:focus,
.form-select:focus,
.form-textarea:focus{

outline:none;
border-color:#16a34a;
box-shadow:0 0 0 3px rgba(34,197,94,.15);

}

.form-textarea{
min-height:110px;
resize:vertical;
}

.helper-text{
font-size:13px;
color:#6b7280;
margin-top:4px;
display:block;
}

/* checkbox */

.checkbox-group{
display:flex;
align-items:center;
gap:10px;
background:#f9fafb;
padding:14px;
border-radius:10px;
cursor:pointer;
}

.checkbox-group input{
width:20px;
height:20px;
accent-color:#16a34a;
}

/* alerts */

.alert{
padding:14px;
border-radius:8px;
margin-bottom:20px;
}

.alert-success{
background:#dcfce7;
color:#166534;
}

.alert-error{
background:#fee2e2;
color:#7f1d1d;
}

/* locked notice */

.locked-notice{
background:#fffbeb;
border:1px solid #fde68a;
border-radius:10px;
padding:14px;
margin-bottom:20px;
display:flex;
gap:10px;
align-items:center;
}

.locked-notice i{
color:#d97706;
}

/* info */

.info-box{
background:#ecfdf5;
border:1px solid #86efac;
border-radius:10px;
padding:14px;
margin-bottom:20px;
display:flex;
gap:10px;
align-items:center;
}

.info-box i{
color:#16a34a;
}

/* actions */

.form-actions{

display:flex;
gap:12px;
justify-content:flex-end;
margin-top:34px;
border-top:1px solid #e5e7eb;
padding-top:24px;

}

/* buttons */

.btn{
padding:12px 26px;
border-radius:10px;
font-weight:600;
border:none;
cursor:pointer;
display:inline-flex;
align-items:center;
gap:8px;
transition:.2s;
}

.btn-primary{
background:linear-gradient(135deg,#16a34a,#22c55e);
color:white;
}

.btn-primary:hover{
transform:translateY(-2px);
box-shadow:0 8px 18px rgba(0,0,0,.15);
}

.btn-secondary{
background:#e5e7eb;
color:#374151;
}

.btn-secondary:hover{
background:#d1d5db;
}

.btn-danger-outline{
border:1px solid #ef4444;
color:#ef4444;
background:transparent;
}

.btn-danger-outline:hover{
background:#ef4444;
color:white;
}

/* delete section */

.delete-section{
margin-top:36px;
background:#fef2f2;
border:1px solid #fecaca;
border-radius:12px;
padding:20px;
}

.delete-section h3{
margin-bottom:10px;
color:#7f1d1d;
}

/* input type info */

.input-type-info{
display:none;
background:#ecfdf5;
border:1px solid #86efac;
padding:10px 14px;
border-radius:8px;
margin-top:10px;
}

.input-type-info.show{
display:block;
}

</style>


<div class="form-wrapper">

<div class="form-card">

<div class="form-header">

<h1>
<i class="fas fa-edit"></i>
تعديل السؤال
</h1>

<p>تحديث بيانات السؤال</p>

</div>


@if(session('success'))
<div class="alert alert-success">
<i class="fas fa-check-circle"></i>
{{ session('success') }}
</div>
@endif


@if($errors->any())
<div class="alert alert-error">
<i class="fas fa-exclamation-circle"></i>
@foreach($errors->all() as $error)
<div>• {{ $error }}</div>
@endforeach
</div>
@endif


<div class="locked-notice">
<i class="fas fa-lock"></i>
<strong>ملاحظة:</strong>
لا يمكن تغيير نوع أو مفتاح السؤال بعد الإنشاء
</div>


<div class="info-box">
<i class="fas fa-arrows-alt"></i>
يمكنك تغيير ترتيب السؤال من صفحة الأسئلة بالسحب والإفلات
</div>


<form method="POST" action="{{ route('admin.questionnaire_user_questions.update',$question->id) }}">
@csrf
@method('PUT')


<div class="form-group">

<label>
<i class="fas fa-users"></i>
نوع السؤال
</label>

<select class="form-select" disabled>
<option>
{{ $question->type == 'male' ? 'رجال' : ($question->type == 'female' ? 'نساء' : 'وسطاء') }}
</option>
</select>

<input type="hidden" name="type" value="{{ $question->type }}">

</div>


<div class="form-group">

<label>
<i class="fas fa-key"></i>
مفتاح السؤال
</label>

<input
class="form-input"
value="{{ $question->question_key }}"
disabled
style="background:#f3f4f6;color:#6b7280">

<input type="hidden" name="question_key" value="{{ $question->question_key }}">

</div>


<div class="form-group">

<label>
<i class="fas fa-question-circle"></i>
نص السؤال
</label>

<textarea
name="text"
class="form-textarea"
required>{{ old('text',$question->text) }}</textarea>

</div>


<div class="form-group">

<label>
<i class="fas fa-keyboard"></i>
نوع الإدخال
</label>

<select name="input_type" id="input_type" class="form-select" required>

<option value="text" {{ old('input_type',$question->input_type)=='text'?'selected':'' }}>نص</option>
<option value="number" {{ old('input_type',$question->input_type)=='number'?'selected':'' }}>رقم</option>
<option value="date" {{ old('input_type',$question->input_type)=='date'?'selected':'' }}>تاريخ</option>
<option value="email" {{ old('input_type',$question->input_type)=='email'?'selected':'' }}>بريد إلكتروني</option>
<option value="tel" {{ old('input_type',$question->input_type)=='tel'?'selected':'' }}>هاتف</option>
<option value="password" {{ old('input_type',$question->input_type)=='password'?'selected':'' }}>كلمة مرور</option>
<option value="select" {{ old('input_type',$question->input_type)=='select'?'selected':'' }}>قائمة</option>
<option value="radio" {{ old('input_type',$question->input_type)=='radio'?'selected':'' }}>اختيار واحد</option>
<option value="checkbox" {{ old('input_type',$question->input_type)=='checkbox'?'selected':'' }}>اختيار متعدد</option>

</select>

<div id="input-type-hint" class="input-type-info"></div>

</div>


<div class="form-group" id="options-group">

<label>
<i class="fas fa-list"></i>
خيارات الإجابة
</label>

<input
name="options"
id="options-input"
class="form-input"
value="{{ old('options',$optionsString ?? '') }}">

</div>


<div class="form-group">

<div class="checkbox-group">

<input
type="checkbox"
name="is_required"
value="1"
{{ old('is_required',$question->is_required)?'checked':'' }}>

<label>
<i class="fas fa-asterisk"></i>
سؤال مطلوب
</label>

</div>

</div>


<div class="form-group">

<div class="checkbox-group">

<input
type="checkbox"
name="is_active"
value="1"
{{ old('is_active',$question->is_active)?'checked':'' }}>

<label>
<i class="fas fa-toggle-on"></i>
سؤال نشط
</label>

</div>

</div>


<div class="form-actions">

<a
href="{{ route('admin.questionnaire_user_questions.index') }}"
class="btn btn-secondary">

<i class="fas fa-times"></i>
إلغاء

</a>


<button type="submit" class="btn btn-primary">

<i class="fas fa-save"></i>
حفظ التعديلات

</button>

</div>

</form>


<div class="delete-section">

<h3>
<i class="fas fa-trash-alt"></i>
حذف السؤال
</h3>

<p>سيتم حذف السؤال نهائياً ولا يمكن التراجع</p>

<form
method="POST"
action="{{ route('admin.questionnaire_user_questions.destroy',$question->id) }}"
onsubmit="return confirm('هل أنت متأكد من حذف السؤال؟')">

@csrf
@method('DELETE')

<button type="submit" class="btn btn-danger-outline">

<i class="fas fa-trash-alt"></i>
حذف السؤال

</button>

</form>

</div>

</div>
</div>


<script>

const inputTypeHints = {
text:'حقل نصي',
number:'حقل رقمي',
date:'اختيار تاريخ',
email:'بريد إلكتروني',
tel:'رقم هاتف',
password:'كلمة مرور',
select:'اختيار من قائمة',
radio:'اختيار واحد',
checkbox:'اختيار متعدد'
};

const inputTypeEl=document.getElementById('input_type');
const hintEl=document.getElementById('input-type-hint');

function updateDisplay(){

const type=inputTypeEl.value;

hintEl.innerHTML='<i class="fas fa-info-circle"></i> '+inputTypeHints[type];
hintEl.classList.add('show');

}

inputTypeEl.addEventListener('change',updateDisplay);
updateDisplay();

</script>

@endsection