@extends('layouts.user')

@section('title', 'طلب الدفع')

@section('content')
<style>
.pay-box {
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 3px 25px rgba(90,147,107,0.09);
    max-width: 460px;
    width: 100%;
    padding: 38px 22px 30px 22px;
    margin: 5.5rem auto 8rem auto;
}
.pay-title {
    font-size: 1.38rem;
    font-weight: 800;
    color: #245339;
    margin-bottom: 13px;
    text-align: right;
    padding-right: 8px;
}
.pay-desc {
    font-size: 1.03rem;
    color: #62796a;
    margin-bottom: 21px;
    text-align: right;
    padding-right: 6px;
}
.pay-btn {
    width: 100%;
    background-color: #5A936B;
    color: #fff;
    border: none;
    border-radius: 18px;
    font-size: 1.13rem;
    padding: 15px 0;
    font-weight: 700;
    transition: background 0.14s, box-shadow 0.14s;
    box-shadow: 0 1px 8px rgba(90,147,107,0.07);
    cursor: pointer;
    margin-top: 2px;
}
.pay-btn:hover,
.pay-btn:focus {
    background-color: #47884b;
    box-shadow: 0 2px 12px rgba(80,125,87,.07);
}
@media (max-width: 700px) {
    .pay-box {
        padding: 15px 5px 17px 5px;
        margin: 2.4rem auto 3.4rem;
    }
    .pay-title {
        font-size: 1.04rem;
        margin-bottom: 10px;
    }
    .pay-desc {
        font-size: 0.99rem;
        margin-bottom: 15px;
    }
    .pay-btn {
        font-size: 1rem;
        padding: 10px 0;
    }
}
</style>

<div class="pay-box">
    <h1 class="pay-title">طلب دفع</h1>
    <p class="pay-desc">ستتواصل الإدارة معك لاتمام عملية الدفع.</p>
    <form method="POST" action="{{ route('payment.submitRequest') }}">
        @csrf
        <button type="submit" class="pay-btn">
            إرسال طلب الدفع
        </button>
    </form>
</div>
@endsection
