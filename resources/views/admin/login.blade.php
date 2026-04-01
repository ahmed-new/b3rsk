<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>تسجيل دخول الإدارة</title>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
  --g1:#5A936B;
  --g2:#2F5E43;
  --ga:#00C389;

  --bg1:#eaf3f0;
  --bg2:#dde8e5;

  --text:#0f172a;
  --muted:#64748b;

  --shadow:0 26px 80px rgba(15,23,42,.14);
  --radius:22px;
}

*{ box-sizing:border-box; }

body{
  margin:0;
  font-family:Cairo, system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:22px;
  color:var(--text);

  background:
    radial-gradient(900px 420px at 20% 15%, rgba(0,195,137,.18), transparent 60%),
    radial-gradient(900px 420px at 85% 55%, rgba(90,147,107,.20), transparent 60%),
    linear-gradient(135deg, var(--bg1), var(--bg2));
}

.wrap{
  width:min(1100px,100%);
  display:grid;
  grid-template-columns: 1fr 1.15fr;
  gap:24px;
  align-items:stretch;
  animation: enter .45s cubic-bezier(.2,.8,.2,1) both;
}
@keyframes enter{
  from{ transform: translateY(14px) scale(.985); opacity:0; }
  to{ transform: translateY(0) scale(1); opacity:1; }
}

