@extends('layouts.user')

@section('title', 'تم إرسال طلب الدفع')

@section('content')
<style>
.pay-success-box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 3px 25px rgba(90,147,107,0.09);
    max-width: 430px;
    width: 100%;
    padding: 38px 22px 29px 22px;
    margin: 6rem auto 8rem auto;
    text-align: center;
}
.pay-success-title {
    font-size: 1.33rem;
    font-weight: 800;
    color: #245339;
    margin-bottom: 16px;
    text-align: center;
    padding-right: 8px;
}
.pay-success-desc {
    font-size: 1.04rem;
    color: #62796a;
    margin-bottom: 20px;
    text-align: center;
    padding-right: 5px;
}
.pay-link-btn {
    display: inline-block;
    background-color: #5A936B;
    color: #fff;
    border: none;
    border-radius: 15px;
    font-size: 1.05rem;
    padding: 10px 28px;
    font-weight: 700;
    transition: background 0.14s, box-shadow 0.14s;
    box-shadow: 0 1px 8px rgba(90,147,107,0.07);
    cursor: pointer;
    text-decoration: none;
}
.pay-link-btn:hover,
.pay-link-btn:focus {
    background-color: #47884b;
    color: #fff;
    text-decoration: none;
}
@media (max-width: 700px) {
    .pay-success-box {
        padding: 15px 5px 15px 5px;
        margin: 2.4rem auto 3.5rem;
    }
    .pay-success-title {
        font-size: 1.03rem;
        margin-bottom: 11px;
    }
    .pay-success-desc {
        font-size: 0.97rem;
        margin-bottom: 14px;
    }
}
</style>

<div class="pay-success-box">
    <h1 class="pay-success-title">تم إرسال طلب الدفع بنجاح!</h1>
    <p class="pay-success-desc">شكرًا لك، سيتم التواصل معك لاحقًا لاتمام عملية الدفع.</p>
    <a href="{{ route('home') }}" class="pay-link-btn">العودة للصفحة الرئيسية</a>
</div>
@endsection
