@extends('layouts.admin')

@section('title', 'مدراء الحسابات')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

@php
    $managersCount = $accountManagers->count();
@endphp

<style>
.account-managers-page{
    max-width: 1320px;
    margin: 26px auto;
    padding: 0 20px;
}

.account-managers-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.account-managers-card{
    background: linear-gradient(180deg, rgba(255,255,255,.96), rgba(248,250,252,.92));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 24px;
    padding: 28px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
}

/* Header */

.page-header{
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 18px;
    align-items: stretch;
    margin-bottom: 22px;
}

.page-kpi{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.page-kpi-label{
    margin: 0 0 10px;
    color: #64748b;
    font-size: .92rem;
    font-weight: 800;
}

.page-kpi-value{
    color: #16a34a;
    font-size: 2.2rem;
    line-height: 1;
    font-weight: 900;
}

.page-hero{
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px 24px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.page-title-row{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 12px;
}

.page-title-wrap{
    min-width: 0;
}

.page-title{
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    font-size: 2rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.02em;
}

.page-title i{
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.15);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
    flex-shrink: 0;
}

.page-subtitle{
    margin: 0;
    color: #64748b;
    font-size: .97rem;
    font-weight: 600;
    line-height: 1.9;
}

.hero-actions{
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.toolbar-chip{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 16px;
    border-radius: 14px;
    background: linear-gradient(180deg, #f0fdf4, #dcfce7);
    border: 1px solid rgba(34,197,94,.18);
    color: #166534;
    font-size: .86rem;
    font-weight: 800;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
}

/* Search */

.toolbar{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.toolbar-search{
    position: relative;
    width: 100%;
    max-width: 460px;
}

.toolbar-search input{
    width: 100%;
    height: 50px;
    border-radius: 16px;
    border: 1px solid rgba(203,213,225,.92);
    background: rgba(255,255,255,.98);
    padding: 0 48px 0 16px;
    font-size: .95rem;
    color: #0f172a;
    transition: all .2s ease;
    box-shadow: inset 0 1px 2px rgba(15,23,42,.03);
}

.toolbar-search input:focus{
    outline: none;
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    background: #fff;
}

.toolbar-search i{
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: .95rem;
}

/* Cards */

.managers-grid{
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 18px;
}

.manager-card{
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 20px;
    box-shadow: 0 12px 26px rgba(15,23,42,.05);
    transition: all .22s ease;
}

.manager-card::before{
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 4px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    opacity: .95;
}

.manager-card:hover{
    transform: translateY(-3px);
    border-color: rgba(34,197,94,.18);
    box-shadow: 0 18px 36px rgba(15,23,42,.09);
}

.manager-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 14px;
}

.manager-head-main{
    min-width: 0;
}

.manager-name{
    margin: 0 0 6px;
    color: #0f172a;
    font-size: 1.05rem;
    font-weight: 900;
    line-height: 1.5;
    word-break: break-word;
}

.manager-role{
    margin: 0;
    color: #334155;
    font-size: .9rem;
    font-weight: 800;
}

.manager-avatar{
    width: 56px;
    height: 56px;
    border-radius: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff;
    font-size: 1.3rem;
    font-weight: 900;
    box-shadow: 0 12px 24px rgba(34,197,94,.20);
    flex-shrink: 0;
}

.manager-meta{
    display: grid;
    gap: 12px;
    margin-bottom: 16px;
}

.manager-meta-item{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 66px;
    border-radius: 16px;
    background: linear-gradient(180deg, #f8fafc, #f1f5f9);
    border: 1px solid rgba(226,232,240,.88);
    padding: 12px 14px;
}

.manager-meta-main{
    min-width: 0;
}

.manager-meta-label{
    display: block;
    color: #475569;
    font-size: .76rem;
    font-weight: 800;
    margin-bottom: 4px;
}

.manager-meta-value{
    display: block;
    color: #111827;
    font-size: .92rem;
    font-weight: 800;
    line-height: 1.5;
    word-break: break-word;
}

.manager-meta-icon{
    width: 20px;
    text-align: center;
    color: #22c55e;
    flex-shrink: 0;
    font-size: 1rem;
}

.manager-footer{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.manager-badge{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 14px;
    border-radius: 999px;
    background: linear-gradient(180deg, #f0fdf4, #dcfce7);
    border: 1px solid rgba(34,197,94,.18);
    color: #166534;
    font-size: .82rem;
    font-weight: 800;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}

.manager-link{
    min-height: 46px;
    padding: 11px 18px;
    border-radius: 14px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff !important;
    text-decoration: none;
    font-size: .9rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 10px 22px rgba(34,197,94,.24);
    transition: all .18s ease;
    border: 1px solid rgba(22,163,74,.14);
}

.manager-link,
.manager-link:hover,
.manager-link:focus,
.manager-link:active{
    color: #ffffff !important;
}

.manager-link *{
    color: #ffffff !important;
}

.manager-link:hover{
    transform: translateY(-1px);
    background: linear-gradient(135deg, #16a34a, #15803d);
    box-shadow: 0 14px 28px rgba(34,197,94,.30);
}

.manager-card.hidden-by-search{
    display: none;
}

.no-managers-msg{
    text-align: center;
    padding: 48px 20px;
    border-radius: 22px;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.92);
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.no-managers-msg i{
    width: 72px;
    height: 72px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    margin-bottom: 14px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.14);
    font-size: 1.6rem;
}

.no-managers-msg h3{
    margin: 0 0 8px;
    color: #0f172a;
    font-size: 1.12rem;
    font-weight: 900;
}

.no-managers-msg p{
    margin: 0;
    color: #64748b;
    font-size: .95rem;
    font-weight: 600;
}

@media (max-width: 1100px){
    .page-header{
        grid-template-columns: 1fr;
    }

    .managers-grid{
        grid-template-columns: repeat(2, minmax(0,1fr));
    }
}

@media (max-width: 768px){
    .account-managers-page{
        padding: 0 14px;
        margin: 18px auto;
    }

    .account-managers-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .account-managers-card{
        padding: 20px 16px;
        border-radius: 20px;
    }

    .page-title-row,
    .toolbar{
        flex-direction: column;
        align-items: stretch;
    }

    .page-title{
        font-size: 1.55rem;
    }

    .hero-actions{
        justify-content: flex-start;
    }

    .toolbar-search{
        max-width: 100%;
    }

    .managers-grid{
        grid-template-columns: 1fr;
    }

    .manager-footer{
        flex-direction: column;
        align-items: stretch;
    }

    .manager-link{
        width: 100%;
    }
}
</style>

<div class="account-managers-page">
    <div class="account-managers-shell">
        <div class="account-managers-card">

            <div class="page-header">
                <div class="page-kpi">
                    <p class="page-kpi-label">إجمالي المدراء</p>
                    <div class="page-kpi-value">{{ $managersCount }}</div>
                </div>

                <div class="page-hero">
                    <div class="page-title-row">
                        <div class="page-title-wrap">
                            <h1 class="page-title">
                                مدراء الحسابات
                                <i class="fas fa-user-tie"></i>
                            </h1>
                            <p class="page-subtitle">
                                استعرض مدراء الحسابات بشكل أوضح، وادخل مباشرة إلى قائمة المستخدمين التابعين لكل مدير من خلال بطاقات مرتبة ومتناسقة مع ستايل لوحة التحكم.
                            </p>
                        </div>

                        <div class="hero-actions">
                            <div class="toolbar-chip">
                                <i class="fas fa-layer-group"></i>
                                بطاقات منظمة لسهولة الوصول
                            </div>

                            <div class="toolbar-chip">
                                <i class="fas fa-bolt"></i>
                                انتقال مباشر إلى المستخدمين
                            </div>
                        </div>
                    </div>

                    <div class="toolbar">
                        <div class="toolbar-search">
                            <i class="fas fa-search"></i>
                            <input type="text" id="managerSearchInput" placeholder="ابحث بالاسم أو البريد الإلكتروني..." />
                        </div>
                    </div>
                </div>
            </div>

            @if($accountManagers->count())
                <div class="managers-grid" id="managersGrid">
                    @foreach($accountManagers as $manager)
                        <div class="manager-card" data-search="{{ strtolower(trim(($manager->name ?? '') . ' ' . ($manager->email ?? ''))) }}">
                            <div class="manager-head">
                                <div class="manager-head-main">
                                    <h2 class="manager-name">{{ $manager->name }}</h2>
                                    <p class="manager-role">Account Manager</p>
                                </div>

                                <div class="manager-avatar">
                                    {{ mb_strtoupper(mb_substr($manager->name ?? 'A', 0, 1)) }}
                                </div>
                            </div>

                            <div class="manager-meta">
                                <div class="manager-meta-item">
                                    <div class="manager-meta-main">
                                        <span class="manager-meta-label">البريد الإلكتروني</span>
                                        <span class="manager-meta-value">{{ $manager->email }}</span>
                                    </div>
                                    <i class="fas fa-envelope manager-meta-icon"></i>
                                </div>

                                <div class="manager-meta-item">
                                    <div class="manager-meta-main">
                                        <span class="manager-meta-label">المعرف</span>
                                        <span class="manager-meta-value">#{{ $manager->id }}</span>
                                    </div>
                                    <i class="fas fa-id-badge manager-meta-icon"></i>
                                </div>
                            </div>

                            <div class="manager-footer">
                                <div class="manager-badge">
                                    <i class="fas fa-users"></i>
                                    عرض المستخدمين التابعين
                                </div>

                                <a href="{{ route('admin.superadmin.account-manager.users', $manager->id) }}" class="manager-link">
                                    <span>فتح القائمة</span>
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-managers-msg">
                    <i class="fas fa-user-slash"></i>
                    <h3>لا يوجد مدراء حسابات حاليًا</h3>
                    <p>لم يتم العثور على أي مدير حساب داخل النظام في الوقت الحالي.</p>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('managerSearchInput');
    const cards = document.querySelectorAll('.manager-card');

    if (!searchInput || !cards.length) return;

    searchInput.addEventListener('input', function () {
        const value = this.value.trim().toLowerCase();

        cards.forEach(card => {
            const haystack = card.getAttribute('data-search') || '';
            if (!value || haystack.includes(value)) {
                card.classList.remove('hidden-by-search');
            } else {
                card.classList.add('hidden-by-search');
            }
        });
    });
});
</script>

@endsection