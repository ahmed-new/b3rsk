@extends('layouts.user') 

@section('title', 'غير مدعوم')

@section('content')

<style>
.content {
    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 24px 15px;
    box-sizing: border-box;
    text-align: center;
}

.message-box {
    background: #f6f9f7;
    padding: 40px 32px;
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(90,147,107,0.1);
    max-width: 500px;
    width: 100%;
}

.message-box h1 {
    color: #245339;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 28px;
    line-height: 1.3;
}

.btn-back {
    display: inline-block;
    background: #5A936B;
    color: #fff;
    padding: 12px 36px;
    font-size: 1.1rem;
    font-weight: 700;
    border-radius: 10px;
    text-decoration: none;
    transition: background-color 0.3s ease;
    cursor: pointer;
}

.btn-back:hover, .btn-back:focus {
    background: #3f704b;
    color: #fff;
    outline: none;
}

@media (max-width: 480px) {
    .message-box h1 {
        font-size: 1.4rem;
    }
}
</style>

<div class="content">
    <div class="message-box">
        <h1>عذرًا، المنصة متاحة فقط للمقيمين في السعودية.</h1>
        <a href="{{ url()->previous() }}" class="btn-back" role="button">رجوع</a>
    </div>
</div>

@endsection
