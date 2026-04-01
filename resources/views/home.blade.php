@extends('layouts.user')
@section('title', 'منصة بعرسك - الصفحة الرئيسية')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta property="og:image" content="{{ asset('images/logo-b3rsk.svg') }}" />
<meta name="twitter:image" content="{{ asset('images/logo-b3rsk.svg') }}" />


<style>
body, html {
    font-family: 'Cairo', sans-serif;
    background-color: #f7fbf9;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1200px;
    padding: 0 20px;
    margin: 0 auto;
    box-sizing: border-box;
    padding-left: 10px;
    padding-right: 10px;
}
main.main-content {
    padding-left: 12px;
    padding-right: 12px;
}
.hero {
    background-color: #5A936B;
    min-height: 530px;
    display: flex;
    align-items: center;
    margin-top: 80px;
    padding: 0;
    width: 100%;
    border-radius: 0 0 25px 25px;
    box-shadow: 0 5px 20px rgba(90, 147, 107, 0.3);
    flex-wrap: wrap;
}
.hero-content {
    flex: 1;
    padding: 5rem 4vw 4rem 0;
    color: white;
    text-align: right;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.hero-title {
    font-size: 3rem;
    font-weight: 900;
    margin-bottom: 1.2rem;
    line-height: 1.1;
    text-shadow: 0 2px 8px rgba(52, 93, 62, 0.13);
}
.hero-desc {
    font-size: 1.18rem;
    font-weight: 500;
    margin-bottom: 2rem;
    line-height: 1.9;
    color: #eaffec;
}
.hero-btn {
    background: #eafbdf;
    color: #228258;
    font-weight: 800;
    font-size: 1.25rem;
    padding: 1.15rem 3rem;
    border-radius: 15px;
    border: none;
    box-shadow: 0 6px 22px rgba(7,127,115,0.2);
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.25s ease, color 0.25s ease;
    cursor: pointer;
    margin-top: 1.2rem;
    align-self: flex-start;
}
.hero-btn:hover {
    background: #00754f;
    color: white;
    text-decoration: none;
}
.hero-imgbox {
    flex-basis: 350px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-left: 20px;
}
.hero-img {
    max-width: 300px;
    max-height: 350px;
    border-radius: 10px;
    padding: 10px;
}
@media (max-width: 950px) {
    .hero {
        flex-direction: column;
        margin-top: 90px;
        min-height: auto;
        border-radius: 0 0 15px 15px;
        flex-wrap: wrap;
    }
    .hero-imgbox {
        order: 1;
        padding: 12px 0 10px 0;
        justify-content: center;
        width: 100%;
    }
    .hero-content {
        order: 2;
        padding: 2rem 1rem 1rem 1rem;
        text-align: center;
        align-items: center;
        width: 100%;
    }
    .hero-title {
        font-size: 2.2rem;
        margin-bottom: 1rem;
    }
    .hero-desc {
        font-size: 1.05rem;
        margin-bottom: 1.3rem;
    }
    .hero-btn {
        align-self: center;
        width: 85vw;
        max-width: 320px;
        margin: 1.5rem auto 0 auto;
    }
}
@media (max-width: 600px) {
    .hero-title { font-size: 1.65rem; }
    .hero-content { padding: 1.2rem 2vw; }
    .hero-btn { font-size: 1.1rem; padding: 1rem 0rem; width: 100%; }
}
.features-section {
    background: #eafbdf;
    padding: 64px 0 80px;
    border-radius: 20px;
    margin-top: 40px;
    box-shadow: 0 3px 20px rgba(90,147,107,0.15);
}
.features-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.features-row {
    display: flex;
    gap: 2.5rem;
    justify-content: flex-end;
    flex-wrap: wrap;
}
.feature-card {
    background: #5A936B;
    border-radius: 1.6rem;
    box-shadow: 0 3px 22px rgba(90,147,107,0.2);
    max-width: 340px;
    flex: 1 1 280px;
    cursor: pointer;
    color: white;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
}
.feature-card:hover,
.feature-card:focus {
    color: #b6f7c5;
    box-shadow: 0 10px 40px rgba(7, 127, 115, 0.35);
    transform: translateY(-10px);
    outline: none;
}
.feature-ico {
      font-size: 2rem;
    color: #e5f6e5;
    margin-bottom: 0.8rem;
    display: block;
    text-align: center;
    margin-right: auto;
    margin-left: auto;
}
.feature-title {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 0.8rem;
    color: #e3f3e7;
}
.feature-desc {
    font-size: 1rem;
    color: #d3eed4;
}
@media (max-width: 950px) {
    .features-row { justify-content: center; }
    .feature-card { max-width: 95vw; width: 95vw; margin-bottom: 20px; }
}
@media (max-width: 600px) {
    .feature-card { width: 100% !important; }
}
.services-section {
    background: #5A936B;
    padding: 64px 0 80px;
    border-radius: 20px;
    margin-top: 40px;
    box-shadow: 0 3px 25px rgba(7, 127, 115, 0.2);
}
.services-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.services-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2.8rem;
}
.service-card {
    background: #78b376;
    border-radius: 1.4rem;
    box-shadow: 0 6px 24px rgba(52, 121, 61, 0.3);
    padding: 0rem 0rem;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
    color: #fff;
    font-weight: 600;
}
.service-card:hover,
.service-card:focus-within {
    transform: translateY(-8px);
    box-shadow: 0 14px 50px rgba(0, 132, 66, 0.5);
    color: #e0f5d9;
    outline: none;
}
.service-ico {
    font-size: 2rem;
    color: #e5f6e5;
    margin-bottom: 0.8rem;
    display: block;
    text-align: center;
    margin-right: auto;
    margin-left: auto;
}

