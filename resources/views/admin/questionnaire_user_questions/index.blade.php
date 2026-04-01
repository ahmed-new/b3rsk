@extends('layouts.admin')
@section('title', 'أسئلة استبيان المستخدمين')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<link href="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.css" rel="stylesheet">

<style>
*{
    direction: rtl;
    text-align: right;
}

.questions-container{
    max-width: 1460px;
    margin: 24px auto;
    padding: 0 20px;
}

.page-header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 24px;
    padding: 26px 28px;
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.72));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.52);
    border-radius: 24px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.10);
}

.page-header h1{
    margin: 0;
    font-size: 2rem;
    font-weight: 900;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 12px;
    letter-spacing: -.02em;
}

.page-header h1 i{
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.95), rgba(240,253,244,.95));
    border: 1px solid rgba(34,197,94,.14);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}

.btn-primary{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    padding: 14px 24px;
    border-radius: 16px;
    font-weight: 900;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    border: none;
    transition: all .22s ease;
    box-shadow: 0 14px 28px rgba(34,197,94,.22);
}

.btn-primary:hover{
    transform: translateY(-2px);
    box-shadow: 0 18px 36px rgba(34,197,94,.28);
}

.alert{
    padding: 16px 18px;
    border-radius: 16px;
    margin-bottom: 20px;
    font-weight: 700;
    border: 1px solid transparent;
}

.alert i{
    margin-left: 8px;
}

.alert-success{
    background: rgba(220,252,231,.96);
    color: #166534;
    border-color: rgba(34,197,94,.15);
}

.alert-error{
    background: rgba(254,226,226,.96);
    color: #7f1d1d;
    border-color: rgba(239,68,68,.15);
}

.type-tabs{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 22px;
    background: linear-gradient(180deg, rgba(255,255,255,.78), rgba(255,255,255,.70));
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 12px;
    border-radius: 22px;
    border: 1px solid rgba(255,255,255,.48);
    box-shadow: 0 16px 36px rgba(15,23,42,.08);
}

.type-tab{
    padding: 16px 18px;
    border-radius: 16px;
    cursor: pointer;
    font-weight: 900;
    transition: all .22s ease;
    background: rgba(248,250,252,.95);
    color: #475569;
    border: 1px solid rgba(226,232,240,.95);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 58px;
}

.type-tab i{
    font-size: .95rem;
}

.type-tab:hover{
    background: rgba(240,253,244,.96);
    border-color: rgba(34,197,94,.18);
    color: #166534;
    transform: translateY(-1px);
}

.type-tab.active{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 14px 30px rgba(34,197,94,.24);
}

.type-section{
    display: none;
    background: linear-gradient(180deg, rgba(255,255,255,.82), rgba(255,255,255,.74));
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.50);
    border-radius: 24px;
    padding: 20px;
    box-shadow: 0 20px 48px rgba(15,23,42,.10);
}

.type-section.active{
    display: block;
}

.questions-list{
    list-style: none;
    padding: 0;
    margin: 0;
}

.question-item{
    position: relative;
    background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.95));
    border: 1px solid rgba(226,232,240,.92);
    border-radius: 20px;
    padding: 18px;
    margin-bottom: 14px;
    cursor: move;
    transition: all .22s ease;
    box-shadow: 0 10px 24px rgba(15,23,42,.05);
    overflow: hidden;
}

.question-item::before{
    content: "";
    position: absolute;
    inset: 0 0 0 auto;
    width: 4px;
    background: linear-gradient(180deg, rgba(34,197,94,.95), rgba(74,222,128,.65));
    opacity: 0;
    transition: opacity .22s ease;
}

.question-item:hover{
    transform: translateY(-2px);
    border-color: rgba(34,197,94,.16);
    box-shadow: 0 18px 38px rgba(15,23,42,.08);
}

.question-item:hover::before{
    opacity: 1;
}

.question-item.sortable-ghost{
    opacity: .48;
    background: rgba(240,253,244,.80);
    border-color: rgba(34,197,94,.24);
}

