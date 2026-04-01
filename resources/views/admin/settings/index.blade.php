@extends('layouts.admin')

@section('title', 'إعدادات النظام')

@section('content')

<style>
.settings-page{
    max-width: 1280px;
    margin: 26px auto;
    padding: 0 20px;
}

.settings-shell{
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.48);
    border-radius: 28px;
    box-shadow: 0 22px 55px rgba(15,23,42,.10);
    padding: 18px;
}

.settings-card{
    background: linear-gradient(180deg, rgba(255,255,255,.96), rgba(248,250,252,.92));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 24px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
    overflow: hidden;
}

.settings-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 28px 28px 22px;
}

.settings-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 2rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.02em;
}

.settings-title i{
    width: 46px;
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.15);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
}

.settings-subtitle{
    margin: 8px 0 0;
    color: #64748b;
    font-size: .98rem;
    font-weight: 600;
}

.settings-alert{
    margin: 0 28px 20px;
    border-radius: 16px;
    padding: 15px 18px;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 10px;
}

.settings-alert.success{
    color: #166534;
    background: rgba(220,252,231,.96);
    border: 1px solid rgba(34,197,94,.14);
}

.settings-body{
    padding: 0 28px 28px;
}

.settings-form{
    display: grid;
    gap: 18px;
}

.settings-section{
    background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(248,250,252,.88));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 22px;
    padding: 22px;
    box-shadow: 0 10px 24px rgba(15,23,42,.04);
}

.settings-section-head{
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

.settings-section-head i{
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.12);
}

.settings-section-head h2{
    margin: 0;
    font-size: 1.28rem;
    font-weight: 900;
    color: #0f172a;
}

.settings-section-note{
    margin: 6px 0 0;
    color: #64748b;
    font-size: .92rem;
    font-weight: 600;
}

.settings-field{
    display: grid;
    gap: 10px;
    margin-bottom: 16px;
}

.settings-field:last-child{
    margin-bottom: 0;
}

.settings-label{
    font-size: .98rem;
    font-weight: 800;
    color: #0f172a;
}

.settings-input{
    width: 100%;
    height: 52px;
    border-radius: 16px;
    border: 1px solid rgba(203,213,225,.92);
    background: rgba(255,255,255,.98);
    padding: 0 16px;
    font-size: 1rem;
    color: #0f172a;
    transition: all .2s ease;
    box-shadow: inset 0 1px 2px rgba(15,23,42,.03);
}

.settings-input:focus{
    outline: none;
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    background: #fff;
}

.toggle-list{
    display: grid;
    gap: 12px;
}

.toggle-row{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    border: 1px solid rgba(226,232,240,.9);
    background: rgba(248,250,252,.92);
    border-radius: 18px;
    padding: 16px 18px;
    transition: all .2s ease;
}

.toggle-row:hover{
    border-color: rgba(34,197,94,.14);
    background: rgba(240,253,244,.88);
    transform: translateY(-1px);
}

.toggle-info{
    min-width: 0;
}

.toggle-title{
    margin: 0;
    color: #0f172a;
    font-size: 1rem;
    font-weight: 800;
    line-height: 1.5;
}

.toggle-help{
    margin: 4px 0 0;
    color: #64748b;
    font-size: .88rem;
    font-weight: 600;
}

.toggle-control{
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.toggle-control input[type="checkbox"]{
    width: 20px;
    height: 20px;
    accent-color: #16a34a;
    cursor: pointer;
}

.settings-actions{
    display: flex;
    justify-content: flex-start;
    margin-top: 6px;
}

.settings-submit{
    border: none;
    border-radius: 18px;
    min-height: 52px;
    padding: 14px 28px;
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    font-size: 1rem;
    font-weight: 900;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    transition: all .22s ease;
    box-shadow: 0 16px 32px rgba(34,197,94,.22);
}

.settings-submit:hover{
    transform: translateY(-2px);
    box-shadow: 0 20px 38px rgba(34,197,94,.28);
}

.questionnaire-panel{
    margin-top: 22px;
    background: linear-gradient(180deg, rgba(255,255,255,.95), rgba(248,250,252,.90));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 24px;
    padding: 22px;
    box-shadow: 0 10px 24px rgba(15,23,42,.04);
}

.questionnaire-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

.questionnaire-title-wrap{
    min-width: 0;
}

.questionnaire-title{
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #0f172a;
    font-size: 1.28rem;
    font-weight: 900;
}

.questionnaire-title i{
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.96), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.12);
}

