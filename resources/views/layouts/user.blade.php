<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>

    <meta charset="UTF-8" />
    <title>@yield('title', 'منصة بعرسك')</title>

    <!-- مكتبات الأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- خط Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
      html, body, h1, h2, h3, h4, h5, h6, p, a, span, div, button, input, label {
    font-family: 'Cairo', sans-serif !important;
  }

      html, body {
          margin: 0; padding: 0;
          background: #f9fafb;
          display: flex;
          flex-direction: column;
      }

      body > #app {
          flex: 1; display: flex; flex-direction: column;
      }

      /* Navbar */
      header.navbar {
          position: fixed; top: 0; right: 0; left: 0; height: 60px;
          background-color: #5A936B;
          display: flex; align-items: center; padding: 0 20px; color: white; z-index: 100;
      }

      .logo img { height: 40px; }
      .nav-wrapper { display: flex; align-items: center; width: 100%; justify-content: space-between; }
      .navbar-right { display: flex; align-items: center; gap: 9px;}

      #notification-bar {
          position: fixed;
          top: 60px; right: 0; left: 0;
          background: linear-gradient(90deg,#eafbdf 0%,#cbeedb 100%);
          color: #245339; text-align: center;
          font-size: 1.01rem; font-weight: 650;
          padding: 8px 0; z-index:99;
          box-shadow: 0 1.5px 8px rgba(90,147,107,0.09);
          letter-spacing: 0.3px;
      }

      /* موجة البانر */
      .layout-wave {
          width:100%; height:39px; display:block; margin:0; padding:0;
      }

      header nav {
          display: flex; gap: 14px;
      }

      header nav a, header nav button {
          color: white; background: none; border: none;
          font-weight: 600; font-size: 1rem;
          padding: 0 10px; line-height: 60px; cursor: pointer;
          text-decoration: none; transition: background 0.3s; border-radius: 4px;
          display: flex; align-items: center; gap: 5px;
      }

      header nav a:hover, header nav button:hover {
          background-color: #497d56;
      }

      .hamburger { display: none; font-size: 30px; cursor: pointer; color: white; user-select: none;}

      @media (max-width: 768px) {
          .nav-wrapper { flex-direction: row; width: 100%; justify-content: flex-end; }
          .hamburger { display: block; }
          header nav { display: none; }
          header nav.active {
              display: flex; flex-direction: column; position: absolute;
              top: 60px; right: 0; left: 0; background-color: #5A936B;
              padding: 10px 0; z-index: 200;
          }
          header nav a, header nav button {
              padding: 12px 18px; line-height: normal; text-align: right; font-size: 1rem;
          }
      }

      /* محتوى الصفحة */
      main.main-content {
          flex: 1;
          padding: 36px 3.2vw 42px;
          background: linear-gradient(180deg, #f7faf8 0%, #ffffff 100%);
          min-height: calc(100vh - 99px - 120px);
          box-sizing: border-box;
          border-radius: 0 0 18px 18px;
          box-shadow: 0 12px 24px rgba(90,147,107,0.06);
      }

      /* الفوتر */
      footer.footer {
          background:linear-gradient(90deg,#5A936B 80%,#228258 100%);
          color: white;
          display: flex; justify-content: space-between; align-items: flex-start;
          padding: 32px 43px; height:auto; flex-wrap: wrap; box-sizing: border-box;
      }

      footer .about-platform { max-width: 420px; font-size: 0.99rem; line-height: 1.6; color: #fff;}
      footer .copyright { font-size: 0.88rem; color: #fff; margin-bottom:7px;}
      footer .footer-links { display:flex; flex-direction:column; gap:7px;}
      footer .footer-links a { color:inherit; text-decoration:none; font-size:15px; transition:color .23s;}
      footer .footer-links a:hover { color:#cbffe0;}
      footer .social-icons { display: flex; gap: 18px; margin-top:13px;}
      footer .social-icons a { color: white; font-size: 24px; transition: color 0.3s ease;}
      footer .social-icons a:hover { color: #fff; text-shadow: 0 0 10px rgba(90,147,107,.34);}
      footer .unified-number { margin-top: 10px; font-size: 0.95rem; font-weight: 600; }
      .nav-item.has-dropdown {
    position: relative;
}

.dropdown-toggle {
    color: white;
    background: none;
    border: none;
    font-weight: 600;
    font-size: 1rem;
    padding: 0 10px;
    line-height: 60px;
    cursor: pointer;
    border-radius: 4px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.dropdown-toggle:hover {
    background-color: #497d56;
}

.dropdown-menu {
    position: absolute;
    top: 60px;
    right: 0;
    background-color: #5A936B;
    min-width: 170px;
    display: none;
    flex-direction: column;
    box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    z-index: 201;
}

.dropdown-menu a {
    color: #fff;
    padding: 8px 14px;
    text-decoration: none;
    font-size: 0.95rem;
    line-height: 1.6;
}

.dropdown-menu a:hover {
    background-color: #497d56;
}

/* للموبايل */
@media (max-width: 768px) {
    .nav-item.has-dropdown {
        width: 100%;
    }
    .dropdown-menu {
        position: static;
        box-shadow: none;
        padding-right: 28px;
    }
}

/* حالة الفتح */
.dropdown-menu.show {
    display: flex;
}


      @media (max-width: 768px) {
          footer.footer {flex-direction: column; padding: 21px 14px; align-items: flex-start;}
          footer .about-platform, .copyright { max-width: 100%; text-align:right;}
          footer .footer-links {margin:12px 0;}
          footer .social-icons {justify-content:flex-start;}
      }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-b3rsk.jpg') }}">
</head>
<body>
<div id="app">

    <header class="navbar">
        <div class="logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo-b3rsk.svg') }}" alt="شعار المنصة" class="hero-img" />
            </a>
        </div>
        <div class="nav-wrapper navbar-right">
            <div id="hamburger" class="hamburger">&#9776;</div>
            <nav id="nav-menu">
                <a href="{{ route('home') }}"><i class="fas fa-home"></i> الرئيسية</a>
                @guest
                    <a href="{{ route('questionnaire.showTypeSelection') }}"><i class="fas fa-comments"></i> ابحث لي</a>
                @endguest
                <a href="{{ route('about') }}"><i class="fas fa-users"></i> من نحن</a>
                <!-- <a href="{{ route('contact') }}"><i class="fas fa-envelope"></i> اتصل بنا</a> -->
                 <div class="nav-item has-dropdown">
                    <button type="button" class="dropdown-toggle">
                        <i class="fas fa-envelope"></i> اتصل بنا
                        <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="{{ route('contact', ['type' => 'contact']) }}">اتصل بنا</a>
                        <a href="{{ route('contact', ['type' => 'suggestion']) }}">أضف اقتراح</a>
                    </div>
                </div>
           <!--------------------------------------------------------------------------->
                @auth
                    @php
                        $role = auth()->user()->role;
                        $profileRoute = match ($role) {
                            'male' => 'male.profile',
                            'female' => 'female.profile',
                            'mediator' => 'mediator.dashboard',
                            default => 'home',
                        };
                    @endphp
                    <a href="{{ route($profileRoute) }}"><i class="fas fa-user"></i> بروفايل</a>
                    <form method="POST" action="{{ route('logout', [], false) }}" style="display:inline;">
                        @csrf
                        <button type="submit"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</button>
                    </form>
                @else
                    <a href="{{ route('auth.start') }}" class="nav-link"><i class="fas fa-sign-in-alt"></i> دخول</a>
                @endauth
            </nav>
        </div>
    </header>

    <div class="layout-wave">
        <svg viewBox="0 0 1440 39" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 6C255 36 601 20 900 6C1199 -8 1352.5 24.5 1440 12V39H0V6Z" fill="#eafbdf"/></svg>
    </div>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="about-platform">
            منصة بعرسك هي منصة متقدمة لإدارة العمليات والخدمات، تهدف إلى تحسين تجربة المستخدمين من خلال أدوات ذكية ومتكاملة.
        </div>
        <div class="footer-links">
            <a href="{{ route('about') }}">عن المنصة</a>
            <a href="{{ route('contact') }}">اتصل بنا</a>
        </div>
        <div class="social-icons">
            <a href="https://www.tiktok.com/@b3rsak" target="_blank"><i class="fab fa-tiktok"></i></a>
            <a href="https://www.instagram.com/b3rsak/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://x.com/b3rsak" target="_blank"><i class="fab fa-x-twitter"></i></a>
            <a href="https://www.snapchat.com/add/b3rsak" target="_blank"><i class="fab fa-snapchat"></i></a>
        </div>
        <div class="unified-number">
            الرقم الموحد: <strong>7051443724</strong>
        </div>
        <div class="copyright">
            &copy; 2025 منصة بعرسك - جميع الحقوق محفوظة
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');
        if (hamburger && navMenu) {
            hamburger.addEventListener('click', function() {
                navMenu.classList.toggle('active');
            });
        }

        // dropdown "اتصل بنا"
        document.querySelectorAll('.nav-item.has-dropdown .dropdown-toggle').forEach(function(btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const menu = this.nextElementSibling;
                menu.classList.toggle('show');
            });
        });
    });
    </script>

</body>
</html>
