@extends('layouts.user')

@section('content')
<div class="container-fluid">
    <div class="row">
        <nav class="menu flex-grow-1">
            <a href="{{ route('mediator.dashboard') }}" class="nav-link active">لوحة التحكم</a>
            <a href="{{ route('mediator.allWomen') }}" class="nav-link">ملفات النساء</a>
            <a href="{{ route('mediator.createWoman') }}" class="nav-link">إضافة أنثى جديدة</a>
            <a href="{{ route('contact_requests.mediatorRequests') }}" class="nav-link">الطلبات</a>
            <a href="#" class="nav-link">الدعم والتواصل</a>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <h2 class="mb-4">طلبات التواصل المُرسلة للنساء تحت الإشراف</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-hover text-center">
                <thead>
                    <tr>
                        <th>اسم الأنثى</th>
                        <th>العمر</th>
                        <th>المدينة</th>
                        <th>الحالة</th>
                        <th>تاريخ الطلب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>{{ $request->femaleUser->name ?? '---' }}</td>
                            <td>{{ answerFromQuestionnaires($request->femaleUser, 'q_age') }}</td>
                            <td>{{ answerFromQuestionnaires($request->femaleUser, 'q_city') }}</td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                @elseif($request->status == 'approved')
                                    <span class="badge bg-success">تم الموافقة</span>
                                @elseif($request->status == 'rejected')
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                            </td>
                            <td>{{ $request->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach

                    @if($requests->isEmpty())
                        <tr>
                            <td colspan="5">لا توجد طلبات حالياً</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </main>
    </div>
</div>

@php
// نفس التابع المستخدم مسبقاً لجلب معلومات الأنثى حسب الاستبيان
function answerFromQuestionnaires($woman, $question_key) {
    if(!$woman) return '---';
    foreach ($woman->questionnaires as $questionnaire) {
        $answer = $questionnaire->questionnaireAnswers->firstWhere('question_key', $question_key);
        if ($answer) return $answer->answer;
    }
    return '---';
}
@endphp

@endsection
