@extends('layouts.user')
@section('title', 'تحقق من رمز التحقق')
@section('content')
<style>
.container-form{background:#f9fafb;max-width:420px;margin:4rem auto 6rem;border-radius:14px;box-shadow:0 2px 12px rgba(90,147,107,.1);text-align:center;box-sizing:border-box;padding:28px 22px}.page-title{color:#245339;font-weight:700;font-size:1.9rem;margin-bottom:18px}.alert-success,.alert-warning{border-radius:7px;padding:12px 18px;font-weight:700;margin-bottom:18px;text-align:center}.alert-success{background:#e5fbe6;color:#245339}.alert-warning{background:#fff6df;color:#7a5b00}.error-list{background:#fdecea;color:#d63333;font-weight:600;border-radius:10px;padding:16px 24px;margin-bottom:18px;text-align:right}.form-label{display:block;font-weight:600;color:#245339;text-align:right;margin-bottom:6px}.form-control{width:100%;padding:10px 14px;border:1px solid #e5e5e5;border-radius:10px;font-size:1rem;background:#f6f9f7;color:#24392C;box-sizing:border-box}.form-control:focus{border-color:#5A936B;outline:none}.btn-primary,.btn-secondary{border:none;border-radius:10px;font-weight:700;font-size:1.05rem;padding:14px 0;width:100%;cursor:pointer;box-sizing:border-box}.btn-primary{background:#5A936B;color:#fff!important}.btn-secondary{background:#eef4ef;color:#245339!important;margin-top:12px}.otp-help{color:#5d6f62;font-size:.95rem;margin-bottom:18px}.survey-hero-bg{position:relative;background:#5A936B;min-height:180px;display:flex;align-items:center;justify-content:center;flex-direction:column;overflow:hidden}.survey-hero-content{z-index:2;position:relative;color:#fff;text-align:center;max-width:700px;padding:33px 19px 11px;display:flex;flex-direction:column;align-items:center;justify-content:center}.survey-hero-logo{background:#fff;border-radius:99px;margin-bottom:7px;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 22px rgba(90,147,107,.1)}.survey-hero-logo img{width:80px;border-radius:13px;object-fit:cover}.survey-hero-desc{font-size:.96rem;color:#f5faef;margin-bottom:.4rem;font-weight:500}.survey-wave{position:absolute;bottom:-2px;left:0;right:0;width:100%;height:38px;z-index:1}
</style>

<div class="survey-hero-bg">
  <div class="survey-hero-content">
      <div class="survey-hero-logo"><img src="{{ asset('images/logo-b3rsk.jpg') }}" alt="شعار منصة بعرسك" /></div>
      <div class="survey-hero-desc">ادخل رمز التحقق الخاص بك لإكمال التفعيل</div>
  </div>
  <svg class="survey-wave" viewBox="0 0 1440 38" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 10C324 40 701 19 1072 6C1277 -6 1385 23 1440 13V38H0V10Z" fill="#fff"/></svg>
</div>

<div class="container-form">
    <h1 class="page-title">ادخل رمز التحقق</h1>
    <div class="otp-help">لو لم يصلك الكود، استخدم زر إعادة الإرسال.</div>

    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('warning'))<div class="alert-warning">{{ session('warning') }}</div>@endif

    @if($errors->any())
    <div class="error-list" role="alert">
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('auth.verifyOtp.post') }}">
        @csrf
        <div class="mb-4">
            <label for="otp_code" class="form-label">رمز التحقق</label>
            <input type="text" id="otp_code" name="otp_code" maxlength="6" class="form-control" required autofocus>
        </div>
        <button type="submit" class="btn-primary">تحقق</button>
    </form>

    <form method="POST" action="{{ route('auth.resendOtp') }}">
        @csrf
        <button type="submit" class="btn-secondary">إعادة إرسال الكود</button>
    </form>
</div>
@endsection
