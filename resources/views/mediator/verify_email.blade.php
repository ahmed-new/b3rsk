@extends('layouts.user')

@section('title', 'التحقق من البريد الإلكتروني - التسجيل الخاص بالوسيطة')

@section('content')
<style>
.email-verify-box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 3px 25px rgba(90,147,107,0.09);
    max-width: 430px;
    padding: 34px 22px 30px 22px;
    margin: 6rem auto 8rem auto;
    text-align: center;
}
.email-verify-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #245339;
    margin-bottom: 22px;
    user-select: none;
    text-align: center;
    padding-right: 8px;
}
.email-success {
    background: #e6f7ed;
    color: #237b43;
    padding: 13px;
    border-radius: 13px;
    font-size: 1.01rem;
    margin-bottom: 19px;
    text-align: right;
}
.email-label {
    display: block;
    margin-bottom: 8px;
    font-size: 1.06rem;
    color: #245339;
    font-weight: bold;
    text-align: right;
}
.email-input {
    width: 90%;
    border: 1.4px solid #d5dfd8;
    border-radius: 14px;
    padding: 14px 15px;
    font-size: 1rem;
    color: #234734;
    background-color: #f9fbfa;
    margin-bottom: 17px;
    transition: border-color 0.18s, box-shadow 0.18s;
}
.email-input:focus {
    border-color: #47884b;
    outline: none;
    background: #fff;
    box-shadow: 0 2px 15px rgba(90,147,107,0.10);
}
.email-submit-btn {
    width: 100%;
    background-color: #5A936B;
    color: #fff;
    border: none;
    border-radius: 17px;
    font-size: 1.14rem;
    padding: 14px 0;
    font-weight: 700;
    transition: background 0.14s, box-shadow 0.14s;
    box-shadow: 0 1px 8px rgba(90,147,107,0.07);
    cursor: pointer;
}
.email-submit-btn:hover,
.email-submit-btn:focus {
    background-color: #47884b;
    box-shadow: 0 2px 12px rgba(80,125,87,.07);
}
@media (max-width: 700px) {
    .email-verify-box {
        padding: 14px 6px 15px 6px;
        margin: 2.4rem auto 3.5rem;
    }
    .email-verify-title {
        font-size: 1.01rem;
        margin-bottom: 14px;
    }
    .email-label {
        font-size: 0.96rem;
        margin-bottom: 7px;
    }
    .email-submit-btn {
        font-size: 1rem;
        padding: 11px 0;
    }
}
</style>
<div class="email-verify-box">
    <h2 class="email-verify-title">يرجى إدخال بريدك الإلكتروني لتلقي كود التحقق</h2>
    @if(session('success'))
        <div class="email-success">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('mediator.sendVerificationCode') }}">
        @csrf
        <label for="email" class="email-label">البريد الإلكتروني:</label>
        <input id="email" name="email" type="email" required class="email-input">
        <button type="submit" class="email-submit-btn">إرسال كود التحقق</button>
    </form>
</div>
@endsection
