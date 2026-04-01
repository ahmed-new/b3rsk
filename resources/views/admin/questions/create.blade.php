@extends('layouts.admin')
@section('title', isset($question) ? 'تعديل سؤال' : 'إضافة سؤال جديد')

@section('content')
<div class="container py-4" dir="rtl" style="max-width: 900px;">
    
    <div class="row mb-4">
        <div class="col">
            <h2>{{ isset($question) ? '✏️ تعديل سؤال' : '➕ إضافة سؤال جديد' }}</h2>
            <p class="text-muted">قم بتعبئة البيانات التالية لإضافة سؤال ضمن الاستبيان.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>حدثت أخطاء أثناء الحفظ:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ isset($question) ? route('admin.questions.update', $question->id) : route('admin.questions.store') }}">
                @csrf
                @if(isset($question))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold">نوع الاستبيان</label>
                    <select name="type" class="form-select" required>
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" {{ old('type', $question->type ?? request('type')) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">عنوان السؤال</label>
                    <input type="text" name="text" class="form-control" value="{{ old('text', $question->text ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">المفتاح (question_key)</label>
                    <input type="text" name="question_key" class="form-control" value="{{ old('question_key', $question->question_key ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">نوع الإدخال</label>
                    <select name="input_type" class="form-select" id="inputType" required>
                        @foreach($inputTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('input_type', $question->input_type ?? '') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3" id="optionsBox" style="display:none;">
                    <label class="form-label fw-bold">الخيارات (كل خيار في سطر)</label>
                    <textarea name="options_text" class="form-control" rows="5">{{ old('options_text', $optionsText ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">ترتيب السؤال (Order Index)</label>
                    <input type="number" name="order_index" class="form-control"
                           value="{{ old('order_index', $question->order_index ?? ($maxOrders[old('type', request('type','male'))] ?? 0) + 1) }}"
                           required>
                </div>

                {{-- ✅ Is Required --}}
                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input"
                               type="checkbox"
                               name="is_required"
                               id="isRequired"
                               value="1"
                               {{ old('is_required', $question->is_required ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="isRequired">
                            إلزامي (Required)
                        </label>
                    </div>
                    <small class="text-muted d-block mt-1">
                        لو اتقفلت، السؤال هيبقى اختياري ومش هيوقف المستخدم لو سابه فاضي.
                    </small>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="is_active" 
                               id="isActive"
                               {{ old('is_active', $question->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="isActive">
                            نشط (سيظهر في الاستبيان)
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        {{ isset($question) ? '💾 حفظ التعديلات' : '✅ إضافة السؤال' }}
                    </button>
                    <a href="{{ route('admin.questions.index', ['type' => old('type', $question->type ?? request('type','male'))]) }}" class="btn btn-secondary">
                        رجوع
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleOptionsBox() {
        const inputType = document.getElementById('inputType').value;
        const optionsBox = document.getElementById('optionsBox');
        if (['select','radio','checkbox'].includes(inputType)) {
            optionsBox.style.display = 'block';
        } else {
            optionsBox.style.display = 'none';
        }
    }
    document.getElementById('inputType').addEventListener('change', toggleOptionsBox);
    window.addEventListener('load', toggleOptionsBox);
</script>
@endsection