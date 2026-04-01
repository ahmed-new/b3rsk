@extends('layouts.user')
@section('title', 'جميع النساء تحت إشرافك')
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
    height: fit-content;
    position: sticky;
    top: 70px;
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
    background: #e5f3eb!important;
    transition: background 0.3s;
}

.btn-outline-success:focus,
.btn-outline-success:hover {
    background: #c3e5d1!important;
    color: #245339!important;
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
    border-collapse: separate !important; /* To keep border-radius visible */
    border-spacing: 0 8px;
}

.table th {
    color: #5A936B;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
    padding: 12px 10px;
}

.table td {
    text-align: center !important;
    vertical-align: middle !important;
    padding: 12px 10px;
    color: #3f5244;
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
            <a href="{{ route('mediator.dashboard') }}">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}" class="active">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}">إضافة أنثى جديدة</a>
            <a href="{{ route('mediator.contactRequests') }}">الطلبات</a>
        </div>
    </nav>

    <main class="profile-main-area">
        <header class="header-bar">لوحة تحكم الوسيطة</header>

        <section class="page-body">

            <div class="filter-section">
                <input id="searchInput" class="form-control" placeholder="ابحث بالاسم أو البريد الإلكتروني..." style="max-width: 320px; min-width: 150px;" />
                <select id="ageFilter" class="form-select" style="max-width: 180px; min-width: 130px;">
                    <option value="">فلترة بالعمر</option>
                    <option value="18-25">18 - 25</option>
                    <option value="26-35">26 - 35</option>
                    <option value="36-45">36 - 45</option>
                    <option value="46+">46+</option>
                </select>
                <select id="cityFilter" class="form-select" style="max-width: 180px; min-width: 130px;">
                    <option value="">فلترة بالمدينة</option>
                    @php
                        $cities = $women->pluck('profile.residence')->unique()->filter();
                    @endphp
                    @foreach($cities as $city)
                    <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
                <button id="resetFilters" class="btn btn-outline-success" style="min-width: 120px;">إعادة تعيين</button>
            </div>

            <div class="table-responsive flex-grow-1">
                <table id="womenTable" class="table table-striped table-hover table-bordered align-middle">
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
                            <td><span class="badge bg-success px-2">{{ $woman->completionPercent }}%</span></td>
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
    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        ageFilter.value = '';
        cityFilter.value = '';
        filterRows();
    });
});
</script>
@endsection
