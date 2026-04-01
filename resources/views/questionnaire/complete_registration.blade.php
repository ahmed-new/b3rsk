@extends('layouts.user')
@section('title', 'إكمال التسجيل')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>

<style>
.qreg-wrapper{background:#fff;border-radius:22px;box-shadow:0 3px 25px rgba(90,147,107,.08);max-width:500px;margin:5rem auto 7rem;padding:36px 26px 30px;text-align:center}.qreg-title{font-size:1.48rem;font-weight:800;color:#245339;margin-bottom:20px}.qreg-form-group{text-align:right;margin-bottom:22px}.qreg-label{display:block;margin-bottom:7px;font-size:1.07rem;color:#245339;font-weight:600}.qreg-input{width:100%;border:1.4px solid #d5dfd8;border-radius:14px;padding:14px 16px;font-size:1rem;color:#234734;background:#f9fbfa;box-sizing:border-box}.qreg-input:focus{border-color:#47884b;outline:none;background:#fff;box-shadow:0 2px 14px rgba(90,147,107,.1)}.qreg-btn{width:100%;background:#5A936B;color:#fff;border:none;border-radius:18px;font-size:1.15rem;padding:15px 0;font-weight:700;cursor:pointer}.qreg-privacy{margin-top:24px;color:#62796a;font-size:.98rem}.qreg-error,.qreg-alert{max-width:480px;margin:18px auto 0;border-radius:13px;padding:13px 18px;text-align:right;font-size:.97rem}.qreg-error{background:#ffeaea;border:1.2px solid #eecece;color:#a12424}.qreg-alert{background:#eef8ef;border:1.2px solid #cfe5d1;color:#245339}.iti{width:100%;direction:ltr;display:block}.qreg-input[type="tel"]{padding-left:90px!important;padding-right:16px!important;direction:ltr!important;text-align:left!important}.phone-error{color:#a12424;font-size:.875rem;margin-top:6px;text-align:right;display:none}.phone-error.show{display:block}.survey-hero-bg{position:relative;background:#5A936B;min-height:180px;display:flex;align-items:center;justify-content:center;flex-direction:column;overflow:hidden}.survey-hero-content{z-index:2;position:relative;color:#fff;text-align:center;max-width:700px;padding:33px 19px 11px;display:flex;flex-direction:column;align-items:center;justify-content:center}.survey-hero-logo{background:#fff;border-radius:99px;margin-bottom:7px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 22px rgba(90,147,107,.1)}.survey-hero-logo img{width:80px;border-radius:13px;object-fit:cover}.survey-hero-desc{font-size:.96rem;color:#f5faef;margin-bottom:.4rem;font-weight:500}.survey-wave{position:absolute;bottom:-2px;left:0;right:0;width:100%;height:38px;z-index:1}@media (max-width:700px){.qreg-wrapper{padding:18px 8px 21px;margin:2.1rem auto 3.7rem}.qreg-title{font-size:1.13rem}.qreg-btn{font-size:1rem;padding:11px 0}}
</style>

<div class="survey-hero-bg">
    <div class="survey-hero-content">
        <div class="survey-hero-logo">
            <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار منصة بعرسك" />
        </div>
        <div class="survey-hero-desc">ادخل بياناتك لاستكمال عملية التسجيل</div>
    </div>
    <svg class="survey-wave" viewBox="0 0 1440 38" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 10C324 40 701 19 1072 6C1277 -6 1385 23 1440 13V38H0V10Z" fill="#fff"/></svg>
</div>

<div class="qreg-wrapper">
    <h1 class="qreg-title">إكمال التسجيل</h1>

    <form method="POST" action="{{ route('questionnaire.completeRegistration.post') }}" id="registrationForm">
        @csrf

        @if($emailEnabled)
            <div class="qreg-form-group">
                <label for="email" class="qreg-label">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="qreg-input" value="{{ old('email') }}" placeholder="example@domain.com" required>
            </div>
        @endif

        <div class="qreg-form-group">
            <label for="phone" class="qreg-label">رقم الواتساب</label>
            <input type="tel" id="phone" name="phone_display" class="qreg-input" value="{{ old('phone_display') }}" placeholder="50 123 4567" required>
            <input type="hidden" name="phone" id="phone_full">
            <div id="phone_error" class="phone-error"></div>
        </div>

        <button type="submit" class="qreg-btn">إكمال التسجيل</button>
    </form>

    <div class="qreg-privacy">جميع معلوماتك سرية ومحمية ولن تظهر لأي طرف آخر</div>
</div>

@if(session('warning'))
<div class="qreg-alert">{{ session('warning') }}</div>
@endif

@if($errors->any())
<div class="qreg-error">
    <ul class="mb-0 ps-4">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');
    const phoneFullInput = document.getElementById('phone_full');
    const phoneError = document.getElementById('phone_error');
    const form = document.getElementById('registrationForm');

    const iti = window.intlTelInput(phoneInput, {
        initialCountry: 'sa',
        onlyCountries: ['sa','bh','ae','kw','qa','om','eg'],
        separateDialCode: true,
        autoPlaceholder: 'polite',
        nationalMode: true,
        formatOnDisplay: true,
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js'
    });

    form.addEventListener('submit', function (e) {
        phoneError.classList.remove('show');
        phoneError.textContent = '';

        if (!iti.isValidNumber()) {
            e.preventDefault();
            phoneError.textContent = 'من فضلك أدخل رقم واتساب صحيح.';
            phoneError.classList.add('show');
            return;
        }

        phoneFullInput.value = iti.getNumber();
    });
});
</script>
@endsection
