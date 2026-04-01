@extends('layouts.user')
@section('title', 'اختر نوع المستخدم')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
  font-family:'Cairo',sans-serif !important;
  background:#f6f8f6;
}

.user-type-page{
  min-height:100vh;
  background:#f6f8f6;
}

.user-type-hero-bg{
  position:relative;
  background:#5A936B;
  min-height:240px;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  overflow:hidden;
}

.user-type-hero-content{
  z-index:2;
  position:relative;
  color:#fff;
  text-align:center;
  max-width:680px;
  padding:30px 16px 28px;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
}

.user-type-hero-logo{
  background:#fff;
  border-radius:22px;
  margin-bottom:12px;
  width:76px;
  height:76px;
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow:0 3px 22px rgba(90,147,107,0.12);
}

.user-type-hero-logo img{
  width:54px;
  height:54px;
  object-fit:contain;
}

.user-type-hero-title{
  font-size:1.85rem;
  font-weight:800;
  color:#fff;
  margin:0 0 8px 0;
  line-height:1.5;
}

.user-type-hero-desc{
  font-size:.98rem;
  color:#eef8f0;
  margin:0;
  font-weight:500;
  line-height:1.9;
}

.user-type-wave{
  position:absolute;
  bottom:-2px;
  left:0;
  right:0;
  width:100%;
  height:50px;
  z-index:1;
}

.user-type-section-main{
  background:#fff;
  border-radius:24px;
  box-shadow:0 16px 40px rgba(2,27,10,0.08);
  max-width:640px;
  margin:-6px auto 34px auto;
  padding:22px 18px 18px;
  position:relative;
  z-index:2;
  border:1px solid #edf2ee;
}

.type-inner{
  max-width:520px;
  margin:0 auto;
}

.type-section-title{
  font-size:1.35rem;
  color:#1f3f2e;
  font-weight:800;
  margin:0 0 .5rem 0;
  text-align:right;
  line-height:1.6;
}

.type-section-desc{
  font-size:.94rem;
  line-height:1.8;
  color:#5f7263;
  margin-bottom:1rem;
  text-align:right;
}

.options-list{
  display:flex;
  flex-direction:column;
  gap:10px;
  margin-top:12px;
}

.custom-choice{
  background-color:#fff;
  color:#5A936B;
  border:2px solid #5A936B;
  border-radius:30px;
  font-size:1rem;
  padding:13px 18px;
  font-weight:600;
  transition:all .18s ease;
  text-align:right;
  cursor:pointer;
  margin:0;
  box-shadow:0 1px 8px rgba(90,147,107,0.06);
  outline:none;
  width:100%;
  display:flex;
  justify-content:flex-start;
  align-items:center;
  gap:10px;
  min-height:54px;
}

.custom-choice.selected,
.custom-choice:focus,
.custom-choice:hover{
  background-color:#47884b;
  border-color:#245339;
  box-shadow:0 2px 12px rgba(80,125,87,0.08);
  color:#fff;
}

.custom-choice input[type="radio"]{
  display:none;
}

.type-footer{
  display:flex;
  justify-content:flex-start;
  margin-top:16px;
  padding-top:14px;
  border-top:1px solid #edf2ed;
}

.survey-nav-btn{
  border:none;
  border-radius:14px;
  padding:10px 22px;
  cursor:pointer;
  font-size:.96rem;
  font-weight:700;
  transition:.18s;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:110px;
}

.survey-nav-btn.primary{
  background:#377d5a;
  color:#fff;
}

.survey-nav-btn.primary:hover{
  background:#2f6e4f;
}

@media (max-width:768px){
  .user-type-hero-content{
    padding:24px 12px 24px;
  }

  .user-type-hero-logo{
    width:58px;
    height:58px;
    border-radius:18px;
  }

  .user-type-hero-logo img{
    width:38px;
    height:38px;
  }

  .user-type-hero-title{
    font-size:1.35rem;
  }

  .user-type-wave{
    height:28px;
  }

  .user-type-section-main{
    max-width:none;
    margin:-4px 10px 22px;
    padding:16px 12px 14px;
    border-radius:18px;
  }

  .type-inner{
    max-width:100%;
  }

  .type-section-title{
    font-size:1.18rem;
  }

  .options-list{
    gap:10px;
  }

  .custom-choice{
    font-size:.98rem;
    padding:12px 14px;
    min-height:50px;
  }

  .type-footer,
  .survey-nav-btn{
    width:100%;
  }
}
</style>

<div class="user-type-page">
  <div class="user-type-hero-bg">
    <div class="user-type-hero-content">
      <div class="user-type-hero-logo">
        <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار منصة بعرسك" />
      </div>
      <div class="user-type-hero-title">اختر نوع المستخدم</div>
      <div class="user-type-hero-desc">
        يرجى اختيار نوع الحساب للمتابعة، حتى نقدم لك تجربة تناسب احتياجك على المنصة بشكل أفضل.
      </div>
    </div>

    <svg class="user-type-wave" viewBox="0 0 1440 48" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 14C211.5 54 498.5 38 900 14C1301.5 -10 1354.5 47.5 1440 33V48H0V14Z" fill="#f6f8f6"/>
    </svg>
  </div>

  <div class="user-type-section-main">
    <div class="type-inner">
      <h1 class="type-section-title">اختيار نوع الحساب</h1>
      <div class="type-section-desc">
        اختر نوع الحساب المناسب لك، وبعدها سنأخذك خطوة بخطوة لإكمال الاستبيان بنفس الواجهة.
      </div>

      <form id="typeSelectionForm" method="POST" action="{{ route('questionnaire.postTypeSelection') }}">
        @csrf

        <div class="options-list">
          <label class="custom-choice{{ old('type') === 'male' ? ' selected' : '' }}" tabindex="0">
            <input type="radio" name="type" value="male" required {{ old('type') === 'male' ? 'checked' : '' }}>
            عريس
          </label>

          <label class="custom-choice{{ old('type') === 'female' ? ' selected' : '' }}" tabindex="0">
            <input type="radio" name="type" value="female" {{ old('type') === 'female' ? 'checked' : '' }}>
            عروسة
          </label>
        </div>

        <div class="type-footer">
          <button type="submit" class="survey-nav-btn primary">
            التالي
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.custom-choice input[type="radio"]').forEach(input => {
  input.addEventListener('change', () => {
    document.querySelectorAll('.custom-choice').forEach(card => card.classList.remove('selected'));
    input.closest('.custom-choice').classList.add('selected');
  });
});

document.querySelectorAll('.custom-choice').forEach(card => {
  card.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      const radio = card.querySelector('input[type="radio"]');
      radio.checked = true;
      radio.dispatchEvent(new Event('change'));
    }
  });

  card.addEventListener('click', function(e) {
    const radio = card.querySelector('input[type="radio"]');
    if (!radio) return;
    if (e.target.tagName.toLowerCase() === 'input') return;
    radio.checked = true;
    radio.dispatchEvent(new Event('change'));
  });
});
</script>

@endsection