@extends('layouts.admin')

@section('title', 'الإشعارات')

@section('content')

<div class="admin-page">
    <div class="admin-page-header">
        <h1 class="admin-page-title">
            <i class="fas fa-bell"></i>
            الإشعارات
        </h1>

        <button id="markAllBtn" type="button" class="admin-btn-primary">
            <i class="fas fa-check-double"></i>
            تحديد الكل كمقروء
        </button>
    </div>

    @if(session('success'))
        <div class="admin-alert success">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-notifications-list">
        @forelse($notifications as $notification)
            <div class="admin-notification-card {{ $notification->read_at ? 'is-read' : 'is-unread' }}">
                <div class="admin-notification-top">
                    <div class="admin-notification-main">
                        <div class="admin-notification-title">
                            {{ $notification->data['title'] ?? 'إشعار' }}
                        </div>

                        @if(isset($notification->data['body']))
                            <div class="admin-notification-body">
                                {{ $notification->data['body'] }}
                            </div>
                        @endif
                    </div>

                    <div class="admin-notification-side">
                        <div class="admin-notification-time">
                            {{ $notification->created_at->format('Y-m-d H:i') }}
                        </div>

                        @if(!$notification->read_at)
                            <span class="admin-badge">غير مقروء</span>
                        @else
                            <span class="admin-badge">مقروء</span>
                        @endif
                    </div>
                </div>

                @if(isset($notification->data['user_email']) || isset($notification->data['user_phone']))
                    <div class="admin-notification-meta">
                        @if(isset($notification->data['user_email']))
                            <div><strong>البريد:</strong> {{ $notification->data['user_email'] }}</div>
                        @endif

                        @if(isset($notification->data['user_phone']))
                            <div><strong>الهاتف:</strong> {{ $notification->data['user_phone'] }}</div>
                        @endif
                    </div>
                @endif

                @if(isset($notification->data['answers']) && is_array($notification->data['answers']))
                    <details class="admin-notification-details">
                        <summary>إجابات الاستبيان</summary>
                        <ul class="admin-notification-answers">
                            @foreach($notification->data['answers'] as $ans)
                                <li>
                                    <strong>{{ $ans['question'] ?? '-' }}</strong>:
                                    {{ $ans['answer'] ?? '-' }}
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif

                <div class="admin-actions admin-notification-actions">
                    @if(isset($notification->data['link']))
                        <a href="{{ $notification->data['link'] }}" class="admin-btn-secondary">
                            <i class="fas fa-arrow-up-right-from-square"></i>
                            فتح التفاصيل
                        </a>
                    @endif

                    @if(!$notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}" class="mark-read-form">
                            @csrf
                            <input type="hidden" name="manual_read" value="1">
                            <button class="admin-btn-primary" type="submit">
                                <i class="fas fa-check"></i>
                                تعيين كمقروء
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="admin-card">
                <div class="admin-card-body">
                    لا توجد إشعارات.
                </div>
            </div>
        @endforelse
    </div>

    <div class="admin-pagination-wrap">
        {{ $notifications->links() }}
    </div>
</div>

<style>
.admin-notifications-list{
    display:grid;
    gap:16px;
}

.admin-notification-card{
    background: rgba(255,255,255,.84);
    border:1px solid rgba(15,23,42,.08);
    border-radius:18px;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
    padding:18px;
    transition:transform .12s ease, box-shadow .12s ease, border-color .12s ease;
}

.admin-notification-card:hover{
    transform:translateY(-1px);
    box-shadow:0 18px 40px rgba(15,23,42,.10);
}

.admin-notification-card.is-unread{
    border-right:5px solid var(--brand-green);
    background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(240,248,244,.92));
}

.admin-notification-card.is-read{
    opacity:.96;
}

.admin-notification-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
}

.admin-notification-main{
    flex:1;
    min-width:260px;
}

.admin-notification-title{
    font-size:1.08rem;
    font-weight:900;
    color:var(--admin-ink);
    margin-bottom:8px;
}

.admin-notification-body{
    color:var(--admin-text);
    line-height:1.8;
}

.admin-notification-side{
    min-width:150px;
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    gap:10px;
}

.admin-notification-time{
    color:var(--admin-muted);
    font-size:.92rem;
    font-weight:700;
    white-space:nowrap;
}

.admin-notification-meta{
    margin-top:14px;
    padding-top:14px;
    border-top:1px solid rgba(15,23,42,.08);
    color:var(--admin-text);
    line-height:1.9;
}

.admin-notification-details{
    margin-top:14px;
    padding:12px 14px;
    border:1px solid rgba(15,23,42,.08);
    border-radius:14px;
    background:rgba(255,255,255,.55);
}

.admin-notification-details summary{
    cursor:pointer;
    font-weight:900;
    color:var(--brand-green-dark);
    list-style:none;
}

.admin-notification-details summary::-webkit-details-marker{
    display:none;
}

.admin-notification-details summary::before{
    content:"\f078";
    font-family:"Font Awesome 6 Free";
    font-weight:900;
    margin-left:8px;
    font-size:.8rem;
}

.admin-notification-details[open] summary::before{
    content:"\f077";
}

.admin-notification-answers{
    margin:12px 0 0 0;
    padding-right:18px;
    color:var(--admin-text);
    line-height:1.9;
}

.admin-notification-answers li{
    margin-bottom:6px;
}

.admin-notification-actions{
    margin-top:16px;
}

.mark-read-form{
    margin:0;
}

.admin-pagination-wrap{
    margin-top:18px;
}

@media (max-width: 768px){
    .admin-notification-side{
        min-width:100%;
        align-items:flex-start;
    }

    .admin-notification-card{
        padding:14px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('markAllBtn');
    if (!btn) return;

    btn.addEventListener('click', async function () {
        btn.disabled = true;

        try {
            const res = await fetch("{{ route('admin.notifications.markAllRead') }}", {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            });

            const data = await res.json();

            if (data && data.success) {
                document.querySelectorAll('.admin-notification-card.is-unread').forEach(card => {
                    card.classList.remove('is-unread');
                    card.classList.add('is-read');
                });

                document.querySelectorAll('.mark-read-form').forEach(form => form.remove());

                document.querySelectorAll('.admin-notification-card .admin-badge').forEach(badge => {
                    badge.textContent = 'مقروء';
                });
            } else {
                alert('حصلت مشكلة أثناء التحديث.');
            }
        } catch (e) {
            alert('تعذر الاتصال بالسيرفر.');
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
@endsection