.question-item.sortable-drag{
    box-shadow: 0 22px 42px rgba(15,23,42,.16);
}

.drag-handle{
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1.05rem;
    cursor: grab;
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .18s ease;
}

.drag-handle:hover{
    color: #16a34a;
    background: rgba(240,253,244,.95);
}

.drag-handle:active{
    cursor: grabbing;
}

.question-content{
    display: grid;
    grid-template-columns: 86px minmax(0,1.7fr) 120px 170px 170px;
    gap: 18px;
    align-items: center;
    padding-right: 34px;
}

.question-order{
    width: 62px;
    min-width: 62px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: auto;
    font-size: 1.22rem;
    font-weight: 900;
    color: #15803d;
    background: linear-gradient(135deg, rgba(220,252,231,.98), rgba(240,253,244,.94));
    border: 1px solid rgba(34,197,94,.16);
    border-radius: 18px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
}

.question-info{
    min-width: 0;
}

.question-info h3{
    font-size: 1.05rem;
    margin: 0 0 8px 0;
    color: #111827;
    font-weight: 900;
    line-height: 1.7;
    word-break: break-word;
}

.question-key{
    font-family: 'Courier New', monospace;
    font-size: .79rem;
    color: #64748b;
    background: rgba(248,250,252,.98);
    border: 1px solid #e2e8f0;
    padding: 6px 10px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    max-width: 100%;
}

.question-meta{
    display: flex;
    justify-content: center;
}

.input-type-badge{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 88px;
    padding: 9px 14px;
    background: linear-gradient(135deg, rgba(240,253,244,.98), rgba(220,252,231,.98));
    color: #166534;
    border: 1px solid rgba(34,197,94,.18);
    border-radius: 14px;
    font-size: .79rem;
    font-weight: 900;
    letter-spacing: .2px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.85);
}

.status-badges{
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
}

.badge{
    padding: 8px 12px;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 900;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.65);
}

.badge-required{
    background: rgba(254,226,226,.96);
    color: #991b1b;
    border: 1px solid rgba(239,68,68,.10);
}

.badge-optional{
    background: rgba(219,234,254,.96);
    color: #1d4ed8;
    border: 1px solid rgba(59,130,246,.10);
}

.badge-active{
    background: rgba(220,252,231,.96);
    color: #166534;
    border: 1px solid rgba(34,197,94,.10);
}

.badge-inactive{
    background: rgba(226,232,240,.96);
    color: #475569;
    border: 1px solid rgba(148,163,184,.12);
}

.question-actions{
    display: flex;
    flex-direction: row;
    gap: 8px;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: wrap;
}

.question-actions form{
    display: inline-flex;
}

.btn{
    padding: 10px 14px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    font-weight: 900;
    transition: all .22s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: .86rem;
    line-height: 1;
    min-height: 40px;
    white-space: nowrap;
}

.btn-edit{
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    box-shadow: 0 10px 22px rgba(34,197,94,.16);
}

.btn-edit:hover{
    transform: translateY(-1px);
    box-shadow: 0 14px 28px rgba(34,197,94,.22);
}

.btn-delete{
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    box-shadow: 0 10px 22px rgba(239,68,68,.14);
}

.btn-delete:hover{
    transform: translateY(-1px);
    box-shadow: 0 14px 28px rgba(239,68,68,.20);
}

.empty-state{
    text-align: center;
    padding: 70px 20px;
    color: #64748b;
}

.empty-state i{
    width: 88px;
    height: 88px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #16a34a;
    background: linear-gradient(135deg, rgba(220,252,231,.98), rgba(240,253,244,.96));
    border: 1px solid rgba(34,197,94,.16);
    border-radius: 22px;
    margin-bottom: 18px;
    box-shadow: 0 12px 28px rgba(34,197,94,.10);
}

.empty-state p{
    font-size: 1rem;
    font-weight: 800;
    margin-bottom: 16px;
}

