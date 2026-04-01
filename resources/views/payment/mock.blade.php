<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>صفحة الدفع الوهمية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded shadow max-w-md w-full">
        <h1 class="text-2xl font-bold mb-4 text-center">صفحة الدفع الوهمية</h1>
        <p class="mb-4 text-center">يمكن للمستخدم الضغط على زر إكمال الدفع لتحديث الحالة.</p>
        
        <form method="POST" action="{{ route('payment.complete') }}">
            @csrf
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">إكمال الدفع</button>
        </form>
    </div>
</body>
</html>