.questionnaire-subtitle{
    margin: 6px 0 0;
    color: #64748b;
    font-size: .92rem;
    font-weight: 600;
}

.settings-link-btn{
    text-decoration: none;
    border-radius: 16px;
    min-height: 50px;
    padding: 13px 22px;
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    font-size: .95rem;
    font-weight: 900;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all .22s ease;
    box-shadow: 0 14px 28px rgba(34,197,94,.20);
}

.settings-link-btn:hover{
    transform: translateY(-2px);
    box-shadow: 0 18px 34px rgba(34,197,94,.26);
}

.stats-grid{
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 14px;
}

.stat-card{
    position: relative;
    overflow: hidden;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.94));
    border: 1px solid rgba(226,232,240,.9);
    border-radius: 20px;
    padding: 18px;
    box-shadow: 0 10px 22px rgba(15,23,42,.04);
}

.stat-card::before{
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 4px;
    background: linear-gradient(135deg, #16a34a, #4ade80);
    opacity: .9;
}

.stat-label{
    margin: 0 0 10px;
    color: #475569;
    font-size: .92rem;
    font-weight: 800;
}

.stat-number{
    color: #0f172a;
    font-size: 2.2rem;
    line-height: 1;
    font-weight: 900;
    letter-spacing: -.03em;
}

.stat-caption{
    margin-top: 8px;
    color: #64748b;
    font-size: .82rem;
    font-weight: 700;
}

@media (max-width: 1024px){
    .stats-grid{
        grid-template-columns: repeat(2, minmax(0,1fr));
    }
}

@media (max-width: 768px){
    .settings-page{
        padding: 0 14px;
        margin: 18px auto;
    }

    .settings-shell{
        padding: 12px;
        border-radius: 22px;
    }

    .settings-header,
    .settings-body{
        padding-left: 18px;
        padding-right: 18px;
    }

    .settings-header{
        padding-top: 22px;
        padding-bottom: 18px;
    }

    .settings-title{
        font-size: 1.55rem;
    }

    .toggle-row{
        align-items: flex-start;
    }

    .questionnaire-head{
        flex-direction: column;
        align-items: stretch;
    }

    .settings-link-btn,
    .settings-submit{
        width: 100%;
    }

    .stats-grid{
        grid-template-columns: 1fr;
    }
}
</style>

@php
$maleCount = $questions->where('type', 'male')->count();
$femaleCount = $questions->where('type', 'female')->count();
$mediatorCount = $questions->where('type', 'mediator')->count();
$totalCount = $questions->count();
@endphp

<div class="settings-page">
    <div class="settings-shell">
        <div class="settings-card">
            <div class="settings-header">
                <div>
                    <h1 class="settings-title">
                        <i class="fas fa-cog"></i>
                        {{ __('إعدادات النظام') }}
                    </h1>
                    <p class="settings-subtitle">تحكم في إعدادات المنصة العامة والخصوصية وطرق التحقق بشكل أوضح وأكثر احترافية</p>
                </div>
            </div>

            @if(session('success'))
                <div class="settings-alert success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="settings-body">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="settings-form">
                    @csrf

                    <section class="settings-section">
                        <div class="settings-section-head">
                            <i class="fas fa-sliders-h"></i>
                            <div>
                                <h2>{{ __('الإعدادات العامة') }}</h2>
                                <p class="settings-section-note">تعديل المعلومات الأساسية الخاصة بالموقع وحالة تشغيله</p>
                            </div>
                        </div>

                        <div class="settings-field">
                            <label class="settings-label">{{ __('اسم الموقع') }}</label>
                            <input
                                type="text"
                                name="site_name"
                                value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                                required
                                class="settings-input"
                            />
                        </div>

                        <div class="toggle-list">
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <p class="toggle-title">{{ __('وضع الصيانة') }}</p>
                                    <p class="toggle-help">عند التفعيل سيتم تقييد الوصول العام للموقع أثناء الصيانة أو التحديثات</p>
                                </div>
                                <div class="toggle-control">
                                    <input
                                        type="checkbox"
                                        name="maintenance_mode"
                                        value="1"
                                        {{ old('maintenance_mode', $settings['maintenance_mode'] ?? false) ? 'checked' : '' }}
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="settings-section">
                        <div class="settings-section-head">
                            <i class="fas fa-user-shield"></i>
                            <div>
                                <h2>{{ __('إعدادات الخصوصية') }}</h2>
                                <p class="settings-section-note">التحكم في البيانات التي تظهر للمستخدمين داخل المنصة</p>
                            </div>
                        </div>

                        <div class="toggle-list">
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <p class="toggle-title">{{ __('عرض رقم الجوال') }}</p>
                                    <p class="toggle-help">إظهار أو إخفاء رقم الهاتف في الأماكن المسموح بها داخل النظام</p>
                                </div>
                                <div class="toggle-control">
                                    <input
                                        type="checkbox"
                                        name="show_phone_number"
                                        value="1"
                                        {{ old('show_phone_number', $settings['show_phone_number'] ?? true) ? 'checked' : '' }}
                                    />
                                </div>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <p class="toggle-title">{{ __('عرض المدينة') }}</p>
                                    <p class="toggle-help">إظهار المدينة في واجهات المستخدمين والبيانات ذات الصلة</p>
                                </div>
                                <div class="toggle-control">
                                    <input
                                        type="checkbox"
                                        name="show_city"
                                        value="1"
                                        {{ old('show_city', $settings['show_city'] ?? true) ? 'checked' : '' }}
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="settings-section">
                        <div class="settings-section-head">
                            <i class="fas fa-key"></i>
                            <div>
                                <h2>{{ __('إعدادات OTP') }}</h2>
                                <p class="settings-section-note">تحديد القنوات المتاحة لإرسال رمز التحقق للمستخدمين</p>
                            </div>
                        </div>

                        <div class="toggle-list">
                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <p class="toggle-title">{{ __('تمكين OTP عبر البريد الإلكتروني') }}</p>
                                    <p class="toggle-help">السماح بإرسال رمز التحقق باستخدام البريد الإلكتروني</p>
                                </div>
                                <div class="toggle-control">
                                    <input
                                        type="checkbox"
                                        name="otp_email_enabled"
                                        value="1"
                                        {{ old('otp_email_enabled', $settings['otp_email_enabled'] ?? false) ? 'checked' : '' }}
                                    />
                                </div>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <p class="toggle-title">{{ __('تمكين OTP عبر الواتساب') }}</p>
                                    <p class="toggle-help">السماح بإرسال رمز التحقق عبر واتساب عند توفر التكامل</p>
                                </div>
                                <div class="toggle-control">
                                    <input
                                        type="checkbox"
                                        name="otp_whatsapp_enabled"
                                        value="1"
                                        {{ old('otp_whatsapp_enabled', $settings['otp_whatsapp_enabled'] ?? false) ? 'checked' : '' }}
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="settings-actions">
                        <button type="submit" class="settings-submit">
                            <i class="fas fa-save"></i>
                            {{ __('حفظ الإعدادات') }}
                        </button>
                    </div>
                </form>

                <section class="questionnaire-panel">
                    <div class="questionnaire-head">
                        <div class="questionnaire-title-wrap">
                            <h2 class="questionnaire-title">
                                <i class="fas fa-clipboard-list"></i>
                                {{ __('أسئلة الاستبيان') }}
                            </h2>
                            <p class="questionnaire-subtitle">ملخص سريع لعدد الأسئلة حسب النوع مع إمكانية الانتقال للإدارة المتقدمة</p>
                        </div>

                        <a
                            href="{{ route('admin.questionnaire_user_questions.index') }}"
                            class="settings-link-btn"
                        >
                            <i class="fas fa-cogs"></i>
                            {{ __('إدارة متقدمة للأسئلة') }}
                        </a>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <p class="stat-label">إجمالي الأسئلة</p>
                            <div class="stat-number">{{ $totalCount }}</div>
                            <div class="stat-caption">كل أسئلة الاستبيان داخل النظام</div>
                        </div>

                        <div class="stat-card">
                            <p class="stat-label">أسئلة الرجال</p>
                            <div class="stat-number">{{ $maleCount }}</div>
                            <div class="stat-caption">الأسئلة المخصصة لفئة الرجال</div>
                        </div>

                        <div class="stat-card">
                            <p class="stat-label">أسئلة النساء</p>
                            <div class="stat-number">{{ $femaleCount }}</div>
                            <div class="stat-caption">الأسئلة المخصصة لفئة النساء</div>
                        </div>

                        <div class="stat-card">
                            <p class="stat-label">أسئلة الوسطاء</p>
                            <div class="stat-number">{{ $mediatorCount }}</div>
                            <div class="stat-caption">الأسئلة المخصصة لفئة الوسطاء</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

@endsection