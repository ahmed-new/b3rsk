@extends('layouts.user')
@section('title', 'لوحة تحكم الوسيطة')
@section('content')

<style>
.profile-wrapper {
    background: #f9fafb;
    min-height: 100vh;
    padding: 32px 0 0 0;
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.profile-sidebar {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 32px 16px;
    min-width: 220px;
    margin-right: 34px;
    margin-top: 0;
    position: sticky;
    top: 70px;
    height: fit-content;
    flex-shrink: 0;
}
.profile-sidebar .sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.profile-sidebar .sidebar-menu a {
    display: block;
    color: #245339;
    font-weight: 600;
    font-size: 1.09rem;
    padding: 12px 22px;
    border-radius: 9px;
    text-decoration: none;
    margin-bottom: 7px;
    transition: background 0.25s;
}
.profile-sidebar .sidebar-menu a.active,
.profile-sidebar .sidebar-menu a:hover {
    background-color: #e5f3eb;
    color: #5A936B;
    font-weight: 700;
}
.profile-main-area {
    flex: 1;
    max-width: 1200px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(90,147,107,.10);
    padding: 36px 38px 48px 38px;
    margin: 0 28px 28px 0;
    display: flex;
    flex-direction: column;
    overflow-x: auto;
}
@media (max-width: 900px) {
    .profile-wrapper { 
        flex-direction: column; 
        padding: 14px 15px 0 15px;
        align-items: center;
    }
    .profile-sidebar {
        margin: 0 0 18px 0;
        position: static;
        width: 100%;
        max-width: 320px;
    }
    .profile-main-area {
        margin: 0;
        max-width: 100%;
        padding: 24px 20px 40px 20px;
    }
}
.header-bar {
    background: #5A936B;
    color: #fff;
    border-radius: 14px;
    padding: 17px 23px;
    font-size: 1.18rem;
    font-weight: bold;
    margin-bottom: 22px;
    text-align: right;
}
.stat-cards {
    display: flex;
    gap: 22px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}
.stat-card {
    background: #f6f9f7;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(90,147,107,0.05);
    padding: 22px 28px;
    flex: 1 1 220px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 180px;
}
.stat-card .icon {
    font-size: 2.5rem;
    color: #5A936B;
    margin-bottom: 10px;
}
.stat-card .label {
    font-weight: 700;
    color: #3f5244;
    font-size: 1.1rem;
    margin-bottom: 4px;
    text-align: center;
}
.stat-card .num {
    font-size: 1.75rem;
    font-weight: 800;
    color: #245339;
    text-align: center;
}

.filter-section {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 28px;
    align-items: center;
    background: #f6f9f7;
    padding: 14px 16px;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(90,147,107,.07);
}

.btn-outline-success {
    border-color: #5A936B;
    color: #5A936B !important;
    border-radius: 7px;
    font-weight: 700;
    background: #e5f3eb !important;
    transition: background 0.3s;
}

.btn-outline-success:focus,
.btn-outline-success:hover {
    background: #c3e5d1 !important;
    color: #245339 !important;
}

.table-responsive {
    margin-top: 18px;
    width: 100%;
    overflow-x: auto;
}

.table {
    background: #fbfbfb;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 12px;
    min-width: 700px;
    border-collapse: separate !important;
    border-spacing: 0 8px;
}

.table th, .table td {
    text-align: center !important;
    vertical-align: middle !important;
    padding: 12px 10px;
    color: #3f5244;
}

.table th {
    color: #5A936B;
    font-weight: bold;
}

.table tbody tr {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(90,147,107,0.04);
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background: #eef7f1;
}

.badge.bg-success {
    background: #38c674;
    color: #fff;
    font-weight: 600;
    border-radius: 5px;
    font-size: 1.02rem;
    padding: 5px 12px;
    display: inline-block;
    min-width: 42px;
}

.btn-outline-primary {
    color: #245339;
    border: 1px solid #245339;
    border-radius: 7px;
    padding: 5px 12px;
    font-size: 0.9rem;
    transition: background-color 0.22s;
}

.btn-outline-primary:hover {
    background: #e5f3eb;
    color: #5A936B;
}

.btn-outline-success.me-2 {
    margin-left: 7px;
}

@media (max-width: 480px) {
    .filter-section {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-section > * {
        width: 100% !important;
    }
}
</style>

<div class="profile-wrapper">
    <nav class="profile-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('mediator.dashboard') }}" class="nav-link active">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}">إضافة أنثى جديدة</a>
            <a href="{{ route('mediator.contactRequests') }}">الطلبات</a>
        </div>
    </nav>
    <main class="profile-main-area">
        <header class="header-bar">لوحة تحكم الوسيطة</header>

        <section class="page-body">
            <div class="stat-cards">
                <div class="stat-card">
                    <span class="icon"><i class="fas fa-users"></i></span>
                    <div class="label">إجمالي النساء</div>
                    <div class="num">{{ $stats['total_women'] }}</div>
                </div>

                <div class="stat-card">
                    <span class="icon"><i class="fas fa-list-alt"></i></span>
                    <div class="label">الطلبات الجديدة</div>
                    <div class="num">{{ $stats['new_requests'] ?? 0 }}</div>
                </div>
            </div>

            <div class="filter-section">
                <input id="searchInput" class="form-control" placeholder="ابحث بالاسم أو البريد الإلكتروني..." style="max-width: 320px; min-width: 150px;" />
                <select id="ageFilter" class="form-select" style="max-width: 180px; min-width: 130px;">
                    <option value="">بالعمر</option>
                    <option value="18-25">18-25</option>
                    <option value="26-35">26-35</option>
                    <option value="36-45">36-45</option>
                    <option value="46+">46+</option>
                </select>
                <select id="cityFilter" class="form-select" style="max-width: 180px; min-width: 130px;">
                    <option value="">بالمدينة</option>
                    @php $cities = $women->pluck('profile.residence')->unique()->filter(); @endphp
                    @foreach($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
                <button id="resetFilters" class="btn btn-outline-success" style="min-width: 120px;">إعادة تعيين</button>
            </div>

            <div class="table-responsive flex-grow-1">
                <table id="womenTable" class="table table-striped table-hover table-bordered align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>العمر</th>
                            <th>المدينة</th>
                            <th>نسبة اكتمال الملفات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($women->take(10) as $woman)
                        @php
                            $age = $woman->profile->age ?? '-';
                            $city = $woman->profile->residence ?? '-';
                        @endphp
                        <tr data-age="{{ $age }}" data-city="{{ $city }}">
                            <td>{{ $woman->name }}</td>
                            <td>{{ $woman->email }}</td>
                            <td>{{ $woman->profile->age ?? ($woman->questionnaires->count() ? $woman->questionnaires->first()->questionnaireAnswers->firstWhere('question_key', 'q_age')->answer ?? '---' : '---') }}</td>
                            <td>
                                {{ $woman->profile->residence 
                                    ?? $woman->questionnaires->first()?->questionnaireAnswers->where('question_key','q_city')->first()?->answer 
                                    ?? '---' 
                                }}
                            </td>
                            <td><span class="badge bg-success px-2">{{ $woman->completionPercent ?? 0 }}%</span></td>
                            <td>
                                <a href="{{ route('mediator.showWoman', $woman->id) }}" class="btn btn-sm btn-outline-success me-2"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('mediator.editWoman', $woman->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        {{-- Add this section at the end of the mediator dashboard --}}

<!-- Delete Account Section for Mediator -->
<div style="
    background: #f7fbf7;
    border: 1px solid #cce4d3;
    border-radius: 9px;
    padding: 20px;
    margin-top: 40px;
    margin-bottom: 30px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
">
    <h3 style="
        color: #c53030;
        font-weight: 700;
        margin-bottom: 20px;
        text-align: center;
        font-size: 1.3rem;
        padding-bottom: 10px;
        border-bottom: 2px solid #fed7d7;
    ">
        🗑️ حذف حساب الوسيطة
    </h3>
    
    <div style="
        background: #fff5f5;
        border: 1px solid #fed7d7;
        border-radius: 7px;
        padding: 15px;
        margin-bottom: 25px;
        color: #742a2a;
        line-height: 1.6;
        font-size: 0.95rem;
    ">
        ⚠️ <strong>تنبيه:</strong> طلب حذف حساب الوسيطة يتطلب موافقة الإدارة. بعد تقديم الطلب، سيتم مراجعته من قبل المسؤول. لا يمكن التراجع عن عملية الحذف بعد الموافقة.
    </div>

    @php
        $hasPendingDeletionRequest = auth()->user()->deletionRequests()
            ->where('status', 'pending')
            ->exists();
    @endphp

    @if($hasPendingDeletionRequest)
        <div style="
            background: #e6fffa;
            border: 1px solid #4fd1c7;
            padding: 20px;
            border-radius: 7px;
            text-align: center;
            color: #234e52;
            margin-top: 10px;
        ">
            <p style="margin-bottom: 15px; font-weight: 500;">
                لديك طلب حذف قيد الانتظار. سيتم مراجعته من قبل الإدارة قريبًا.
            </p>
            <form method="POST" action="{{ route('mediator.deletion.cancel') }}" style="margin-top: 10px;">
                @csrf
                <button type="submit" style="
                    background-color: #718096;
                    color: white;
                    border: none;
                    padding: 10px 25px;
                    border-radius: 7px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: background-color 0.3s ease;
                ">
                    إلغاء طلب الحذف
                </button>
            </form>
        </div>
    @else
        <!-- Container with border that wraps everything -->
        <div style="
            border: 1px solid #cce4d3;
            border-radius: 9px;
            background: #f7fbf7;
            overflow: hidden;
        ">
            <form method="POST" action="{{ route('mediator.deletion.request') }}" id="deleteForm" style="margin: 0;">
                @csrf
                
                <div style="padding: 20px;">
                    <label for="reason" style="
                        display: block;
                        margin-bottom: 10px;
                        font-weight: 600;
                        color: #245339;
                        text-align: right;
                        font-size: 1rem;
                    ">سبب طلب الحذف (مطلوب)</label>
                    
                    <textarea 
                        id="reason" 
                        name="reason" 
                        style="
                            width: 100%;
                            padding: 12px 15px;
                            border: 1px solid #e2e8f0;
                            border-radius: 7px;
                            font-size: 1rem;
                            min-height: 120px;
                            background: #f8fafc;
                            color: #2d3748;
                            resize: vertical;
                            font-family: inherit;
                            transition: all 0.2s ease;
                            box-sizing: border-box;
                            margin: 0;
                            display: block;
                        "
                        placeholder="يرجى كتابة سبب طلب حذف حساب الوسيطة..."
                        required
                    >{{ old('reason') }}</textarea>
                    
                    @error('reason')
                        <small style="color: #c53030; font-size: 0.9rem; margin-top: 5px; display: block;">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div style="
                    display: flex;
                    gap: 15px;
                    justify-content: center;
                    padding: 15px 20px;
                    background: #f0f7f3;
                    border-top: 1px solid #cce4d3;
                ">
                    <button type="button" onclick="confirmDeletion()" style="
                        background-color: #c53030;
                        color: white;
                        border: none;
                        padding: 12px 30px;
                        border-radius: 7px;
                        font-weight: 600;
                        cursor: pointer;
                        transition: background-color 0.3s ease;
                        font-size: 1rem;
                        min-width: 200px;
                    ">
                        تقديم طلب حذف الحساب
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

<script>
function confirmDeletion() {
    if (confirm('هل أنت متأكد من رغبتك في تقديم طلب حذف حساب الوسيطة؟ سيتم إرسال الطلب للإدارة للموافقة.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const ageFilter = document.getElementById('ageFilter');
    const cityFilter = document.getElementById('cityFilter');
    const resetBtn = document.getElementById('resetFilters');
    const table = document.getElementById('womenTable');
    if (!table) return;
    const rows = table.querySelectorAll('tbody tr');

    function filterRows() {
        let searchText = searchInput.value.toLowerCase();
        let ageValue = ageFilter.value;
        let cityValue = cityFilter.value;
        rows.forEach(row => {
            let name = row.cells[0].textContent.toLowerCase();
            let email = row.cells[1].textContent.toLowerCase();
            let age = row.getAttribute('data-age');
            let city = row.getAttribute('data-city');

            let matchesSearch = (name.includes(searchText) || email.includes(searchText));
            let matchesAge = true;
            if (ageValue) {
                let ageNum = parseInt(age);
                if (ageValue === '18-25') matchesAge = ageNum >= 18 && ageNum <= 25;
                else if (ageValue === '26-35') matchesAge = ageNum >= 26 && ageNum <= 35;
                else if (ageValue === '36-45') matchesAge = ageNum >= 36 && ageNum <= 45;
                else if (ageValue === '46+') matchesAge = ageNum >= 46;
                else matchesAge = true;
            }
            let matchesCity = cityValue ? city === cityValue : true;
            row.style.display = (matchesSearch && matchesAge && matchesCity) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterRows);
    ageFilter.addEventListener('change', filterRows);
    cityFilter.addEventListener('change', filterRows);
    resetBtn.addEventListener('click', function() {
        searchInput.value = '';
        ageFilter.value = '';
        cityFilter.value = '';
        filterRows();
    });
});
</script>

@endsection
