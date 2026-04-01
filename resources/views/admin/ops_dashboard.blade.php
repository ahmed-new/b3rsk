@extends('layouts.admin')

@section('title', 'لوحة تحكم العمليات')

@section('content')
<div style="padding:10px 2vw;">
    <h1 style="margin:0 0 10px;font-weight:900;">لوحة تحكم العمليات</h1>
    <div style="opacity:.8;">Ops Dashboard</div>

    <div style="margin-top:16px;">
        <a class="btn" href="{{ route('admin.notifications.index') }}">
            <i class="fas fa-bell"></i> الإشعارات
        </a>
    </div>
</div>
@endsection