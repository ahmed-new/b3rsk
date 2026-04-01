<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة تحكم الإدارة')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root{
            --brand-green: #5A936B;
            --brand-green-dark: #2F5E43;
            --accent-green: #00C389;

            --admin-bg-1: #eaf3f0;
            --admin-bg-2: #dde8e5;

            --admin-ink: #0f172a;
            --admin-text: #334155;
            --admin-muted: #64748b;

            --admin-card-bg: rgba(255,255,255,.78);
            --admin-card-bg-solid: #ffffff;
            --admin-border: rgba(15,23,42,.10);
            --admin-border-strong: rgba(15,23,42,.14);

            --admin-shadow: 0 24px 70px rgba(15,23,42,.12);
            --admin-shadow-sm: 0 10px 28px rgba(0,0,0,.06);

            --admin-radius: 16px;
            --admin-radius-lg: 22px;
        }

        *{
            box-sizing: border-box;
        }

        body.admin-body{
            font-family: Cairo, sans-serif !important;
            margin:0 !important;
            padding:0 !important;
            min-height:100vh !important;
            background:
                radial-gradient(1000px 480px at 18% 12%, rgba(0,195,137,.14), transparent 60%),
                radial-gradient(900px 420px at 88% 52%, rgba(90,147,107,.16), transparent 60%),
                linear-gradient(135deg, var(--admin-bg-1), var(--admin-bg-2)) !important;
            color: var(--admin-ink) !important;
        }

        .layout-wrapper{
            display:flex;
            min-height:100vh;
            width:100%;
        }

        /* =========================
           TOPBAR
           ========================= */
        .admin-topbar{
            position:fixed;
            top:0;
            right:0;
            left:0;
            height:64px;
            background: linear-gradient(135deg, #4f8a62, #3b7552);
            z-index:5000;
            display:flex;
            align-items:center;
            padding:0 14px;
            box-shadow:0 18px 40px rgba(0,0,0,.16);
        }

        .admin-notif-wrap{
            margin-right:auto;
            position:relative;
            display:inline-flex;
            align-items:center;
        }

        .admin-notif-icon{
            width:42px;
            height:42px;
            border-radius:12px;
            background: rgba(255,255,255,.14);
            border:1px solid rgba(255,255,255,.20);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            text-decoration:none;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .admin-notif-icon:hover{
            background: rgba(255,255,255,.20);
        }

        .admin-notif-badge{
            position:absolute;
            top:-7px;
            left:-7px;
            background:#ef4444;
            color:#fff;
            border-radius:999px;
            min-width:20px;
            height:20px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-size:.72rem;
            font-weight:900;
            padding:0 5px;
            border:2px solid rgba(0,0,0,.22);
        }

        .admin-notif-dropdown{
            position:absolute;
            top:54px;
            left:0;
            right:auto;
            width:360px;
            max-width:calc(100vw - 24px);
            background:#fff;
            border:1px solid var(--admin-border);
            border-radius:14px;
            box-shadow:0 12px 34px rgba(0,0,0,.20);
            z-index:6500;
            overflow:hidden;
        }

        .admin-notif-dropdown-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:10px;
            padding:10px 12px;
            border-bottom:1px solid var(--admin-border);
            background:rgba(90,147,107,.10);
            color:var(--admin-ink);
        }

        .admin-notif-dropdown-head .title{
            font-weight:900;
        }

        .admin-notif-dropdown-body{
            max-height:340px;
            overflow:auto;
        }

        .admin-notif-item{
            padding:10px 12px;
            border-bottom:1px solid rgba(15,23,42,.08);
        }

        .admin-notif-item:last-child{
            border-bottom:none;
        }

        .admin-notif-item .t{
            font-weight:900;
            margin-bottom:4px;
            color: var(--admin-ink);
        }

        .admin-notif-item .b{
            color: var(--admin-text);
            font-size:13px;
        }

        .admin-notif-item .time{
            color: var(--admin-muted);
            font-size:12px;
            margin-top:6px;
            display:block;
        }

        .admin-notif-dropdown-foot{
            padding:10px 12px;
            border-top:1px solid var(--admin-border);
            background:#fff;
        }

        .admin-notif-dropdown-foot .view-all{
            display:block;
            text-align:center;
            color:var(--brand-green);
            text-decoration:none;
            font-weight:900;
        }

        .mark-all{
            background:var(--brand-green);
            color:#fff;
            border:none;
            padding:6px 10px;
            border-radius:10px;
            cursor:pointer;
            font-size:13px;
            font-weight:900;
        }

        .mark-all:hover{
            background:var(--accent-green);
        }

        .mark-all:disabled{
            opacity:.7;
            cursor:not-allowed;
        }

        /* =========================
           SIDEBAR
           ========================= */
        .sidebar{
            width:260px;
            min-width:220px;
            background: linear-gradient(135deg, #4f8a62, #3b7552);
            color:#fff;
            padding:0;
            position:relative;
            z-index:3000;
            transition:transform .32s;
            box-shadow:0 24px 55px rgba(0,0,0,.14);
        }

        .sidebar-header{
            padding:18px 14px 10px;
            display:flex;
            align-items:center;
            gap:10px;
            border-bottom:1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .sidebar-header img{
            width:38px;
            height:38px;
            border-radius:10px;
            background:#fff;
        }

        .sidebar .admin-name{
            font-weight:900;
            color:#fff;
            font-size:.98rem;
            line-height:1.2;
        }

        .sidebar h2{
            color:rgba(255,255,255,.85);
            font-size:1.05rem;
            padding:14px 14px 10px;
            margin:0;
        }

        .sidebar ul{
            list-style:none;
            padding:10px 12px;
            margin:0;
        }

        .sidebar ul li{
            margin:8px 0;
        }

        .sidebar ul li a{
            color:rgba(255,255,255,.95);
            text-decoration:none;
            display:flex;
            align-items:center;
            gap:8px;
            padding:10px 10px;
            border-radius:14px;
            font-size:1.01rem;
            border:1px solid rgba(255,255,255,.16);
            background:rgba(255,255,255,.10);
            transition:.18s ease;
        }

        .sidebar ul li a i{
            color:#fff;
            opacity:.95;
            width:18px;
            text-align:center;
        }

        .sidebar ul li a:hover{
            background:rgba(255,255,255,.18);
            border-color:rgba(255,255,255,.22);
            transform:translateY(-1px);
        }

        .sidebar ul li a.active{
            background:rgba(0,0,0,.20);
            border-color:rgba(255,255,255,.28);
            font-weight:900;
            box-shadow:0 14px 30px rgba(0,0,0,.14);
        }

        .sidebar ul li form{
            margin:0;
            width:100%;
        }

        .sidebar-logout-btn{
            all:unset;
            cursor:pointer;
            width:100%;
            display:flex;
            align-items:center;
            justify-content:flex-start;
            gap:8px;
            padding:10px 10px;
            border-radius:14px;
            border:1px solid rgba(255,255,255,.16);
            background:rgba(255,255,255,.10);
            color:rgba(255,255,255,.95);
            font-size:1.01rem;
            line-height:1.5;
            font-family:Cairo, sans-serif;
            transition:.18s ease;
            box-sizing:border-box;
        }

        .sidebar-logout-btn i{
            color:#fff;
            opacity:.95;
            width:18px;
            text-align:center;
            flex:0 0 18px;
        }

        .sidebar-logout-btn:hover{
            background:rgba(255,255,255,.18);
            border-color:rgba(255,255,255,.22);
            transform:translateY(-1px);
        }

        .copyright{
            color:rgba(255,255,255,.85);
            padding:12px 0 16px;
            text-align:center;
            font-size:.9rem;
            border-top:1px solid rgba(255,255,255,.18);
            margin-top:10px;
        }

        /* =========================
           CONTENT
           ========================= */
        .content{
            flex:1;
            min-height:100vh;
            overflow-x:auto;
            padding:92px 22px 28px 14px;
            background:transparent;
        }

        /* =========================
           ADMIN UI KIT
           ========================= */
        .admin-page{
            max-width:1100px;
            margin:0 auto;
            background: var(--admin-card-bg);
            border:1px solid rgba(255,255,255,.55);
            border-radius: var(--admin-radius-lg);
            box-shadow: var(--admin-shadow);
            padding:18px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .admin-page-header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin:0 0 18px 0;
            flex-wrap:wrap;
        }

        .admin-page-title{
            display:flex;
            align-items:center;
            gap:10px;
            font-size:1.25rem;
            font-weight:950;
            color:var(--admin-ink);
            margin:0 0 18px 0;
        }

        .admin-page-title i{
            color:var(--brand-green);
        }

        .admin-section-title{
            display:flex;
            align-items:center;
            gap:8px;
            font-size:1.08rem;
            font-weight:900;
            color:var(--admin-ink);
            margin:0 0 14px 0;
        }

        .admin-section-header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .admin-section-header h2{
            display:flex;
            align-items:center;
            gap:8px;
            margin:0;
            font-size:1.08rem;
            font-weight:900;
            color:var(--admin-ink);
        }

        .admin-card{
            background: var(--admin-card-bg);
            border:1px solid rgba(255,255,255,.55);
            border-radius: var(--admin-radius-lg);
            box-shadow: var(--admin-shadow);
            overflow:hidden;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .admin-card-head{
            padding:14px 16px;
            border-bottom:1px solid rgba(15,23,42,.08);
            background:rgba(0,195,137,.08);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
        }

        .admin-card-body{
            padding:18px 16px;
        }

        .admin-muted{
            color:var(--admin-muted);
        }

        .admin-divider,
        .content hr{
            border:0;
            border-top:1px solid rgba(90,147,107,.35);
            opacity:1;
            margin:28px 0;
        }

        .admin-divider-lg{
            border:0;
            border-top:1px solid rgba(90,147,107,.35);
            opacity:1;
            margin:40px 0;
        }

        /* Alerts */
        .admin-alert{
            border-radius:14px;
            padding:12px 14px;
            border:1px solid rgba(15,23,42,.10);
            margin-bottom:14px;
            font-weight:700;
        }

        .admin-alert.success,
        .admin-alert-success{
            background: rgba(0,195,137,0.10);
            border-color: rgba(0,195,137,0.25);
            color:#0f5132;
        }

        .admin-alert.danger,
        .admin-alert-danger{
            background: rgba(239,68,68,0.10);
            border-color: rgba(239,68,68,0.25);
            color:#7f1d1d;
        }

        /* Tables */
        .admin-table-wrap{
            overflow:auto;
        }

        table.admin-table,
        .content table{
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            background:rgba(255,255,255,.80);
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 18px 46px rgba(15,23,42,.08);
        }

        table.admin-table thead th,
        .content table thead th{
            background: rgba(248,250,252,.95) !important;
            color:var(--admin-ink) !important;
            text-align:right;
            font-weight:950;
            font-size:.95rem;
            padding:12px;
            border-bottom:1px solid rgba(15,23,42,.10);
            white-space:nowrap;
        }

        table.admin-table tbody td,
        .content table tbody td{
            padding:12px;
            border-bottom:1px solid rgba(15,23,42,.06) !important;
            vertical-align:top;
            color:var(--admin-ink) !important;
        }

        table.admin-table tbody tr:hover,
        .content table tbody tr:hover{
            background:rgba(90,147,107,.06);
        }

        /* Badges */
        .admin-badges{
            display:flex;
            flex-wrap:wrap;
            gap:6px;
        }

        .admin-badge{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:4px 10px;
            border-radius:999px;
            font-size:.82rem;
            font-weight:800;
            background:rgba(90,147,107,.10);
            color:#14532d;
            border:1px solid rgba(90,147,107,.22);
            white-space:nowrap;
        }

        /* Stats */
        .admin-stats{
            display:grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap:16px;
        }

        .admin-stat,
        .admin-stat-card{
            background: var(--admin-card-bg);
            border:1px solid rgba(255,255,255,.55);
            border-radius: var(--admin-radius-lg);
            box-shadow: var(--admin-shadow-sm);
            padding:18px;
        }

        .admin-stat h3{
            margin:0 0 10px 0;
            color:var(--admin-muted);
            font-size:.95rem;
            font-weight:800;
        }

        .admin-stat .stat-number{
            margin:0;
            font-size:2rem;
            font-weight:950;
            color:var(--admin-ink);
            line-height:1.1;
        }

        /* Forms */
        .admin-form{
            display:block;
        }

        .admin-form-row{
            margin-bottom:14px;
        }

        .admin-label,
        .content label{
            display:block;
            font-weight:900;
            color:var(--admin-ink) !important;
            margin-bottom:6px;
        }

        .admin-input,
        .content input[type="text"],
        .content input[type="email"],
        .content input[type="password"],
        .content input[type="number"],
        .content input[type="date"],
        .content input[type="time"],
        .content input[type="file"],
        .content select,
        .content textarea{
            width:100%;
            max-width:100%;
            padding:11px 12px;
            border-radius:14px !important;
            border:1px solid rgba(15,23,42,.12) !important;
            background: rgba(255,255,255,.80) !important;
            color:var(--admin-ink) !important;
            outline:none;
            font-size:1rem;
        }

        .admin-input:focus,
        .content input:focus,
        .content select:focus,
        .content textarea:focus{
            border-color: rgba(0,195,137,.65) !important;
            box-shadow:0 0 0 4px rgba(0,195,137,.14) !important;
            outline:none !important;
        }

        .content input[type="checkbox"]{
            accent-color: var(--brand-green) !important;
        }

        .admin-checkgrid{
            display:grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap:10px 12px;
        }

        .admin-check{
            display:flex;
            align-items:flex-start;
            gap:10px;
            padding:10px 12px;
            border-radius:14px;
            border:1px solid rgba(15,23,42,.10);
            background:#fff;
        }

        .admin-check input[type="checkbox"]{
            margin-top:3px;
            width:18px;
            height:18px;
            accent-color: var(--brand-green);
        }

        .admin-check span{
            font-weight:800;
            color:var(--admin-ink);
            font-size:.95rem;
        }

        /* Buttons */
        .admin-actions{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
            align-items:center;
        }

        .admin-btn-primary,
        .content button,
        .content .btn,
        .content input[type="submit"],
        .content a.btn,
        .content a[class*="btn"],
        .content a[class*="button"],
        .content button[class*="btn"],
        .content button[class*="button"]{
            background: linear-gradient(135deg, var(--brand-green), var(--accent-green)) !important;
            color:#fff !important;
            border:none !important;
            border-radius:14px !important;
            font-weight:900 !important;
            padding:.75rem 1.4rem !important;
            text-decoration:none !important;
            display:inline-flex !important;
            align-items:center !important;
            justify-content:center !important;
            gap:8px !important;
            cursor:pointer !important;
            box-shadow:0 16px 36px rgba(47,94,67,.22) !important;
            transition: transform .12s ease, filter .12s ease, box-shadow .12s ease;
        }

        .admin-btn-primary:hover,
        .content button:hover,
        .content .btn:hover,
        .content input[type="submit"]:hover,
        .content a.btn:hover{
            filter:brightness(1.03) !important;
            text-decoration:none !important;
        }

        .admin-btn-primary:active,
        .content button:active,
        .content .btn:active,
        .content input[type="submit"]:active{
            transform:translateY(1px);
            box-shadow:0 12px 28px rgba(47,94,67,.20) !important;
        }

        .admin-btn-secondary,
        .btn-outline{
            background: rgba(255,255,255,.82) !important;
            color: var(--brand-green) !important;
            border:1px solid rgba(90,147,107,.55) !important;
            border-radius:14px !important;
            font-weight:900 !important;
            padding:.75rem 1.4rem !important;
            text-decoration:none !important;
            display:inline-flex !important;
            align-items:center !important;
            justify-content:center !important;
            gap:8px !important;
            cursor:pointer !important;
            box-shadow:0 12px 28px rgba(15,23,42,.08) !important;
        }

        .admin-btn-secondary:hover,
        .btn-outline:hover{
            background: rgba(0,195,137,.08) !important;
            text-decoration:none !important;
        }

        .btn-danger,
        .content .btn-danger,
        .content button.delete,
        .content .delete-btn,
        .content a.delete,
        .content a.reject{
            background:#ef4444 !important;
            color:#fff !important;
        }

        .btn-danger:hover,
        .content .btn-danger:hover{
            background:#dc2626 !important;
        }

        .btn-icon{
            padding:10px 12px !important;
            border-radius:12px !important;
        }

        /* Links / text cleanup */
        .content h1,
        .content h2,
        .content h3,
        .content h4,
        .content h5{
            color: var(--admin-ink) !important;
            font-weight:950 !important;
        }

        .content p,
        .content small,
        .content .text-muted{
            color: var(--admin-text) !important;
        }

        .content span{
            color: inherit;
        }

        .content .muted,
        .content .hint,
        .content .help-text{
            color: var(--admin-muted) !important;
        }

        .content a,
        .content a:visited{
            color: var(--brand-green-dark);
            font-weight: 800;
            text-decoration: none;
        }

        .content a:hover{
            color: var(--accent-green);
            text-decoration: underline;
        }

        /* Pagination */
        .pagination{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
            justify-content:center;
            align-items:center;
            margin-top:16px;
        }

        .pagination .page-item{
            list-style:none;
        }

        .pagination .page-link,
        .content .pagination a,
        .content .pagination span{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:40px;
            height:40px;
            padding:0 12px;
            border-radius:14px;
            border:1px solid rgba(15,23,42,.10);
            background: rgba(255,255,255,.82) !important;
            color:var(--admin-ink) !important;
            text-decoration:none !important;
            font-weight:900;
            font-size:14px !important;
            line-height:1 !important;
        }

        .pagination .page-item.active .page-link{
            background: var(--brand-green) !important;
            border-color: rgba(90,147,107,.80) !important;
            color:#fff !important;
        }

        .pagination .page-item.disabled .page-link{
            opacity:.55;
        }

        .content .pagination svg,
        .content .pagination i{
            width:16px !important;
            height:16px !important;
            font-size:16px !important;
        }

        /* Old page compatibility */
        .content .admin-settings-card,
        .content .mediators-section,
        .content .account-managers-section,
        .content .reports-section,
        .content .requests-section,
        .content .notif-card,
        .content .card,
        .content .panel,
        .content .box{
            background: var(--admin-card-bg) !important;
            color: var(--admin-ink) !important;
            border:1px solid rgba(255,255,255,.55) !important;
            border-radius: var(--admin-radius-lg) !important;
            box-shadow: var(--admin-shadow) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
        }

        .content .notification,
        .content .notification-item,
        .content .notif-item,
        .content .notification-message,
        .content .notification-body{
            color: var(--admin-text) !important;
        }

        .content .notification-time,
        .content .notif-time{
            color: var(--admin-muted) !important;
        }

        /* Hamburger */
        .hamburger{
            display:none;
            position:fixed;
            top:14px;
            right:14px;
            width:34px;
            height:34px;
            flex-direction:column;
            justify-content:space-between;
            cursor:pointer;
            z-index:6000;
        }

        .hamburger span{
            display:block;
            height:4px;
            background:#fff;
            border-radius:2px;
            opacity:.92;
        }

        @media (max-width:900px){
            .sidebar{
                position:fixed;
                top:0;
                bottom:0;
                right:0;
                height:100vh;
                transform:translateX(100%);
                width:70vw;
                min-width:0;
            }

            .sidebar.active{
                transform:translateX(0);
            }

            .content{
                padding:86px 12px 20px 12px;
            }

            .admin-page{
                padding:14px;
            }

            .admin-checkgrid{
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-stats{
                grid-template-columns: 1fr;
            }

            .hamburger{
                display:flex;
            }
        }

        @media (max-width:560px){
            .admin-checkgrid{
                grid-template-columns: 1fr;
            }
        }

        @media (max-width:500px){
            .sidebar{
                width:95vw;
            }

            .sidebar-header img{
                width:28px;
                height:28px;
            }

            .sidebar h2{
                font-size:.95rem;
            }

            .sidebar .admin-name{
                font-size:.95rem;
            }
        }
    </style>
</head>

<body class="admin-body">
@php
    $adminUser = auth('admin')->user();
    $role = $adminUser->role ?? null;
@endphp

<header class="admin-topbar">
    <div class="admin-notif-wrap">
        @if(\Illuminate\Support\Facades\Route::has('admin.notifications.index'))
            <a href="{{ route('admin.notifications.index') }}" class="admin-notif-icon" id="admin-notif-icon" aria-label="الإشعارات">
                <i class="fas fa-bell"></i>
                <span class="admin-notif-badge" id="admin-notif-badge" hidden>0</span>
            </a>

            <div class="admin-notif-dropdown" id="admin-notif-dropdown" hidden>
                <div class="admin-notif-dropdown-head">
                    <div class="title">الإشعارات</div>
                    <button type="button" class="mark-all" id="markAllFromDropdown">تحديد الكل كمقروء</button>
                </div>

                <div class="admin-notif-dropdown-body" id="admin-notif-list">
                    <div style="padding:12px;color:#64748b;text-align:center;">جارٍ التحميل...</div>
                </div>

                <div class="admin-notif-dropdown-foot">
                    <a class="view-all" href="{{ route('admin.notifications.index') }}">عرض الكل</a>
                </div>
            </div>
        @endif
    </div>
</header>

<div class="layout-wrapper">
    <div class="hamburger" id="hamburger" aria-label="فتح القائمة">
        <span></span><span></span><span></span>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/logo-b3rsk.jpg') }}" alt="لوغو الإدارة" />
            <div class="admin-name">{{ $adminUser->name ?? 'مدير النظام' }}</div>
        </div>

        <h2>لوحة التحكم</h2>

        <ul>
            @if($role === 'Super Admin')
                <li><a href="{{ route('admin.super.dashboard') }}" class="{{ request()->routeIs('admin.super.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="{{ route('admin.admins.index') }}" class="{{ request()->routeIs('admin.admins.index') ? 'active' : '' }}"><i class="fas fa-user-shield"></i> إدارة المسؤولين</a></li>
                <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i> إدارة المستخدمين</a></li>
                <li><a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"><i class="fas fa-key"></i> إدارة الأدوار والصلاحيات</a></li>
                <li><a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fas fa-cogs"></i> إعدادات النظام</a></li>
                <li><a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> التقارير</a></li>
                <li><a href="{{ route('admin.contact_requests.index') }}" class="{{ request()->routeIs('admin.contact_requests.*') ? 'active' : '' }}"><i class="far fa-envelope"></i> إدارة الطلبات</a></li>
                <li><a href="{{ route('admin.mediators.index') }}" class="{{ request()->routeIs('admin.mediators.*') ? 'active' : '' }}"><i class="fas fa-user-tie"></i> إدارة الوسطاء</a></li>
                <li><a href="{{ route('admin.superadmin.account-managers.list') }}" class="{{ request()->routeIs('admin.superadmin.account-managers.list') ? 'active' : '' }}"><i class="fas fa-user-cog"></i> مدراء الحسابات</a></li>
                <li><a href="{{ route('admin.deletion.requests.index') }}" class="{{ request()->is('admin/deletion-requests*') ? 'active' : '' }}"><i class="fas fa-trash-alt"></i> طلبات حذف الحسابات</a></li>
            @elseif($role === 'Ops Admin')
                <li><a href="{{ route('admin.ops.dashboard') }}" class="{{ request()->routeIs('admin.ops.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
            @elseif($role === 'Reviewer')
                <li><a href="{{ route('admin.reviewer.dashboard') }}" class="{{ request()->routeIs('admin.reviewer.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
            @elseif($role === 'Finance')
                <li><a href="{{ route('admin.finance.dashboard') }}" class="{{ request()->routeIs('admin.finance.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="{{ route('admin.finance.requests') }}" class="{{ request()->routeIs('admin.finance.requests') ? 'active' : '' }}"><i class="fas fa-file-invoice"></i> الطلبات</a></li>
                <li><a href="{{ route('admin.finance.reports') }}" class="{{ request()->routeIs('admin.finance.reports') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> التقارير</a></li>
            @elseif($role === 'Support')
                <li><a href="{{ route('admin.support.dashboard') }}" class="{{ request()->routeIs('admin.support.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
            @elseif($role === 'Account Manager')
                <li><a href="{{ route('admin.account.dashboard') }}" class="{{ request()->routeIs('admin.account.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="{{ route('admin.account.users') }}" class="{{ request()->routeIs('admin.account.users') ? 'active' : '' }}"><i class="fas fa-users"></i> إدارة الحسابات الموكله</a></li>
                <li><a href="{{ route('admin.account.supervised.users') }}" class="{{ request()->routeIs('admin.account.supervised.users') ? 'active' : '' }}"><i class="fas fa-user-tie"></i> الحسابات تحت إشرافك</a></li>
                <li><a href="{{ route('admin.account.reports') }}" class="{{ request()->routeIs('admin.account.reports') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> التقارير</a></li>
            @elseif($role === 'Mediator Manager')
                <li><a href="{{ route('admin.mediator.dashboard') }}" class="{{ request()->routeIs('admin.mediator.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="{{ route('admin.mediator_manager.mediators.index') }}" class="{{ request()->routeIs('admin.mediator_manager.mediators.index') ? 'active' : '' }}"><i class="fas fa-user-tie"></i> إدارة الوسطاء</a></li>
                <li><a href="{{ route('admin.mediator_manager.reports') }}" class="{{ request()->routeIs('admin.mediator_manager.reports') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> التقارير</a></li>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('admin.notifications.index'))
                <li>
                    <a href="{{ route('admin.notifications.index') }}" class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                        <i class="fas fa-bell"></i> الإشعارات
                    </a>
                </li>
            @endif

            <li>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout-btn">
                        <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                    </button>
                </form>
            </li>
        </ul>

        <div class="copyright">&copy; {{ date('Y') }} منصة بعرسك - كل الحقوق محفوظة</div>
    </nav>

    <main class="content">
        @yield('content')
    </main>
</div>

<script>
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');

    if (hamburger && sidebar) {
        hamburger.addEventListener('click', () => sidebar.classList.toggle('active'));

        document.addEventListener('click', function(event){
            if(window.innerWidth <= 900){
                if(sidebar.classList.contains('active') && !sidebar.contains(event.target) && !hamburger.contains(event.target)){
                    sidebar.classList.remove('active');
                }
            }
        });
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const icon = document.getElementById('admin-notif-icon');
    const dropdown = document.getElementById('admin-notif-dropdown');
    const badge = document.getElementById('admin-notif-badge');
    const list = document.getElementById('admin-notif-list');
    const markAllBtn = document.getElementById('markAllFromDropdown');

    if (!icon || !dropdown || !badge || !list || !markAllBtn) return;

    function setBadge(count) {
        const n = Number(count || 0);
        badge.textContent = n > 99 ? '99+' : String(n);
        badge.hidden = n <= 0;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    async function loadUnread() {
        try {
            const res = await fetch("{{ route('admin.notifications.unread') }}", {
                headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json" }
            });
            if (!res.ok) throw new Error('bad');
            const data = await res.json();

            setBadge(data.unread_count ?? 0);

            const items = Array.isArray(data.items) ? data.items : [];
            if (!items.length) {
                list.innerHTML = `<div style="padding:12px;color:#64748b;text-align:center;">لا توجد إشعارات جديدة.</div>`;
                return;
            }

            list.innerHTML = items.map(n => {
                const d = n.data || {};
                const title = escapeHtml(d.title || 'إشعار');
                const body = escapeHtml(d.body || '');
                const time = escapeHtml(n.created_at || '');
                return `
                    <div class="admin-notif-item">
                        <div class="t">${title}</div>
                        ${body ? `<div class="b">${body}</div>` : ``}
                        <span class="time">${time}</span>
                    </div>
                `;
            }).join('');
        } catch (e) {
            list.innerHTML = `<div style="padding:12px;color:#64748b;text-align:center;">تعذر تحميل الإشعارات.</div>`;
        }
    }

    function toggleDropdown(show) {
        dropdown.hidden = !show;
        if (show) loadUnread();
    }

    icon.addEventListener('click', function (e) {
        e.preventDefault();
        toggleDropdown(dropdown.hidden);
    });

    document.addEventListener('click', function (e) {
        if (dropdown.hidden) return;
        if (icon.contains(e.target) || dropdown.contains(e.target)) return;
        toggleDropdown(false);
    });

    markAllBtn.addEventListener('click', async function () {
        markAllBtn.disabled = true;

        try {
            const res = await fetch("{{ route('admin.notifications.markAllRead') }}", {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            });

            const data = await res.json();

            if (data && data.success) {
                setBadge(0);
                list.innerHTML = `<div style="padding:12px;color:#64748b;text-align:center;">تم تحديد الكل كمقروء.</div>`;
            } else {
                alert('حصلت مشكلة أثناء التحديث.');
            }
        } catch (e) {
            alert('تعذر الاتصال بالسيرفر.');
        } finally {
            markAllBtn.disabled = false;
        }
    });

    loadUnread();
});
</script>

@stack('scripts')
</body>
</html>