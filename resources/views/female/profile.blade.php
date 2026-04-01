@extends('layouts.user')
@section('title', 'الملف الشخصي للأنثى')

@section('content')
@php
    $fmt = fn($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
    $profileFieldItems = $profileFieldItems ?? [];
    $answeredQuestionItems = $answeredQuestionItems ?? [];
@endphp

<style>
.profile-wrapper{display:flex;gap:24px;max-width:1280px;margin:32px auto;padding:0 16px;align-items:flex-start}
.profile-sidebar{width:250px;background:#fff;border-radius:20px;padding:20px 16px;box-shadow:0 10px 30px rgba(90,147,107,.10);border:1px solid rgba(90,147,107,.10);position:sticky;top:90px}
.sidebar-menu{display:flex;flex-direction:column;gap:10px}
.sidebar-menu a{display:block;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:800;color:#245339;background:#fff;border:1px solid #d6eadc;transition:.2s ease}
.sidebar-menu a.active,.sidebar-menu a:hover{background:#e8f4ec;color:#245339;border-color:#bcd9c5}
.profile-main-area{flex:1;background:#fff;border-radius:24px;padding:28px;border:1px solid rgba(90,147,107,.10);box-shadow:0 10px 30px rgba(90,147,107,.10)}
.page-hero{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.page-hero-title{display:flex;align-items:center;gap:14px}
.page-hero-icon{width:58px;height:58px;border-radius:18px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#5A936B,#22c55e);color:#fff;font-size:1.4rem;box-shadow:0 16px 30px rgba(90,147,107,.22)}
.page-hero h1{font-size:1.65rem;font-weight:900;color:#0f172a;margin:0}
.page-hero p{margin:6px 0 0;color:#64748b;font-size:.98rem;line-height:1.8;font-weight:700}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap}
.ui-btn{min-height:46px;padding:0 18px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;font-size:.95rem;font-weight:900;border:none;cursor:pointer}
.ui-btn.primary{background:linear-gradient(135deg,#5A936B,#22c55e);color:#fff !important;box-shadow:0 14px 28px rgba(90,147,107,.22)}
.ui-btn.outline{background:#fff;color:#245339 !important;border:1px solid rgba(90,147,107,.25);box-shadow:0 10px 20px rgba(15,23,42,.05)}
.notice{border-radius:14px;padding:14px 16px;margin:14px 0;font-weight:800;line-height:1.8}
.notice-success{background:#e8f7ee;border:1px solid #bfe3cc;color:#245339}
.notice-error{background:#fff2f2;border:1px solid #f7c7c7;color:#a33}
.section-card{background:#fcfefd;border:1px solid rgba(90,147,107,.10);border-radius:20px;box-shadow:0 10px 24px rgba(15,23,42,.05);overflow:hidden;margin-top:18px}
.section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 18px;border-bottom:1px solid rgba(15,23,42,.06);background:linear-gradient(180deg,rgba(90,147,107,.10),rgba(90,147,107,.04))}
.section-title{display:flex;align-items:center;gap:10px;font-size:1.08rem;font-weight:900;color:#0f172a;margin:0}
.section-title i{color:#5A936B}
.section-note{color:#64748b;font-size:.9rem;font-weight:700}
.card-body{padding:18px}
.smart-progress-grid{display:grid;gap:16px}
.smart-progress-top{display:grid;grid-template-columns:180px 1fr;gap:18px;align-items:center}
.smart-progress-ring{width:140px;height:140px;margin:auto;position:relative;border-radius:50%;background:conic-gradient(#5A936B calc(var(--percent) * 1%), #e7efe9 0);display:flex;align-items:center;justify-content:center;box-shadow:inset 0 0 0 10px rgba(90,147,107,.08)}
.smart-progress-ring::before{content:'';width:94px;height:94px;border-radius:50%;background:#fff;border:1px solid rgba(90,147,107,.10);box-shadow:0 8px 18px rgba(15,23,42,.05)}
.smart-progress-ring span{position:absolute;font-size:1.35rem;font-weight:900;color:#245339}
.smart-progress-copy h3{margin:0 0 8px;font-size:1.15rem;color:#0f172a;font-weight:900}
.smart-progress-copy p{margin:0;color:#64748b;line-height:1.9;font-weight:700}
.smart-progress-bars{display:grid;gap:12px}
.progress-row{background:#fff;border:1px solid rgba(15,23,42,.08);border-radius:16px;padding:12px 14px;box-shadow:0 8px 20px rgba(15,23,42,.04)}
.progress-row-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;font-weight:900;color:#245339}
.progress-meta{font-size:.9rem;color:#64748b;font-weight:800}
.progress-track{height:8px;border-radius:999px;background:#e9f1ec;overflow:hidden}
.progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#5A936B,#22c55e)}
.missing-list{background:#fffdf3;border:1px solid #f1df9c;color:#7a5d00;padding:14px 16px;border-radius:16px}
.missing-list h4{margin:0 0 8px;font-size:1rem;font-weight:900}
.missing-list ul{margin:0;padding-right:18px}
.missing-list li{margin-bottom:6px;font-weight:700}
.profile-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.info-card{background:#fff;border:1px solid rgba(15,23,42,.08);border-radius:16px;padding:14px;box-shadow:0 8px 20px rgba(15,23,42,.04)}
.info-card.full{grid-column:1 / -1}
.info-label{display:block;text-align:right;font-weight:900;color:#245339;margin-bottom:8px}
.info-value{min-height:48px;border:1px solid #dbe6de;border-radius:12px;padding:12px 14px;background:#f8fbf9;color:#24392C;font-weight:700;line-height:1.9;white-space:pre-wrap}
.delete-account-section{background:#f7fbf7;border:1px solid #cce4d3;border-radius:16px;padding:20px;margin-top:26px}
.delete-account-title{color:#c53030;font-weight:900;margin-bottom:16px;text-align:center;font-size:1.2rem;padding-bottom:10px;border-bottom:2px solid #fed7d7}
.delete-warning{background:#fff5f5;border:1px solid #fed7d7;border-radius:12px;padding:15px;margin-bottom:18px;color:#742a2a;line-height:1.8;font-size:.95rem}
.pending-request{background:#e6fffa;border:1px solid #4fd1c7;padding:20px;border-radius:12px;text-align:center;color:#234e52;margin-top:10px}
.delete-reason-input{width:100%;border:1px solid #e2e8f0;border-radius:12px;font-size:1rem;min-height:120px;background:#f8fafc;color:#2d3748;resize:vertical;font-family:inherit;transition:all .2s ease;display:block;padding:12px}
.btn-danger{background-color:#c53030;color:white;border:none;padding:12px 30px;border-radius:12px;font-weight:700;cursor:pointer;min-width:200px}
.btn-secondary{background-color:#718096;color:white;border:none;padding:12px 30px;border-radius:12px;font-weight:700;cursor:pointer}
@media (max-width: 900px){.profile-wrapper{flex-direction:column}.profile-sidebar{width:100%;position:static}.smart-progress-top{grid-template-columns:1fr}.profile-grid{grid-template-columns:1fr}}
</style>

<div class="profile-wrapper">
    <aside class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('female.profile') }}" class="active">الملف الشخصي</a>
            <a href="{{ route('female.profile.edit') }}">تعديل الملف الشخصي</a>
        </div>
    </aside>

    <main class="profile-main-area">
        <div class="page-hero">
            <div class="page-hero-title">
                <div class="page-hero-icon"><i class="fas fa-id-card"></i></div>
                <div>
                    <h1>الملف الشخصي للأنثى</h1>
                    <p>عرض منظم لبياناتك الأساسية والاستبيان ونسبة الاكتمال في نفس نطاق الحقول المستخدمة في التعديل.</p>
                </div>
            </div>
            <div class="hero-actions">
                <a href="{{ route('female.profile.edit') }}" class="ui-btn primary"><i class="fas fa-pen"></i> تعديل الملف الشخصي</a>
            </div>
        </div>

        @if(session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="notice notice-error">{{ session('error') }}</div>
        @endif

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title"><i class="fas fa-chart-pie"></i> نسبة إتمام الملف</h2>
                <div class="section-note">كلما اكتمل ملفك أكثر، زادت فرص ظهورك بشكل أفضل.</div>
            </div>
            <div class="card-body progress-card">
                <div class="smart-progress-grid">
                    <div class="smart-progress-top">
                        <div class="smart-progress-ring" style="--percent: {{ max(0, min(100, (float) $completionPercent)) }};">
                            <span>{{ $fmt($completionPercent) }}%</span>
                        </div>
                        <div class="smart-progress-copy">
                            <h3>مؤشر اكتمال ملفك</h3>
                            <p>النسبة الكلية تعتمد على الاستبيان الأساسي والبيانات الإضافية بعد التسجيل، حتى يكون عندك تصور واضح عن الناقص قبل التعديل.</p>
                        </div>
                    </div>

                    <div class="smart-progress-bars">
                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>إجمالي اكتمال الملف</span>
                                <span>{{ $fmt($completionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $completionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['filled'] ?? 0 }} / {{ $completionData['total'] ?? 0 }}</div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال الاستبيان</span>
                                <span>{{ $fmt($questionnaireCompletionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $questionnaireCompletionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['questionnaire_filled'] ?? 0 }} / {{ $completionData['questionnaire_total'] ?? 0 }}</div>
                        </div>

                        <div class="progress-row">
                            <div class="progress-row-head">
                                <span>اكتمال البيانات الإضافية بعد التسجيل</span>
                                <span>{{ $fmt($profileExtrasCompletionPercent) }}%</span>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width: {{ max(0, min(100, (float) $profileExtrasCompletionPercent)) }}%"></div></div>
                            <div class="progress-meta">{{ $completionData['profile_filled'] ?? 0 }} / {{ $completionData['profile_total'] ?? 0 }}</div>
                        </div>
                    </div>

                    @if(!empty($missingProfileItems))
                        <div class="missing-list">
                            <h4>ما الذي ينقصك في البيانات الإضافية؟</h4>
                            <ul>
                                @foreach($missingProfileItems as $item)
                                    <li>{{ $item['label'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div style="margin-top:18px;padding:20px;background:#5A936B;border-radius:15px;text-align:center;">
                    <h3 style="color:#fff;margin:0 0 8px;">🚀 اكملي ملفك الشخصي</h3>
                    <p style="font-size:16px;color:#fff;margin:0 0 14px;line-height:1.9;">كلما أكملتي بياناتك أكثر، زادت فرصك في إيجاد الشريك المناسب.</p>
                    <a href="{{ route('female.profile.edit') }}" class="ui-btn outline" style="background:#fff;">ابدئي الآن</a>
                </div>
            </div>
        </section>

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title"><i class="fas fa-user"></i> بيانات الملف التعريفي</h2>
                <div class="section-note">يعرض فقط الحقول غير المكررة مع الاستبيان.</div>
            </div>
            <div class="card-body">
                <div class="profile-grid">
                    @foreach($profileFieldItems as $item)
                        <div class="info-card {{ !empty($item['full']) ? 'full' : '' }}">
                            <span class="info-label">{{ $item['label'] }}</span>
                            <div class="info-value">{{ trim((string) ($item['value'] ?? '')) !== '' ? $item['value'] : '—' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section-card">
            <div class="section-head">
                <h2 class="section-title"><i class="fas fa-list"></i> بيانات الاستبيان</h2>
                <div class="section-note">الأسئلة الحالية وإجاباتك المسجلة.</div>
            </div>
            <div class="card-body">
                <div class="profile-grid">
                    @foreach($answeredQuestionItems as $item)
                        <div class="info-card {{ mb_strlen((string) ($item['answer'] ?? '')) > 60 ? 'full' : '' }}">
                            <span class="info-label">{{ $item['label'] }}</span>
                            <div class="info-value">{{ $item['answer'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="delete-account-section">
            <h3 class="delete-account-title">🗑️ حذف الحساب</h3>
            <div class="delete-warning">
                ⚠️ <strong>تنبيه:</strong> طلب حذف الحساب يتطلب موافقة الإدارة. بعد تقديم الطلب، سيتم مراجعته من قبل المسؤول. لا يمكن التراجع عن عملية الحذف بعد الموافقة.
            </div>

            @if($hasPendingDeletionRequest)
                <div class="pending-request">
                    <p>لديك طلب حذف قيد الانتظار. سيتم مراجعته من قبل الإدارة قريبًا.</p>
                    <form method="POST" action="{{ route('female.deletion.cancel') }}" style="margin-top:10px;">
                        @csrf
                        <button type="submit" class="btn-secondary">إلغاء طلب الحذف</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('female.deletion.request') }}" id="deleteForm">
                    @csrf
                    <label class="info-label" for="reason">سبب طلب الحذف (مطلوب)</label>
                    <textarea id="reason" name="reason" class="delete-reason-input" placeholder="يرجى كتابة سبب طلب حذف الحساب..." required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div class="notice notice-error" style="margin-top:10px;">{{ $message }}</div>
                    @enderror
                    <div style="text-align:center;margin-top:16px;">
                        <button type="button" onclick="confirmDeletion()" class="btn-danger">تقديم طلب حذف الحساب</button>
                    </div>
                </form>
            @endif
        </div>
    </main>
</div>

<script>
function confirmDeletion() {
    if (confirm('هل أنتِ متأكدة من رغبتك في تقديم طلب حذف الحساب؟ سيتم إرسال الطلب للإدارة للموافقة.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection