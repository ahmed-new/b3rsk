<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عضو جديد</title>
    <style>
        * { direction: rtl; text-align: right; }
        body { font-family: "Cairo", Tahoma, Arial, sans-serif; background:#f3f4f6; margin:0; padding:18px; }
        .card { background: #ffffff; padding: 18px 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .title { color: #245339; font-size: 18px; font-weight: 800; margin-bottom: 12px; }
        .item { margin: 6px 0; font-size: 15px; color:#1f2937; }
        strong { color:#0f172a; }
        ul { padding-right: 20px; margin: 6px 0; list-style-position: inside; }
        li { margin: 4px 0; color:#1f2937; }
    </style>
</head>
<body>
    <div class="card">
        <div class="title">تم تسجيل عضو جديد من خلال الاستبيان</div>
        <div class="item"><strong>الاسم:</strong> {{ $user->name ?? '-' }}</div>
        <div class="item"><strong>البريد:</strong> {{ $user->email }}</div>
        <div class="item"><strong>الهاتف:</strong> {{ $user->phone ?? '-' }}</div>
        <div class="item"><strong>الدور:</strong> {{ $user->role ?? '-' }}</div>

        @if(!empty($answers))
            <div class="item"><strong>إجابات الاستبيان:</strong></div>
            <ul>
                @foreach($answers as $answer)
                    <li>{{ $answer['question'] ?? '-' }}: {{ $answer['answer'] ?? '-' }}</li>
                @endforeach
            </ul>
        @endif

        <div class="item">يمكنك عرض التفاصيل من لوحة الأدمن.</div>
    </div>
</body>
</html>