.service-title {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
}
@media (max-width: 950px) {
    .services-row { grid-template-columns: 1fr; gap: 25px;}
    .service-card { width: 95vw; margin-bottom: 22px;}
}
@media (max-width: 600px) {
    .service-card { width: 100% !important;}
}
.stats-section {
    background: #d0efda;
    padding: 64px 0 80px;
    margin-top: 40px;
    border-radius: 20px;
    box-shadow: 0 4px 25px rgba(7, 127, 115, 0.15);

}
.stats-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.stats-row {
    display: flex;
    gap: 3rem;
    justify-content: center;
    flex-wrap: wrap;
}
.stat-card {
    background: #5A936B;
    border-radius: 1.3rem;
    padding: 3rem 2.5rem;
    box-shadow: 0 5px 25px rgba(7, 127, 115, 0.25);
    width: 230px;
    text-align: center;
    cursor: default;
    color: #ddf4d5;
}
.stat-num {
    font-size: 3.4rem;
    font-weight: 900;
    color: #ffff;
    margin-bottom: 0.3rem;
}
.stat-label {
    font-size: 1.25rem;
    font-weight: 600;
    color: #ffff;
}
.whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366;
    color: #fff;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
    z-index: 9999;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.whatsapp-float:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 6px 20px rgba(0,0,0,0.35);
}

@media (max-width: 950px) {
    .stats-row { gap: 18px; }
    .stat-card { width: 80vw; margin-bottom: 18px;}
}
@media (max-width: 600px) {
    .stat-card { width: 98vw !important;}
}
@media (max-width: 600px) {
    .container, main.main-content { padding-right: 1vw; padding-left: 1vw; }
}
</style>
<body>

<section class="hero" data-aos="fade-left">
    <div class="hero-imgbox" data-aos="fade-down">
        <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار المنصة" class="hero-img" />
    </div>
    <div class="container hero-content" data-aos="fade-right">
        <div class="hero-title">منصة بعرسك</div>
        <div class="hero-desc">
            منصة سعودية متخصصة في التوافق للزواج التقليدي بأسلوب مهني متوافق مع الشريعة والعادات.<br>
            تسهّل تواصل العائلات الباحثة عن الرجل الكفؤ وتضمن الخصوصية وإدارة مُحكمة وفتح آفاق التواصل المنضبط.
        </div>
        @guest
            <a href="{{ route('questionnaire.showTypeSelection') }}" class="hero-btn" data-aos="zoom-in">ابحث لي</a>
        @endguest
    </div>
