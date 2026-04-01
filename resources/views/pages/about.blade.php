@extends('layouts.user')
@section('title', 'من نحن - منصة بعرسك')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Cairo', sans-serif !important;
}

.aboutus-hero-bg {
  position: relative; background: #5A936B;
  min-height: 320px; display: flex;
  flex-direction: column; align-items: center; justify-content: center;
  overflow: hidden;
}
.aboutus-wave {
  position: absolute; bottom: -2px; left:0; right:0; width:100%; height:91px; z-index:1;
}
.aboutus-hero-content {
  z-index:2; position:relative; color:#fff; text-align:center;  max-width:920px; margin:auto; padding: 48px 24px 30px 24px;
  display: flex; flex-direction: column; align-items: center; justify-content:center;
}
.aboutus-hero-logo {
  background: #fff; border-radius: 999px; width: 108px;  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 3px 22px rgba(90,147,107,0.15); margin-bottom: 17px;
}
.aboutus-hero-logo img {  height:82px; border-radius:18px; object-fit:cover; }
.aboutus-hero-title {
  font-size: 2.7rem; font-weight:900; letter-spacing:0.6px; color: #eafbdf; margin-bottom: 1.3rem; margin-top:0.6rem;
}
.aboutus-hero-desc {
  font-size: 1.18rem; color: #f0fdec;
  margin-bottom: 2.1rem; line-height:1.85;
  font-weight: 500; max-width: 680px;
}
@media (max-width:600px) {
  .aboutus-hero-content{padding:16vw 2vw 7vw 2vw;}
  .aboutus-hero-logo {width:62px; height:62px;}
  .aboutus-hero-title{font-size:1.4rem;}
  .aboutus-hero-desc{font-size:.93rem;}
  .aboutus-wave{height:49px;}
}
.aboutus-section-main {
  background: #fff; border-radius: 19px;
  box-shadow: 0 2px 16px rgba(90,147,107,0.09);
  max-width: 900px; margin: -46px auto 40px auto;
  padding: 40px 18px 28px 18px; position:relative; z-index:2;
}
.section-title {
  font-size: 1.35rem;
  color: #245339;
  font-weight: 700;
  margin-bottom: 1rem; text-align:right;
}
.section-desc {
  font-size: 1.07rem; line-height: 1.8; color: #335444;
  margin-bottom: 2rem; text-align:right;
}
.service-list {
  display: grid; gap: .93rem; padding: 0; list-style: none;
}
.service-card {
  background: linear-gradient(90deg,#f1f8f3 77%,#eafbdf 100%);
  border-radius: 14px;
  padding: 15px 18px; box-shadow: 0 2px 8px rgba(90,147,107,0.09);
  color: #246b39; font-weight: 670;
  font-size: 1.03rem; text-align: right; margin:0;
  display: flex; gap: 10px; align-items: center;
}
.service-card i {font-size:1.2rem; color:#5A936B;}
@media (max-width:700px) {
  .aboutus-section-main{padding: 11px 2vw 13px 2vw;}
  .section-title{font-size:1.08rem;}
  .service-card{font-size:0.95rem;}
}
</style>

<div class="aboutus-hero-bg">
  <div class="aboutus-hero-content">
      <div class="aboutus-hero-logo">
          <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار منصة بعرسك">
      </div>
      <div class="aboutus-hero-title">من نحن</div>
      <div class="aboutus-hero-desc">
          منصة بعرسك تجربة رقمية عصرية تجمع بين قيم المجتمع السعودي الأصيل وراحة التقنية!<br>
      </div>
  </div>
  <svg class="aboutus-wave" viewBox="0 0 1440 91" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 33C183.5 90 405.5 64 720 33C1034.5 2 1264 82.5 1440 63.5V91H0V33Z" fill="#fff"/></svg>
</div>
<div class="aboutus-section-main">
  <h1 class="section-title">عن منصة بعرسك</h1>
  <p class="section-desc">
    منصة بعرسك هي منصة سعودية متخصصة في التوافق للزواج التقليدي بأسلوب مهني يعتمد على مبادئ الشريعة والعادات والتقاليد والخصوصية.<br>
    نعمل على تقريب المسافات بين العائلات المحافظة والباحثة عن الرجل الكفؤ، عبر نموذج تشغيلي واضح ينظم عمل الخطابات ويعيد إحياء التقاليد بشكل عصري.
  </p>
  <ul class="service-list">
      <li class="service-card"><i class="fas fa-heart"></i> النية الصادقة: الزواج فقط.</li>
      <li class="service-card"><i class="fas fa-user-shield"></i> إشراف إداري: مختصين راجعوا آلياتنا وسياساتنا لضمان الانضباط الشرعي.</li>
      <li class="service-card"><i class="fas fa-user-friends"></i> مديرة حساب لتيسير العملية بلباقة واحترام، مع حفظ خصوصية الطرفين خلال مرحلة التوافق والخطوبة.</li>
      <li class="service-card"><i class="fas fa-users"></i> إشراك العائلة/الولي في الوقت المناسب: ننقل تقاليدنا المعتبرة إلى تجربة رقمية عصرية ومنضبطة.</li>
      <li class="service-card"><i class="fas fa-lock"></i> أولاً الخصوصية: جمع البيانات الشخصية فقط بالقدر اللازم وحفظها وفق ضوابط وأنظمة في المملكة.</li>
      <li class="service-card"><i class="fas fa-check-circle"></i> هدفنا اختيار الأنسب للطرفين، وتهيئة تواصل عائلي منضبط يقود إلى خطوة مباركة بإذن الله.</li>
  </ul>
  <h2 class="section-title" style="margin-top:2.3rem">شروط الاستخدام والغرض التعريفي</h2>
  <p class="section-desc" style="color:#265b1e;">
    منصة بعرسك هي منصة إلكترونية للتوفيق في الزواج التقليدي فقط، بين الراغبين في الزواج بإدارة وتنسيق مهني.
    أي استخدام للأغراض غير المتوافقة مع شروط المنصة غير مسموح به.
  </p>
</div>
@endsection
