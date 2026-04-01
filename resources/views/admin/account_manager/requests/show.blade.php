@extends('layouts.admin')

@section('title', 'إدارة طلب التواصل')

@section('content')
<style>
.manage-requests-container {
    max-width: 940px;
    margin: 48px auto 55px auto;
    background: #232c3b;
    padding: 36px 32px 36px 32px;
    border-radius: 20px;
    box-shadow: 0 10px 38px #17293da0;
    color: #c6d4ffcc;
    direction: rtl;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}
.manage-requests-container h1, h2, h4, h5 {
    color: #cee1ff;
    font-weight: 900;
    margin-bottom: 16px;
}
.manage-requests-container h1 {
    font-size: 1.8rem;
    margin-bottom: 38px;
    text-align: center;
}
.card {
    background: #1a2a5a;
    border-radius: 15px;
    padding: 26px 30px;
    margin-bottom: 38px;
    box-shadow: 0 6px 28px #1c2e6aa1;
}
.card strong {
    color: #96bbff;
}
.card ul {
    list-style-type: none;
    padding-right: 0;
    color: #abbfffe0;
    font-size: 1.02rem;
    font-weight: 600;
}
.card ul li {
    margin-bottom: 8px;
}
p {
    font-size: 1rem;
    color: #a6b5dbcc;
}
select {
    padding: 10px 14px;
    border-radius: 11px;
    border: 1.5px solid #4162a3;
    background: #1d2e62;
    color: #cddcff;
    font-size: 1rem;
    font-weight: 600;
    width: 100%;
    max-width: 200px;
    margin-bottom: 20px;
    transition: border-color 0.22s ease;
}
select:focus {
    border-color: #6996ff;
    outline: none;
    background: #254ea7;
}
button.btn-primary {
    background-color: #2e6ef5;
    padding: 10px 30px;
    border-radius: 12px;
    border: none;
    color: #f0f7ff;
    font-weight: 800;
    cursor: pointer;
    font-size: 1.05rem;
    transition: background-color 0.28s ease;
    user-select: none;
}
button.btn-primary:hover {
    background-color: #174fc1;
}
.alert-success {
    background-color: #224226;
    color: #9ada74;
    padding: 16px 18px;
    border-radius: 14px;
    border: 2px solid #7ee040;
    font-weight: 700;
    margin-bottom: 36px;
    text-align: center;
    user-select: none;
}
.no-requests-msg {
    text-align: center;
    font-size: 1.15rem;
    font-weight: 700;
    color: #8da0d0cc;
    margin-top: 48px;
}
@media(max-width: 720px) {
    .manage-requests-container {
        margin: 30px 12px;
        padding: 28px 22px;
    }
    .manage-requests-container h1 {
        font-size: 1.4rem;
        margin-bottom: 28px;
    }
    .card ul li, p {
        font-size: 0.96rem;
    }
    select {
      max-width: 100%;
    }
    button.btn-primary {
      width: 100%;
    }
}
</style>

<div class="manage-requests-container">
    <h1>إدارة طلب التواصل</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse($sentRequests as $request)
    <h2>بيانات الذكر صاحب الطلب</h2>
    <h4>المرسل: {{ $request->maleUser->name ?? 'غير معروف' }}</h4>
    <h4>الهاتف: {{ $request->maleUser->phone ?? 'غير معروف' }}</h4>
    <h4>البريد: {{ $request->maleUser->email ?? 'غير معروف' }}</h4>

    <div class="card">
        <h2>بيانات الأنثى المرسل إليها الطلب</h2>

        <strong>الاسم :</strong> {{ $request->female->name ?? '' }}<br>
        <strong>البريد :</strong> {{ $request->female->email ?? '' }}<br>
        <strong>الهاتف :</strong> {{ $request->female->phone ?? '' }}<br>

        <h5>بياناتها الشخصية:</h5>
        @if(isset($femaleProfilesTranslated[$request->id]) && count($femaleProfilesTranslated[$request->id]) > 0)
            <ul>
                @foreach($femaleProfilesTranslated[$request->id] as $label => $value)
                    <li><strong>{{ $label }}:</strong> {{ $value }}</li>
                @endforeach
            </ul>
        @else
            <p>لا يوجد ملف شخصي مكتمل للأنثى</p>
        @endif

        <h5>إجابات الاستبيان:</h5>
        @if(isset($femaleQuestionnaireAnswers[$request->id]) && count($femaleQuestionnaireAnswers[$request->id]) > 0)
            <ul>
                @foreach($femaleQuestionnaireAnswers[$request->id] as $questionLabel => $answer)
                    <li><strong>{{ $questionLabel }}:</strong> {{ $answer }}</li>
                @endforeach
            </ul>
        @else
            <p>لا توجد إجابات استبيان</p>
        @endif

        <h5>حالة الطلب الحالية: <span>{{ ucfirst($request->status) }}</span></h5>

        <form method="POST" action="{{ route('admin.account.requests.updateStatus', $request->id) }}">
            @csrf
            @method('PUT')
            <label for="status_{{ $request->id }}">تغيير الحالة:</label>
            <select name="status" id="status_{{ $request->id }}">
                <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="accepted" {{ $request->status == 'accepted' ? 'selected' : '' }}>مقبول</option>
                <option value="rejected" {{ $request->status == 'rejected' ? 'selected' : '' }}>مرفوض</option>
            </select>
            <button type="submit" class="btn-primary">تحديث الحالة</button>
        </form>
    </div>
    @empty
        <p class="no-requests-msg">لا توجد طلبات تواصل.</p>
    @endforelse
</div>
@endsection