.save-order-btn{
    position: fixed;
    bottom: 28px;
    left: 28px;
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    padding: 15px 26px;
    border-radius: 18px;
    border: none;
    cursor: pointer;
    font-weight: 900;
    font-size: 1rem;
    box-shadow: 0 20px 38px rgba(34,197,94,.28);
    display: none;
    z-index: 1000;
    transition: all .22s ease;
}

.save-order-btn.show{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    animation: slideUp .28s ease-out;
}

.save-order-btn:hover{
    transform: translateY(-2px);
    box-shadow: 0 24px 44px rgba(34,197,94,.34);
}

@keyframes slideUp{
    from{
        opacity: 0;
        transform: translateY(16px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn{
    from{
        transform: translate(-50%, -100px);
        opacity: 0;
    }
    to{
        transform: translate(-50%, 0);
        opacity: 1;
    }
}

@keyframes slideOut{
    from{
        transform: translate(-50%, 0);
        opacity: 1;
    }
    to{
        transform: translate(-50%, -100px);
        opacity: 0;
    }
}

@media (max-width: 1220px){
    .question-content{
        grid-template-columns: 86px minmax(0,1fr) 120px 1fr;
    }

    .question-actions{
        grid-column: 2 / -1;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .status-badges{
        justify-content: flex-start;
    }
}

@media (max-width: 980px){
    .question-content{
        grid-template-columns: 78px 1fr;
        gap: 14px;
        padding-right: 30px;
    }

    .question-meta,
    .status-badges,
    .question-actions{
        grid-column: 2;
        justify-content: flex-start;
    }

    .question-actions{
        flex-direction: row;
        flex-wrap: wrap;
    }
}

@media (max-width: 768px){
    .questions-container{
        padding: 0 14px;
        margin: 18px auto;
    }

    .page-header{
        flex-direction: column;
        align-items: stretch;
        padding: 20px 18px;
    }

    .page-header h1{
        font-size: 1.5rem;
        justify-content: center;
    }

    .btn-primary{
        width: 100%;
    }

    .type-tabs{
        grid-template-columns: 1fr;
    }

    .type-section{
        padding: 16px;
        border-radius: 20px;
    }

    .question-item{
        padding: 16px;
        border-radius: 18px;
    }

    .question-content{
        grid-template-columns: 1fr;
        padding-right: 22px;
    }

    .question-order,
    .question-meta,
    .status-badges,
    .question-actions{
        justify-content: flex-start;
        margin-right: 0;
    }

    .question-order{
        margin-right: 0;
    }

    .drag-handle{
        right: 10px;
        top: 12px;
        transform: none;
    }

    .save-order-btn{
        left: 14px;
        right: 14px;
        bottom: 14px;
        width: auto;
        justify-content: center;
    }
}
</style>

<div class="questions-container">
    <div class="page-header">
        <h1>
            <i class="fas fa-clipboard-list"></i>
            أسئلة استبيان المستخدمين
        </h1>

        <a href="{{ route('admin.questionnaire_user_questions.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i>
            إضافة سؤال جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="type-tabs">
        <div class="type-tab active" data-type="male" onclick="switchType('male')">
            <i class="fas fa-mars"></i>
            أسئلة الرجال
        </div>

        <div class="type-tab" data-type="female" onclick="switchType('female')">
            <i class="fas fa-venus"></i>
            أسئلة النساء
        </div>

        <div class="type-tab" data-type="mediator" onclick="switchType('mediator')">
            <i class="fas fa-user-tie"></i>
            أسئلة الوسطاء
        </div>
    </div>

    @foreach(['male' => 'الرجال', 'female' => 'النساء', 'mediator' => 'الوسطاء'] as $type => $label)
        <div class="type-section {{ $loop->first ? 'active' : '' }}" id="section-{{ $type }}">
            @if(isset($questions[$type]) && $questions[$type]->count() > 0)
                <ul class="questions-list" id="sortable-{{ $type }}" data-type="{{ $type }}">
                    @foreach($questions[$type] as $q)
                        <li class="question-item" data-id="{{ $q->id }}">
                            <div class="drag-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>

                            <div class="question-content">
                                <div class="question-order">{{ $q->order_index }}</div>

                                <div class="question-info">
                                    <h3>{{ $q->text }}</h3>
                                    <span class="question-key">{{ $q->question_key }}</span>
                                </div>

                                <div class="question-meta">
                                    <span class="input-type-badge">{{ $q->input_type }}</span>
                                </div>

                                <div class="status-badges">
                                    <span class="badge {{ $q->is_required ? 'badge-required' : 'badge-optional' }}">
                                        {{ $q->is_required ? 'مطلوب' : 'اختياري' }}
                                    </span>

                                    <span class="badge {{ $q->is_active ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $q->is_active ? 'نشط' : 'غير نشط' }}
                                    </span>
                                </div>

                                <div class="question-actions">
                                    <a href="{{ route('admin.questionnaire_user_questions.edit', $q->id) }}" class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                        تعديل
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.questionnaire_user_questions.destroy', $q->id) }}"
                                          style="display:inline;"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا السؤال؟')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            <i class="fas fa-trash"></i>
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button class="save-order-btn" id="save-order-{{ $type }}" onclick="saveOrder('{{ $type }}')">
                    <i class="fas fa-save"></i>
                    حفظ الترتيب الجديد
                </button>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>لا توجد أسئلة لـ {{ $label }} حتى الآن</p>

                    <a href="{{ route('admin.questionnaire_user_questions.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i>
                        إضافة أول سؤال
                    </a>
                </div>
            @endif
        </div>
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let hasUnsavedChanges = {};

function switchType(type) {
    document.querySelectorAll('.type-tab').forEach(tab => {
        tab.classList.remove('active');
    });

    document.querySelector(`.type-tab[data-type="${type}"]`).classList.add('active');

    document.querySelectorAll('.type-section').forEach(section => {
        section.classList.remove('active');
    });

    document.getElementById(`section-${type}`).classList.add('active');
}

['male', 'female', 'mediator'].forEach(type => {
    const listEl = document.getElementById(`sortable-${type}`);

    if (listEl) {
        new Sortable(listEl, {
            animation: 180,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            onEnd: function() {
                hasUnsavedChanges[type] = true;
                document.getElementById(`save-order-${type}`).classList.add('show');
                updateOrderNumbers(type);
            }
        });
    }
});

function updateOrderNumbers(type) {
    const items = document.querySelectorAll(`#sortable-${type} .question-item`);

    items.forEach((item, index) => {
        item.querySelector('.question-order').textContent = index + 1;
    });
}

async function saveOrder(type) {
    const items = document.querySelectorAll(`#sortable-${type} .question-item`);
    const order = Array.from(items).map(item => parseInt(item.dataset.id));

    const btn = document.getElementById(`save-order-${type}`);
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    btn.disabled = true;

    try {
        const response = await fetch('{{ route("admin.questionnaire_user_questions.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ type, order })
        });

        const data = await response.json();

        if (data.success) {
            hasUnsavedChanges[type] = false;
            btn.classList.remove('show');
            btn.innerHTML = '<i class="fas fa-save"></i> حفظ الترتيب الجديد';
            showNotification('تم حفظ الترتيب الجديد بنجاح', 'success');
        } else {
            throw new Error(data.message || 'حدث خطأ');
        }
    } catch (error) {
        showNotification('حدث خطأ أثناء حفظ الترتيب: ' + error.message, 'error');
        console.error('Error:', error);
    } finally {
        btn.disabled = false;
    }
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.style.cssText = 'position:fixed; top:20px; left:50%; transform:translateX(-50%); z-index:9999; animation:slideIn .3s ease-out; min-width:300px; max-width:90vw; box-shadow:0 18px 38px rgba(15,23,42,.12);';

    notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> ${message}`;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut .3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

window.addEventListener('beforeunload', (e) => {
    if (Object.values(hasUnsavedChanges).some(v => v)) {
        e.preventDefault();
        e.returnValue = 'لديك تغييرات غير محفوظة. هل تريد المغادرة؟';
    }
});
</script>
@endsection