</section>
<section class="features-section" data-aos="fade-up">
    <div class="container features-wrapper">
        <div class="features-row">
            <!-- <article class="feature-card" tabindex="0" role="article" aria-label="سرية تامة وحماية معلوماتك">
                <div class="feature-ico"><i class="fas fa-shield-alt"></i></div>
                <h3 class="feature-title">سرية تامة وحماية معلوماتك</h3>
                <p class="feature-desc"> البيانات مؤمنة بالكامل</p>
                <p class="feature-desc">التواصل يتم حصريًا من خلال أولياء الأمور، لضمان بيئة آمنة ومنظمة للجميع.</p>
            </article>
            <article class="feature-card" tabindex="0" role="article" aria-label="إدارة احترافية و مطابقة دقيقة">
                <div class="feature-ico"><i class="fas fa-cogs"></i></div>
                <h3 class="feature-title">إدارة احترافية و مطابقة دقيقة</h3>
                <p class="feature-desc">نظام إشراف ومطابقة حسب الاحتياج الشرعي والاجتماعي.</p>
            </article>
            <article class="feature-card" tabindex="0" role="article" aria-label="دعم فوري ووسيط عرض بشري متكامل">
                <div class="feature-ico"><i class="fas fa-hands-helping"></i></div>
                <h3 class="feature-title">دعم فوري ووسيط عرض بشري متكامل</h3>
                <p class="feature-desc">فريق متخصص للرد ومتابعة العملاء بكل مراحل الخدمة لضمان جودة التجربة.</p>
            </article> -->

             <!-- 1. فريق نسائي متخصص -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-users"></i></div>
                <h3 class="feature-title">فريق نسائي متخصص</h3>
                <p class="feature-desc">
                    جميع الحسابات تُدار من قِبل نساء مختصات في التوفيق بين الزوجين، لضمان الراحة والخصوصية لكل الأطراف.
                </p>
            </article>

            <!-- 2. نتمسك بالضوابط الشرعية -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-mosque"></i></div>
                <h3 class="feature-title">نتمسك بالضوابط الشرعية</h3>
                <p class="feature-desc">
                    نحرص أن التسجيل يكون للبنات المحافظات على الستر التام، مثل ما أفتى به الشيخ ابن باز وابن عثيمين في وجوب تغطية الوجه.
                </p>
            </article>

            <!-- 3. واتساب بإشراف مديرة حساب -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-headset"></i></div>
                <h3 class="feature-title">واتساب بإشراف مديرة حساب</h3>
                <p class="feature-desc">
                    التواصل يتم عن طريق الواتساب فقط، ولكل متقدم أو متقدمة مديرة حساب خاصة تهتم بكل التفاصيل وتقرب وجهات النظر.
                </p>
            </article>

            <!-- 4. نستقبل آراءكم بكل اهتمام -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-comment-dots"></i></div>
                <h3 class="feature-title">نستقبل آراءكم بكل اهتمام</h3>
                <p class="feature-desc">
                    هدفنا نطوّر تجربتكم معنا، ونرحب باقتراحاتكم وأفكاركم لتكون المنصة على قدر تطلعاتكم.
                </p>
            </article>

            <!-- 5. التواصل فقط مع أولياء الأمور -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-user-shield"></i></div>
                <h3 class="feature-title">التواصل فقط مع أولياء الأمور</h3>
                <p class="feature-desc">
                    لا يوجد أي تواصل مباشر بين المتقدم والمتقدمة، ويتم التنسيق فقط عبر أولياء الأمور ومديرات الحساب بكل خصوصية واحترام.
                </p>
            </article>

            <!-- 6. نحترم خصوصيتك -->
            <article class="feature-card" tabindex="0" role="article">
                <div class="feature-ico"><i class="fas fa-lock"></i></div>
                <h3 class="feature-title">نحترم خصوصيتك</h3>
                <p class="feature-desc">
                    إذا انتهت رحلتك معنا، تقدر تحذف حسابك بشكل نهائي بدون حفظ أي معلومات.
                </p>
            </article>

        </div>
    </div>
</section>
<section class="services-section" data-aos="fade-up">
    <div class="container services-wrapper">
        <div class="services-row">
            <article class="service-card" tabindex="0" aria-label="مطابقة دقيقة للاحتياجات">
                <div class="service-ico"><i class="fas fa-balance-scale"></i></div>
                <h3 class="service-title">مطابقة دقيقة للاحتياجات</h3>
                <p>خوارزميات توفيق دقيقة مبنية على معايير شرعية واجتماعية.</p>
            </article>
            <article class="service-card" tabindex="0" aria-label="تواصل آمن ومراقب">
                <div class="service-ico"><i class="fas fa-lock"></i></div>
             <h3 class="service-title">تواصل آمن ومنظم</h3>
<p>يتم التواصل حصريًا من خلال أولياء الأمور لضمان الخصوصية والأمان.</p>
            </article>
            <article class="service-card" tabindex="0" aria-label="دعم وإشراف مستمر">
                <div class="service-ico"><i class="fas fa-user-shield"></i></div>
                <h3 class="service-title">دعم وإشراف مستمر</h3>
                <p>متابعة مستمرة وتواصل مباشر لضمان سير عملية التوافق بسلاسة.</p>
            </article>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 1500, once: true });
    }
  
});
</script>
<script>

function animateCounter(id, endVal, duration = 2000) {
  var el = document.getElementById(id);
  if (!el) return; // Exit if element doesn't exist
  
  var start = 0;
  var increment = endVal / (duration / 20);
  var timer = setInterval(function() {
    start += increment;
    if (start >= endVal) {
      start = endVal;
      clearInterval(timer);
    }
    el.textContent = Math.floor(start);
  }, 20);
}
document.addEventListener('DOMContentLoaded', function() {
  animateCounter('usersCount', 2318, 2000);
  animateCounter('matchesCount', 453, 2000);
  animateCounter('expertsCount', 47, 2000);
});
</script>

<a href="https://wa.me/966558765997?text=السلام%20عليكم%20أرغب%20في%20الاستفسار%20عن%20منصة%20بعرسك"
   class="whatsapp-float"
   target="_blank"
   rel="noopener"
   aria-label="تواصل عبر واتساب">
    <i class="fab fa-whatsapp"></i>
</a>



</body>
@endsection
