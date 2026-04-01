<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title') - لوحة الوسيطة</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet" />

    <style>
        html, body {
            margin: 0; padding: 0; min-height: 100%; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f9fafb;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }
        body > #app {
            flex: 1; display: flex; flex-direction: column;
        }
        header.navbar {
            position: fixed;
            top: 0; right: 0; left: 0;
            height: 60px;
            background-color: #5A936B;
            display: flex;
            align-items: center;
            padding: 0 20px;
            color: white;
            z-index: 1100;
        }
        header .logo img.hero-img {
            height: 40px;
        }
        header nav {
            margin-right: auto;
            display: flex;
            gap: 15px;
        }
        header nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 0 12px;
            line-height: 60px;
            transition: background-color 0.3s ease;
        }
        header nav a:hover {
            background-color: #2c5282;
            border-radius: 5px;
        }
        .hamburger {
            display: none;
            font-size: 30px;
            cursor: pointer;
            margin-left: auto;
            color: white;
            user-select: none;
        }
        @media (max-width: 768px) {
            .hamburger {
                display: block !important;
            }
            header nav {
                display: none !important;
            }
            header nav.active {
                display: flex !important;
                flex-direction: column !important;
                position: absolute !important;
                top: 60px !important;
                right: 0 !important;
                left: 0 !important;
                background-color: #5A936B !important;
                padding: 10px 0 !important;
                z-index: 200 !important;
            }
        }

        main.main-content {
            flex: 1;
            margin-top: 60px; /* ارتفاع الهيدر */
            padding: 20px 40px;
            background: #fff;
            min-height: calc(100vh - 60px - 120px); /* ارتفاع الهيدر والفوتر */
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            max-width: 1200px;
            margin-right: auto;
            margin-left: auto;
        }

        footer.footer {
            position: relative;
            background-color: #5A936B;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 40px;
            height: 120px;
            flex-wrap: wrap;
            box-sizing: border-box;
        }
        footer .social-icons {
            display: flex; gap: 18px;
        }
        footer .social-icons a {
            color: white;
            font-size: 24px;
            transition: color 0.3s ease;
        }
        footer .social-icons a:hover {
            color: #ffff;
        }
        footer .about-platform {
            max-width: 600px;
            font-size: 0.9rem;
            line-height: 1.5;
            color: #ffff;
        }
        footer .copyright {
            font-size: 0.8rem;
            color: #ffff;
        }
        @media (max-width: 768px) {
            footer.footer {
                flex-direction: column;
                height: auto;
                padding: 25px 20px;
                gap: 15px;
            }
            footer .about-platform {
                max-width: 100%;
                text-align: center;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
<div id="app">

<header class="navbar">
    <div class="logo">
        <img src="{{ asset('images/logo-b3rsk.jpg') }}" alt="شعار المنصة" class="hero-img" />
    </div>

    <div id="hamburger" class="hamburger">&#9776;</div>

    <nav id="nav-menu">
        <a href="{{ route('home') }}">الرئيسية</a>
        <a href="{{ route('questionnaire.showTypeSelection') }}">ابحث لي</a>
        <a href="{{ route('about') }}">من نحن</a>
        <a href="{{ route('contact') }}">اتصل بنا</a>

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
            <a href="{{ route($profileRoute) }}">بروفايل</a>
            <form method="POST" action="{{ route('logout', [], false) }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none;border:none;color:white;cursor:pointer;">تسجيل خروج</button>
            </form>
        @else
            <a href="{{ route('login') }}">دخول</a>
        @endauth
    </nav>
</header>

<main class="main-content">
    @yield('content')
</main>

<footer class="footer">
    <div class="about-platform">
        منصة B3rsk هي منصة متقدمة لإدارة العمليات والخدمات، تهدف إلى تحسين تجربة المستخدمين من خلال أدوات ذكية ومتكاملة.
    </div>
    <div class="social-icons">
        <a href="https://www.facebook.com/yourpage" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/yourpage" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://twitter.com/yourpage" target="_blank" aria-label="X"><i class="fab fa-twitter"></i></a>
        <a href="https://wa.me/yourwhatsapplink" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
    </div>
    <div class="copyright">
        &copy; 2025 منصة B3rsk - جميع الحقوق محفوظة
    </div>
</footer>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    });
</script>
@stack('scripts')
</body>
</html>
