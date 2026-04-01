
@php
    $type = request('type', 'contact'); // default = اتصل بنا
@endphp



@extends('layouts.user')
@section('title', 'اتصل بنا - منصة بعرسك')
@section('content')

<!-- استدعاء خط Cairo من Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Cairo', sans-serif !important;
}

.contact-hero-bg {
  position: relative; background: #5A936B;
  min-height: 170px;
  display: flex; align-items: center; justify-content: center;
  flex-direction: column; overflow: hidden;
}
.contact-hero-content {
  z-index:2; position:relative; color:#fff; text-align:center;
  max-width:700px; padding: 35px 19px 15px 19px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.contact-hero-logo {
  background: #fff; border-radius: 99px;  margin-bottom: 7px;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 3px 22px rgba(90,147,107,0.10);
}
.contact-hero-logo img { width:100px;  border-radius:14px; object-fit:cover; }
.contact-hero-title {
  font-size: 2rem; font-weight:800; letter-spacing:0.5px; color: #eafbdf; margin-top: 0.4rem; margin-bottom: 0.5rem;
}
.contact-hero-desc {
  font-size: 1.01rem; color: #f4f9f6; margin-bottom: 2rem; font-weight: 500;
}
.contact-wave {
  position: absolute; bottom: -2px; left:0; right:0; width:100%; height:48px; z-index:1;
}

.contact-switch {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 18px;
}

.contact-switch a {
  padding: 8px 16px;
  border-radius: 20px;
  text-decoration: none;
  font-size: 0.95rem;
  font-weight: 600;
  border: 1px solid #5A936B;
  color: #245339;
  background: #f7fbf9;
}

.contact-switch a.active {
  background: #5A936B;
  color: #fff;
}

@media (max-width:600px){
  .contact-hero-content{padding:16vw 2vw 7vw 2vw;}
  .contact-hero-logo {width:39px;height:39px;}
  .contact-hero-title {font-size:1.2rem;}
  .contact-wave{height:28px;}
}

.contact-section-main {
  background: #fff; border-radius: 15px;
  box-shadow: 0 2px 14px rgba(2, 27, 10, 0.09);
  max-width: 600px; margin: -33px auto 34px auto;
  padding: 27px 18px 18px 18px; position:relative; z-index:2;
}
.section-title {
  font-size: 1.22rem; color: #245339; font-weight:700;
  margin-bottom: 1rem; text-align: right;
}
.section-desc {
  font-size: .98rem; line-height: 1.6; color: #324a33;
  margin-bottom: 1.4rem; text-align: right;
}
.form-group-label {
  margin-bottom: 7px; font-weight: 600; color: #245339; text-align:right; display:block;
}
.form-control {
  padding: 17px; margin-bottom: 15px; border: 1.1px solid #d0dfd5;
  border-radius: 7px; font-size: 1rem; transition: border-color 0.17s;
  background: #f7fbf9; width: 90%; color:#245339;
}
.form-control:focus { border-color: #5A936B; outline:none; background: #fff; }
.contact-btn {
  background-color: #5A936B; color: white;
  padding: 13px 20px; border: none; border-radius: 9px;
  cursor: pointer; font-weight: 700; font-size: 1.08rem;
  transition: background-color 0.2s;
  box-shadow: 0 1px 8px rgba(90,147,107,0.09);
  margin-top: 1px;
}
.contact-btn:hover, .contact-btn:focus {
  background-color: #47884b;
}

.alert-message {
  padding: 12px 14px;
  border-radius: 8px;
  margin-bottom: 15px;
  font-size: 0.95rem;
  line-height: 1.5;
}

.alert-success {
  background-color: #eafbdf;
  border: 1px solid #5A936B;
  color: #245339;
}

.alert-error {
  background-color: #ffe5e5;
  border: 1px solid #e53e3e;
  color: #7b1515;
}

@media (max-width: 768px) {
  .contact-section-main {
    padding: 14px 7px 17px 7px;
  }
  .form-control, .contact-btn {
    font-size: 1rem;
  }
}
</style>

<div class="contact-hero-bg">
  <div class="contact-hero-content">
      <div class="contact-hero-logo">
          <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار منصة بعرسك" />
      </div>
      <div class="contact-hero-title">اتصل بنا</div>
      <div class="contact-hero-desc">
          للتواصل مع إدارة المنصة أو للإستفسار عن الخدمات والاشتراك، يرجى تعبئة النموذج التالي وسيتم الرد عليك فورًا.
      </div>
  </div>
  <svg class="contact-wave" viewBox="0 0 1440 48" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 14C211.5 54 498.5 38 900 14C1301.5 -10 1354.5 47.5 1440 33V48H0V14Z" fill="#fff"/></svg>
</div>

<!-- <div class="contact-section-main">
  <h1 class="section-title">التواصل مع الإدارة</h1>
  <p class="section-desc">
    يرجى ملء النموذج التالي للتواصل معنا. سنتواصل معكم بأسرع وقت ممكن.
  </p>
  <form action="#" method="POST" novalidate>
    @csrf
    <label for="name" class="form-group-label">الاسم:</label>
    <input type="text" id="name" name="name" value="" class="form-control" />

    <label for="email" class="form-group-label">البريد الإلكتروني:</label>
    <input type="email" id="email" name="email" value="" class="form-control" />

    <label for="phone" class="form-group-label">رقم الهاتف:</label>
    <input type="tel" id="phone" name="phone" value="" class="form-control" />

    <label for="message" class="form-group-label">رسالة:</label>
    <textarea id="message" name="message" rows="5" class="form-control"></textarea>

    <button type="submit" class="contact-btn">إرسال</button>
  </form>
</div> -->

<div class="contact-section-main">
  <div class="contact-switch">
      <a href="{{ route('contact', ['type' => 'contact']) }}"
         class="{{ $type === 'contact' ? 'active' : '' }}">
          اتصل بنا
      </a>
      <a href="{{ route('contact', ['type' => 'suggestion']) }}"
         class="{{ $type === 'suggestion' ? 'active' : '' }}">
          أضف اقتراح
      </a>
  </div>

  <!--------------------------------------------->
  {{-- رسائل النجاح / الخطأ --}}
@if(session('success'))
    <div class="alert-message alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-message alert-error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-message alert-error">
        <ul style="margin: 0; padding-right: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

  <!-------------------------------------------->

  @if($type === 'contact')
      <h1 class="section-title">التواصل مع الإدارة</h1>
      <p class="section-desc">
          يرجى ملء النموذج التالي للتواصل معنا. سنتواصل معكم بأسرع وقت ممكن.
      </p>

      <!-- <form action="#" method="POST" novalidate enctype="multipart/form-data">
        @csrf -->

   <form action="{{ route('contact.form.send') }}" method="POST" novalidate enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="type" value="contact">
        <label for="name" class="form-group-label">الاسم:</label>
        <input type="text" id="name" name="name" value="" class="form-control" />

        <label for="email" class="form-group-label">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" value="" class="form-control" />

        <label for="phone" class="form-group-label">رقم الهاتف:</label>
        <input type="tel" id="phone" name="phone" value="" class="form-control" />

        <label for="message" class="form-group-label">رسالة:</label>
        <textarea id="message" name="message" rows="5" class="form-control"></textarea>

        <!-- انبوت ملف / صورة -->
        <label for="attachment" class="form-group-label">إرفاق ملف أو صورة (اختياري):</label>
        <input type="file" id="attachment" name="attachment" class="form-control" />

        <button type="submit" class="contact-btn">إرسال</button>
      </form>

  @elseif($type === 'suggestion')
      <h1 class="section-title">أضف اقتراحك</h1>
      <p class="section-desc">
          نرحب بكل اقتراحاتكم لتطوير المنصة وتحسين التجربة. شاركونا أفكاركم عبر النموذج التالي.
      </p>

      <!-- <form action="#" method="POST" novalidate>
        @csrf -->
   <form action="{{ route('contact.form.send') }}" method="POST" novalidate>
        @csrf
        <input type="hidden" name="type" value="suggestion">
        <label for="name_s" class="form-group-label">الاسم (اختياري):</label>
        <input type="text" id="name_s" name="name" class="form-control" />

        <label for="email_s" class="form-group-label">البريد الإلكتروني (للمتابعة):</label>
        <input type="email" id="email_s" name="email" class="form-control" />

        <label for="type_s" class="form-group-label">نوع الاقتراح:</label>
        <select id="type_s" name="suggestion_type" class="form-control">
            <option value="feature">ميزة جديدة</option>
            <option value="improvement">تحسين على خدمة حالية</option>
            <option value="bug">مشكلة أو عطل</option>
            <option value="other">أخرى</option>
        </select>

        <label for="message_s" class="form-group-label">نص الاقتراح:</label>
        <textarea id="message_s" name="message" rows="6" class="form-control"></textarea>

        <button type="submit" class="contact-btn">إرسال الاقتراح</button>
      </form>
  @endif
</div>


@endsection
