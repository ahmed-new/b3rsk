@extends('layouts.user')

@section('title', 'تسجيل الدخول')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

<style>
body {
    background: #fcf9f2 !important;
    font-family: 'Cairo', sans-serif;
}

.container-form {
    max-width: min(96vw, 520px);
    margin: clamp(2rem, 8vw, 5rem) auto clamp(2.5rem, 10vw, 6rem);
    background-color: white;
    padding: clamp(1.3rem, 3vw, 2.5rem) clamp(1rem, 2vw, 2.5rem);
    border-radius: 18px;
    box-shadow: 0 7px 22px rgba(0,123,54,0.08);
    direction: rtl;
    font-family: 'Cairo', sans-serif;
}

.page-title {
    color: #245339;
    font-weight: 700;
    font-size: clamp(1.55rem, 2.5vw, 2.1rem);
    text-align: center;
    margin-bottom: 2rem;
    margin-top: 1rem;
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.45rem;
    color: #246b39;
    display: block;
    text-align: right;
    font-size: 1.05rem;
}

.btn-primary {
    background-color: #246b39;
    border-color: #00754f;
    color: #fff;
    font-weight: 700;
    font-size: clamp(1.03rem, 1.1vw, 1.15rem);
    padding: 0.63rem 0;
    border-radius: 10px;
    width: 100%;
    margin-top: 0.8rem;
    margin-bottom: 0.1rem;
    transition: background-color 0.33s;
    text-align: center;
    font-family: 'Cairo', sans-serif;
}

.btn-primary:hover {
    background-color: #005e3e;
    border-color: #005e3e;
}

input.form-control {
    width: 100%;
    box-sizing: border-box;
    height: 48px;
    border-radius: 8px;
    font-size: 1.07rem;
    color: #212529;
    text-align: right;
    font-family: 'Cairo', sans-serif;
}

.form-group {
    margin-bottom: 1.18rem;
}

.error-messages {
    max-width: 420px;
    margin: 1rem auto 0;
    padding: 0.8rem 1rem;
    color: #d1270b;
    background: #ffe3df;
    border: 1px solid #ffb2a2;
    border-radius: 10px;
    font-size: 1.07rem;
    box-shadow: 0 1px 7px #d1270b11;
    direction: rtl;
    text-align: right;
    font-family: 'Cairo', sans-serif;
}

@media (max-width: 480px) {
    .container-form { padding: 0.7rem 0.5rem; }
    .error-messages { font-size: 0.9rem; }
}
</style>

<div class="container-form">
    <h1 class="page-title">تسجيل الدخول</h1>

    <form method="POST" action="{{ route('custom.login.submit') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">دخول</button>
    </form>
</div>

@if($errors->any())
<div class="error-messages">
    <ul class="mb-0 ps-4">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@endsection
