@extends('layouts.admin')

@section('content')

<h1>تفاصيل ملف الأنثى: {{ $profile->full_name ?? $user->name ?? '—' }}</h1>

<div>
    <h3>بيانات المستخدم</h3>
    <ul>
        <li><strong>البريد الإلكتروني:</strong> {{ $user->email ?? '-' }}</li>
        <li><strong>رقم الهاتف:</strong> {{ $user->phone ?? '-' }}</li>
        <li><strong>نسبة اكتمال الملف:</strong> {{ $completionPercent ?? 0 }}%</li>
        <li><strong>مصدر التسجيل:</strong> {{ ucfirst($user->source ?? '-') }}</li>
        <li><strong>مقيدة:</strong> {{ $user->restricted ? 'نعم' : 'لا' }}</li>
    </ul>
</div>

<div>
    <h3>بيانات ملف الأنثى الشخصية</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>السؤال</th>
                <th>الإجابة</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                'veil' => 'الحجاب',
                'ready_to_move' => 'الاستعداد للانتقال',
                'residence' => 'الإقامة',
                'notes' => 'ملاحظات',
                'full_name' => 'الاسم الكامل',
                'hair_type' => 'نوع الشعر',
                'hair_color' => 'لون الشعر',
                'eye_color' => 'لون العين',
                'origin' => 'الأصل',
                'education_details' => 'التفاصيل التعليمية',
                'religion_details' => 'تفاصيل الدين',
                'health_details' => 'تفاصيل الصحة',
                'sleep_problems' => 'مشاكل النوم',
                'parents_status' => 'حالة الوالدين',
                'self_description' => 'الوصف الذاتي',
                'non_negotiables' => 'غير قابل للتفاوض',
                'negotiables' => 'قابل للتفاوض',
                'personal_view' => 'الرؤية الشخصية',
                'partner_preferences' => 'تفضيلات الشريك',
                'multiple_marriage_acceptance' => 'قبول الزواج المتعدد',
            ] as $field => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $profile->$field ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div>
<div class="info-list">
    <h4 class="mb-3">بيانات الاستبيان</h4>
    <ul>
        @if($woman->questionnaires && $woman->questionnaires->count())
            @foreach($woman->questionnaires->first()->questionnaireAnswers as $answer)
                <li>
                    <span class="info-label">{{ $answer->question->text ?? $answer->question_key }}:</span>
                    <span>{{ $answer->answer }}</span>
                </li>
            @endforeach
        @else
            <li>لا توجد إجابات استبيان محفوظة</li>
        @endif
    </ul>
</div>

@endsection
