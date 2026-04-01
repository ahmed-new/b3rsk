@extends('layouts.user')

@section('title', 'التحقق من كود البريد الإلكتروني')

@section('content')
<style>
.verify-code-box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 3px 25px rgba(90,147,107,0.09);
    max-width: 430px;
    padding: 34px 22px 30px 22px;
    margin: 6rem auto 8rem auto;
    text-align: center;
}
.verify-code-title {
    font-size: 1.23rem;
    font-weight: 800;
    color: #245339;
    margin-bottom: 23px;
    text-align: center;
    padding-right: 8px;
}
.verify-error {
    background: #ffeaea;
    color: #a12424;
    padding: 13px;
    border-radius: 13px;
    font-size: 1.01rem;
    margin-bottom: 16px;
    text-align: right;
}
.verify-input {
    width: 90%;
    border: 1.4px solid #d5dfd8;
    border-radius: 14px;
    padding: 14px 15px;
    font-size: 1rem;
    color: #234734;
    background-color: #f9fbfa;
    margin-bottom: 19px;
    transition: border-color 0.18s, box-shadow 0.18s;
}
.verify-input:focus {
    border-color: #47884b;
    outline: none;
    background: #fff;
    box-shadow: 0 2px 15px rgba(90,147,107,0.10);
}
.verify-btn {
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
.verify-btn:hover,
.verify-btn:focus {
    background-color: #47884b;
    box-shadow: 0 2px 12px rgba(80,125,87,.07);
}
@media (max-width: 700px) {
    .verify-code-box {
        padding: 14px 6px 15px 6px;
        margin: 2.4rem auto 3.5rem;
    }
    .verify-code-title {
        font-size: 1.01rem;
        margin-bottom: 16px;
    }
    .verify-btn {
        font-size: 1rem;
        padding: 11px 0;
    }
}
</style>

<div class="verify-code-box">
    <h2 class="verify-code-title">أدخل كود التحقق الذي وصلك على بريدك</h2>

    @if ($errors->any())
        <div class="verify-error">
            <ul style="margin-bottom:0; padding-right:17px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mediator.verifyCode') }}">
        @csrf
        <input type="text" name="verification_code" placeholder="أدخل كود التحقق" class="verify-input" required>
        <button type="submit" class="verify-btn">تحقق</button>
    </form>
</div>
@endsection
