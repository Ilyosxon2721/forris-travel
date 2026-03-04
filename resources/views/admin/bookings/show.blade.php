@extends('layouts.admin')

@section('title', 'Бронирование ' . $booking->booking_number)
@section('page-title', 'Бронирование ' . $booking->booking_number)

@section('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .detail-grid .full-width { grid-column: 1 / -1; }

    .info-block { margin-bottom: 0; }

    .info-block h3 {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border);
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        font-size: 14px;
    }

    .info-row:not(:last-child) {
        border-bottom: 1px solid var(--bg);
    }

    .info-row .label {
        color: var(--text-muted);
        font-weight: 500;
    }

    .info-row .value {
        font-weight: 600;
        text-align: right;
    }

    .status-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .status-btn {
        padding: 6px 14px;
        border-radius: 6px;
        font-family: 'Barlow', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid var(--border);
        background: #fff;
        transition: all 0.2s;
    }

    .status-btn:hover { background: var(--bg); }

    .status-btn.active {
        background: var(--blue);
        color: #fff;
        border-color: var(--blue);
        pointer-events: none;
    }

    .status-btn[data-status="pending"] { border-color: #94A3B8; }
    .status-btn[data-status="confirmed"] { border-color: #3B82F6; color: #1E40AF; }
    .status-btn[data-status="paid"] { border-color: #10B981; color: #065F46; }
    .status-btn[data-status="cancelled"] { border-color: #EF4444; color: #991B1B; }
    .status-btn[data-status="refunded"] { border-color: #F59E0B; color: #92400E; }
    .status-btn[data-status="completed"] { border-color: #1E293B; color: #1E293B; }

    .history-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        font-size: 13px;
    }

    .history-item:not(:last-child) {
        border-bottom: 1px solid var(--bg);
    }

    .history-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--blue);
        margin-top: 5px;
        flex-shrink: 0;
    }

    .history-text {
        flex: 1;
    }

    .history-text .time {
        color: var(--text-muted);
        font-size: 12px;
    }

    .notes-textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: 'Barlow', sans-serif;
        font-size: 14px;
        resize: vertical;
        min-height: 100px;
        transition: border-color 0.2s;
    }

    .notes-textarea:focus {
        outline: none;
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(29,86,206,0.1);
    }

    .pax-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pax-table th {
        text-align: left;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        background: var(--bg);
        border-bottom: 1px solid var(--border);
    }

    .pax-table td {
        padding: 10px 12px;
        font-size: 14px;
        border-bottom: 1px solid var(--border);
    }

    .payment-status {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('admin.bookings.index') }}" style="font-size:14px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px;">
            &larr; Назад к списку бронирований
        </a>
        <div style="display:flex;align-items:center;gap:12px;">
            <span style="font-family:monospace;font-size:18px;font-weight:700;color:var(--navy);">{{ $booking->booking_number }}</span>
            <span id="currentBadge">
                @switch($booking->status)
                    @case('pending') <span class="badge badge-gray">Ожидание</span> @break
                    @case('confirmed') <span class="badge badge-blue">Подтверждён</span> @break
                    @case('paid') <span class="badge badge-green">Оплачен</span> @break
                    @case('cancelled') <span class="badge badge-red">Отменён</span> @break
                    @case('refunded') <span class="badge badge-yellow">Возврат</span> @break
                    @case('completed') <span class="badge" style="background:#1E293B;color:#fff;">Завершён</span> @break
                @endswitch
            </span>
        </div>
    </div>

    <div class="detail-grid">
        {{-- Left column --}}
        <div>
            {{-- Booking info --}}
            <div class="card" style="margin-bottom:24px;">
                <div class="card-body padded">
                    <div class="info-block">
                        <h3>Информация о бронировании</h3>
                        <div class="info-row">
                            <span class="label">Номер</span>
                            <span class="value" style="font-family:monospace;">{{ $booking->booking_number }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Дата создания</span>
                            <span class="value">{{ $booking->created_at->format('d.m.Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Тип</span>
                            <span class="value">
                                @switch($booking->booking_type)
                                    @case('tour') Тур @break
                                    @case('flight') Авиабилет @break
                                    @case('hotel') Отель @break
                                    @case('visa') Виза @break
                                @endswitch
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Сумма</span>
                            <span class="value" style="font-size:18px;color:var(--navy);">{{ number_format($booking->total_price, 2, '.', ' ') }} $</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Оплачено</span>
                            <span class="value" style="color:var(--green);">{{ number_format($booking->paid_amount, 2, '.', ' ') }} $</span>
                        </div>
                        @if ($booking->remainingAmount() > 0)
                            <div class="info-row">
                                <span class="label">Остаток</span>
                                <span class="value" style="color:var(--red);">{{ number_format($booking->remainingAmount(), 2, '.', ' ') }} $</span>
                            </div>
                        @endif
                        @if ($booking->discount_amount > 0)
                            <div class="info-row">
                                <span class="label">Скидка</span>
                                <span class="value" style="color:var(--orange);">-{{ number_format($booking->discount_amount, 2, '.', ' ') }} $</span>
                            </div>
                        @endif
                        @if ($booking->promoCode)
                            <div class="info-row">
                                <span class="label">Промокод</span>
                                <span class="value" style="font-family:monospace;">{{ $booking->promoCode->code }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Client --}}
            <div class="card" style="margin-bottom:24px;">
                <div class="card-body padded">
                    <div class="info-block">
                        <h3>Клиент</h3>
                        @if ($booking->user)
                            <div class="info-row">
                                <span class="label">Имя</span>
                                <span class="value">{{ $booking->user->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Email</span>
                                <span class="value">{{ $booking->user->email }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Телефон</span>
                                <span class="value">{{ $booking->user->phone ?? '—' }}</span>
                            </div>
                        @else
                            <p style="color:var(--text-muted);font-size:14px;">Клиент не привязан</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Passengers --}}
            @if ($booking->passengers->count())
                <div class="card" style="margin-bottom:24px;">
                    <div class="card-header">
                        <h3 style="font-size:16px;font-weight:600;">Пассажиры ({{ $booking->passengers->count() }})</h3>
                    </div>
                    <div class="card-body">
                        <table class="pax-table">
                            <thead>
                                <tr>
                                    <th>ФИО</th>
                                    <th>Дата рождения</th>
                                    <th>Паспорт</th>
                                    <th>Срок действия</th>
                                    <th>Граж-во</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->passengers as $pax)
                                    <tr>
                                        <td>
                                            <span style="font-weight:600;">{{ $pax->full_name }}</span>
                                            @if ($pax->is_lead) <span class="badge badge-blue" style="font-size:10px;margin-left:4px;">LEAD</span> @endif
                                        </td>
                                        <td>{{ $pax->birth_date?->format('d.m.Y') ?? '—' }}</td>
                                        <td style="font-family:monospace;">{{ $pax->passport_number ?? '—' }}</td>
                                        <td>{{ $pax->passport_expiry?->format('d.m.Y') ?? '—' }}</td>
                                        <td>{{ $pax->nationality ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- Right column --}}
        <div>
            {{-- Status management --}}
            <div class="card" style="margin-bottom:24px;">
                <div class="card-body padded">
                    <div class="info-block">
                        <h3>Статус</h3>
                        <div class="status-buttons" id="statusButtons">
                            @foreach (['pending' => 'Ожидание', 'confirmed' => 'Подтверждён', 'paid' => 'Оплачен', 'cancelled' => 'Отменён', 'refunded' => 'Возврат', 'completed' => 'Завершён'] as $val => $label)
                                <button type="button" class="status-btn {{ $booking->status === $val ? 'active' : '' }}"
                                        data-status="{{ $val }}" onclick="changeStatus('{{ $val }}')">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Status history --}}
                    @if (!empty($booking->status_history))
                        <div class="info-block" style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                            <h3>История статусов</h3>
                            <div id="historyList">
                                @foreach (array_reverse($booking->status_history) as $entry)
                                    @php
                                        $statusLabels = ['pending'=>'Ожидание','confirmed'=>'Подтверждён','paid'=>'Оплачен','cancelled'=>'Отменён','refunded'=>'Возврат','completed'=>'Завершён'];
                                    @endphp
                                    <div class="history-item">
                                        <div class="history-dot"></div>
                                        <div class="history-text">
                                            <div>
                                                <strong>{{ $statusLabels[$entry['from']] ?? $entry['from'] }}</strong>
                                                →
                                                <strong>{{ $statusLabels[$entry['to']] ?? $entry['to'] }}</strong>
                                            </div>
                                            <div class="time">{{ $entry['changed_by'] }} &middot; {{ \Carbon\Carbon::parse($entry['changed_at'])->format('d.m.Y H:i') }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Manager --}}
            <div class="card" style="margin-bottom:24px;">
                <div class="card-body padded">
                    <div class="info-block">
                        <h3>Менеджер</h3>
                        <select id="managerSelect" onchange="changeManager(this.value)"
                            style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                            <option value="">— Не назначен —</option>
                            @foreach ($managers as $mgr)
                                <option value="{{ $mgr->id }}" {{ $booking->manager_id == $mgr->id ? 'selected' : '' }}>{{ $mgr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="card" style="margin-bottom:24px;">
                <div class="card-body padded">
                    <div class="info-block">
                        <h3>Заметки менеджера</h3>
                        <textarea class="notes-textarea" id="notesField" placeholder="Заметки по бронированию...">{{ $booking->notes }}</textarea>
                        <div style="margin-top:10px;display:flex;justify-content:flex-end;">
                            <button type="button" class="btn btn-primary btn-sm" onclick="saveNotes()">Сохранить заметки</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payments --}}
            <div class="card">
                <div class="card-header">
                    <h3 style="font-size:16px;font-weight:600;">Платежи ({{ $booking->payments->count() }})</h3>
                </div>
                <div class="card-body">
                    @if ($booking->payments->count())
                        <table class="pax-table">
                            <thead>
                                <tr>
                                    <th>Дата</th>
                                    <th>Сумма</th>
                                    <th>Метод</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->payments as $payment)
                                    <tr>
                                        <td style="font-size:13px;">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                                        <td style="font-weight:600;">{{ number_format($payment->amount, 2, '.', ' ') }} $</td>
                                        <td>
                                            @switch($payment->method)
                                                @case('click') <span class="badge badge-blue">Click</span> @break
                                                @case('payme') <span class="badge badge-blue">Payme</span> @break
                                                @case('cash') <span class="badge badge-gray">Наличные</span> @break
                                                @case('bank_transfer') <span class="badge badge-gray">Перевод</span> @break
                                                @case('installment') <span class="badge badge-yellow">Рассрочка</span> @break
                                            @endswitch
                                        </td>
                                        <td>
                                            @switch($payment->status)
                                                @case('pending') <span class="payment-status" style="background:#F1F5F9;color:#475569;">Ожидание</span> @break
                                                @case('processing') <span class="payment-status" style="background:#DBEAFE;color:#1E40AF;">В процессе</span> @break
                                                @case('success') <span class="payment-status" style="background:#D1FAE5;color:#065F46;">Успешно</span> @break
                                                @case('failed') <span class="payment-status" style="background:#FEE2E2;color:#991B1B;">Ошибка</span> @break
                                                @case('refunded') <span class="payment-status" style="background:#FEF3C7;color:#92400E;">Возврат</span> @break
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div style="text-align:center;padding:32px;color:var(--text-muted);font-size:14px;">
                            Платежей пока нет
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const bookingId = {{ $booking->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const statusLabels = {
        pending: 'Ожидание', confirmed: 'Подтверждён', paid: 'Оплачен',
        cancelled: 'Отменён', refunded: 'Возврат', completed: 'Завершён'
    };

    const badgeClasses = {
        pending: 'badge-gray', confirmed: 'badge-blue', paid: 'badge-green',
        cancelled: 'badge-red', refunded: 'badge-yellow', completed: ''
    };

    function changeStatus(status) {
        if (!confirm(`Изменить статус на «${statusLabels[status]}»?`)) return;

        fetch(`/admin/bookings/${bookingId}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ status }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Update buttons
                document.querySelectorAll('.status-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.status === status);
                });

                // Update badge in header
                const badge = document.getElementById('currentBadge');
                if (status === 'completed') {
                    badge.innerHTML = `<span class="badge" style="background:#1E293B;color:#fff;">${statusLabels[status]}</span>`;
                } else {
                    badge.innerHTML = `<span class="badge ${badgeClasses[status]}">${statusLabels[status]}</span>`;
                }
            }
        });
    }

    function changeManager(managerId) {
        fetch(`/admin/bookings/${bookingId}/manager`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ manager_id: managerId || null }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Visual feedback
                const sel = document.getElementById('managerSelect');
                sel.style.borderColor = 'var(--green)';
                setTimeout(() => sel.style.borderColor = '', 1500);
            }
        });
    }

    function saveNotes() {
        const notes = document.getElementById('notesField').value;

        fetch(`/admin/bookings/${bookingId}/notes`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ notes }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const textarea = document.getElementById('notesField');
                textarea.style.borderColor = 'var(--green)';
                setTimeout(() => textarea.style.borderColor = '', 1500);
            }
        });
    }
</script>
@endsection