/* BRAND */
.brand{
  background: linear-gradient(135deg,#4f8a62,#3b7552);
  color:#fff;
  border-radius: var(--radius);
  padding: 34px;
  position:relative;
  overflow:hidden;
  box-shadow: var(--shadow);
  display:flex;
  flex-direction:column;
  justify-content:space-between;
}
.brand:before{
  content:"";
  position:absolute;
  inset:-90px;
  background:
    radial-gradient(circle at 25% 25%, rgba(255,255,255,.18), transparent 45%),
    radial-gradient(circle at 75% 55%, rgba(0,0,0,.14), transparent 55%),
    radial-gradient(circle at 70% 20%, rgba(0,195,137,.22), transparent 60%);
  transform: rotate(10deg);
}
.brand>*{ position:relative; z-index:1; }

.brandTop{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:14px;
}
.brandLogo{
  display:flex;
  align-items:center;
  gap:12px;
}
.brandLogo img{
  width:56px;height:56px;
  border-radius:16px;
  background:#fff;
  padding:7px;
  object-fit:contain;
  box-shadow: 0 12px 28px rgba(0,0,0,.18);
}
.brandLogo .meta{ display:flex; flex-direction:column; gap:2px; }
.brandLogo .name{ font-weight:950; font-size:1.05rem; }
.brandLogo .sub{ opacity:.92; font-weight:800; font-size:.92rem; }

.pill{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding: 10px 14px;
  border-radius: 999px;
  background: rgba(255,255,255,.14);
  border: 1px solid rgba(255,255,255,.20);
  font-weight: 900;
}

.brand h1{
  margin: 24px 0 10px;
  font-weight: 980;
  font-size: 1.95rem;
}
.brand p{
  margin:0;
  opacity:.95;
  line-height: 1.9;
  font-size: 1.03rem;
}
.brandFoot{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  margin-top:22px;
  opacity:.95;
  font-weight:800;
}

/* CARD (Glass + fallback) */
.card{
  border-radius: var(--radius);
  padding: 32px;
  box-shadow: var(--shadow);
  position:relative;
  overflow:hidden;

  background: linear-gradient(180deg, rgba(255,255,255,.90), rgba(255,255,255,.72));
  border: 1px solid rgba(255,255,255,.65);
}

.card:before{
  content:"";
  position:absolute;
  inset:-2px;
  background:
    radial-gradient(420px 180px at 20% 20%, rgba(90,147,107,.14), transparent 60%),
    radial-gradient(420px 180px at 85% 25%, rgba(0,195,137,.14), transparent 60%);
  pointer-events:none;
}
@supports ((-webkit-backdrop-filter: blur(10px)) or (backdrop-filter: blur(10px))){
  .card{
    background: rgba(255,255,255,.62);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }
}

.card > *{ position:relative; z-index:1; }

.titleRow{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  margin-bottom: 18px;
}
.hello{
  display:flex;
  align-items:center;
  gap:10px;
  font-size: 1.22rem;
  font-weight: 980;
  color: var(--g2);
}
.badge{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding: 10px 14px;
  border-radius: 999px;
  font-weight: 950;
  color: var(--g2);
  background: rgba(0,195,137,.10);
  border: 1px solid rgba(0,195,137,.18);
}

.err{
  background: rgba(239,68,68,.10);
  border: 1px solid rgba(239,68,68,.22);
  color:#991b1b;
  padding: 12px 14px;
  border-radius: 14px;
  font-weight: 900;
  margin-bottom: 14px;
  line-height:1.6;
}

.form{ display:flex; flex-direction:column; gap:14px; }

/* ---------- FIX OVERLAP (force stable typography + padding) ---------- */
.form input{
  font-family: inherit !important;
  line-height: 1.25 !important;
  letter-spacing: 0 !important;
  text-rendering: geometricPrecision;
}

/* Floating Field */
.f{ position:relative; width:100%; }

.f input{
  width:100%;
  border-radius: 16px;
  border: 1px solid rgba(15,23,42,.12);
  background: rgba(255,255,255,.78);

  /* زيادة المسافة للأعلى حتى لا يتداخل النص مع الـ label */
  padding: 28px 46px 14px 14px !important;

  font-size: 1rem;
  outline:none;
  color: var(--text);
  transition: .18s ease;
}

.f input:focus{
  background:#fff;
  border-color: rgba(0,195,137,.65);
  box-shadow: 0 0 0 4px rgba(0,195,137,.16);
}

.f input::placeholder{ color: transparent; }

.f label{
  position:absolute;
  right:46px;

  /* ارفعه أكثر + صغّر حجمه */
  top: 9px;

  font-weight: 950;
  font-size: .80rem;
  color: rgba(47,94,67,.92);

  padding: 0 8px;
  border-radius: 999px;
  background: rgba(255,255,255,.96);
  border:1px solid rgba(15,23,42,.06);
  pointer-events:none;
}

/* Icons */
.f .ico{
  position:absolute;
  right:16px;
  top:50%;
  transform:translateY(-50%);
  color: rgba(47,94,67,.75);
}

/* Eye */
.eye{
  position:absolute;
  left:12px;
  top:50%;
  transform:translateY(-50%);
  border:0;
  background:transparent;
  cursor:pointer;
  color: rgba(47,94,67,.75);
  padding:8px 10px;
  border-radius:12px;
}
.eye:hover{ background: rgba(0,195,137,.10); }

/* Button + loading */
.admin-login-btn{
  width:100%;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  border:0;
  border-radius: 16px;
  padding: 14px 16px;
  cursor:pointer;
  font-weight: 980;
  font-size: 1.03rem;
  color:#fff;
  background: linear-gradient(135deg, var(--g1), var(--ga));
  box-shadow: 0 18px 40px rgba(47,94,67,.24);
  transition: transform .12s ease, filter .12s ease;
}
.admin-login-btn:hover{ filter: brightness(1.02); }
.admin-login-btn:active{ transform: translateY(1px); }
.admin-login-btn[disabled]{ opacity:.75; cursor:not-allowed; }

.btnSpinner{
  width:16px;height:16px;
  border-radius:999px;
  border:2px solid rgba(255,255,255,.45);
  border-top-color:#fff;
  animation: spin .8s linear infinite;
  display:none;
}
@keyframes spin { to{ transform: rotate(360deg); } }

.footerNote{
  margin-top: 14px;
  text-align:center;
  color: rgba(100,116,139,.95);
  font-size: .92rem;
  line-height:1.7;
}

/* Mobile */
@media (max-width: 920px){
  .wrap{ grid-template-columns: 1fr; gap:18px; }
  .brand{ order:2; padding:24px; }
  .card{ order:1; padding:22px; }
  .brand h1{ font-size:1.6rem; }
  .pill{ padding:8px 12px; font-size:.92rem; }
}
</style>
</head>

<body>

<div class="wrap">

  <section class="brand">
    <div>
      <div class="brandTop">
        <div class="brandLogo">
          <img src="{{ asset('images/logo-b3rsk.jpg') }}" alt="B3rsk">
          <div class="meta">
            <div class="name">B3RSK</div>
            <div class="sub">لوحة إدارة المنصة</div>
          </div>
        </div>

        <div class="pill">
          <i class="fa-solid fa-hand-wave"></i>
          مرحباً بك
        </div>
      </div>

      <h1>تسجيل دخول الإدارة</h1>
      <p>أدخل بيانات الدخول للوصول إلى لوحة التحكم.</p>
    </div>

    <div class="brandFoot">
      <div class="pill"><i class="fa-solid fa-lock"></i> حماية وخصوصية</div>
      <div>&copy; {{ date('Y') }} منصة بعرسك</div>
    </div>
  </section>

  <section class="card">
    <div class="titleRow">
      <div class="hello">مرحباً بك 👋</div>
      <div class="badge"><i class="fa-solid fa-shield-halved"></i> دخول آمن</div>
    </div>

    @if($errors->any())
      <div class="err">{{ $errors->first() }}</div>
    @endif

    <form class="form" method="POST" action="{{ route('admin.login.post') }}" id="adminLoginForm">
      @csrf

      <div class="f">
        <i class="ico fa-regular fa-envelope"></i>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder=" ">
        <label for="email">البريد الإلكتروني</label>
      </div>

      <div class="f">
        <i class="ico fa-solid fa-lock"></i>
        <input id="password" type="password" name="password" required placeholder=" ">
        <label for="password">كلمة المرور</label>

        <button type="button" class="eye" id="togglePass" aria-label="إظهار/إخفاء كلمة المرور">
          <i class="fa-regular fa-eye"></i>
        </button>
      </div>

      <button class="admin-login-btn" type="submit" id="loginBtn">
        <span class="btnSpinner" id="btnSpinner"></span>
        <i class="fa-solid fa-right-to-bracket"></i>
        دخول
      </button>

      <div class="footerNote">لو نسيت البيانات تواصل مع السوبر أدمن.</div>
    </form>
  </section>

</div>

<script>
(function(){
  const toggle = document.getElementById('togglePass');
  const pass = document.getElementById('password');
  if(toggle && pass){
    toggle.addEventListener('click', function(){
      const isPass = pass.type === 'password';
      pass.type = isPass ? 'text' : 'password';
      const icon = toggle.querySelector('i');
      if(icon) icon.className = isPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    });
  }

  const form = document.getElementById('adminLoginForm');
  const btn = document.getElementById('loginBtn');
  const sp = document.getElementById('btnSpinner');
  if(form && btn && sp){
    form.addEventListener('submit', function(){
      btn.disabled = true;
      sp.style.display = 'inline-block';
    });
  }
})();
</script>

</body>
</html>