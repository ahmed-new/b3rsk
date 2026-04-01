@extends('layouts.admin')
@section('title', 'إدارة الأسئلة')

@section('content')
<div class="container-fluid py-4" dir="rtl">
    
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="mb-0">📋 إدارة الأسئلة</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.questionnaire_user_questions.create') }}" class="btn btn-primary">
                ➕ إضافة سؤال جديد
            </a>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ❌ {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Type Filter & Reorder Button --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('admin.questionnaire_user_questions.index') }}" class="d-flex gap-2">
                        <label class="form-label mb-0 align-self-center ms-2">اختر النوع:</label>
                        <select name="type" class="form-select w-auto" onchange="this.form.submit()">
                            @foreach($types as $t)
                                <option value="{{ $t }}" {{ $type == $t ? 'selected' : '' }}>
                                    {{ $t == 'male' ? 'ذكر' : ($t == 'female' ? 'أنثى' : 'وسيط') }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <form method="POST" action="{{ route('admin.questionnaire_user_questions.reorder') }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="type" value="{{ $type }}">
                        <button type="submit" class="btn btn-warning" onclick="return confirm('هل تريد إعادة ترتيب جميع الأسئلة؟')">
                            🔄 إعادة ترتيب تلقائي
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions Table --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">الترتيب</th>
                            <th style="width: 80px;">الحالة</th>
                            <th>المفتاح</th>
                            <th>نص السؤال</th>
                            <th>النوع</th>
                            <th>الخيارات</th>
                            <th style="width: 250px;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questions as $question)
                            <tr class="{{ !$question->is_active ? 'table-secondary' : '' }}">
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $question->order_index }}</span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.questionnaire_user_questions.toggleActive', $question->id) }}" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $question->is_active ? 'btn-success' : 'btn-secondary' }}">
                                            {{ $question->is_active ? '✓ نشط' : '✗ معطل' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <code class="text-primary">{{ $question->question_key }}</code>
                                </td>
                                <td>
                                    <strong>{{ Str::limit($question->text, 50) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $question->input_type }}</span>
                                </td>
                                <td>
                                    @if($question->options)
                                        @php
                                            $opts = is_string($question->options) ? json_decode($question->options, true) : $question->options;
                                            $optCount = is_array($opts) ? count($opts) : 0;
                                        @endphp
                                        <small class="text-muted">{{ $optCount }} خيار</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        {{-- Move Up --}}
                                        <form method="POST" action="{{ route('admin.questionnaire_user_questions.moveUp', $question->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary" title="نقل لأعلى">
                                                ⬆️
                                            </button>
                                        </form>

                                        {{-- Move Down --}}
                                        <form method="POST" action="{{ route('admin.questionnaire_user_questions.moveDown', $question->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary" title="نقل لأسفل">
                                                ⬇️
                                            </button>
                                        </form>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.questionnaire_user_questions.edit', $question->id) }}" class="btn btn-outline-primary" title="تعديل">
                                            ✏️
                                        </a>

                                        {{-- Delete --}}
                                        <form method="POST" action="{{ route('admin.questionnaire_user_questions.destroy', $question->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السؤال؟')" title="حذف">
                                                🗑️
                                            </button>
                                        </form>

                                        {{-- Duplicate --}}
                                        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#duplicateModal{{ $question->id }}" title="نسخ">
                                            📋
                                        </button>
                                    </div>

                                    {{-- Duplicate Modal --}}
                                    <div class="modal fade" id="duplicateModal{{ $question->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">نسخ السؤال</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="{{ route('admin.questionnaire_user_questions.duplicate', $question->id) }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <label class="form-label">نسخ إلى:</label>
                                                        <select name="target_type" class="form-select" required>
                                                            @foreach($types as $t)
                                                                @if($t != $question->type)
                                                                    <option value="{{ $t }}">
                                                                        {{ $t == 'male' ? 'ذكر' : ($t == 'female' ? 'أنثى' : 'وسيط') }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                        <button type="submit" class="btn btn-primary">نسخ</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <h4>لا توجد أسئلة حالياً</h4>
                                    <a href="{{ route('admin.questionnaire_user_questions.create') }}" class="btn btn-primary mt-3">
                                        إضافة أول سؤال
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $questions->appends(['type' => $type])->links() }}
            </div>
        </div>
    </div>

</div>

<style>
body { font-family: 'Cairo', sans-serif !important; }
.btn-group-sm .btn { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
</style>
@endsection