@extends('layouts.admin')

@section('title', 'Дашборд')
@section('page-title', 'Дашборд')

@section('content')
    <!-- Stats -->
    <div class="stats-grid">
        <x-admin.stats-card
            icon="📋"
            :value="$stats['bookings_today']"
            label="Бронирования сегодня"
            :change="$stats['bookings_change']"
            changeLabel="vs вчера"
            color="#1D56CE"
        />
        <x-admin.stats-card
            icon="💰"
            :value="number_format($stats['revenue_month'], 0, '.', ' ') . ' $'"
            label="Выручка за месяц"
            :change="$stats['revenue_change']"
            changeLabel="vs прошлый месяц"
            color="#10B981"
        />
        <x-admin.stats-card
            icon="🌍"
            :value="$stats['active_tours']"
            label="Активных туров"
            color="#F59E0B"
        />
        <x-admin.stats-card
            icon="👥"
            :value="$stats['total_clients']"
            label="Клиентов"
            :change="$stats['clients_change']"
            changeLabel="за месяц"
            color="#8B5CF6"
        />
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        {{-- Latest Bookings --}}
        <div class="card" style="grid-column: span 1;">
            <div class="card-header">
                <h3>Последние бронирования</h3>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">Все</a>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Номер</th>
                            <th>Клиент</th>
                            <th>Тип</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestBookings as $booking)
                            <tr>
                                <td style="font-weight:600;">{{ $booking->booking_number }}</td>
                                <td>{{ $booking->user?->name ?? '—' }}</td>
                                <td>
                                    @switch($booking->booking_type)
                                        @case('tour') 🌍 Тур @break
                                        @case('flight') ✈️ Авиа @break
                                        @case('hotel') 🏨 Отель @break
                                        @case('visa') 🛂 Виза @break
                                    @endswitch
                                </td>
                                <td>{{ number_format($booking->total_price, 0, '.', ' ') }} $</td>
                                <td>
                                    @switch($booking->status)
                                        @case('pending')
                                            <span class="badge badge-yellow">Ожидает</span> @break
                                        @case('confirmed')
                                            <span class="badge badge-blue">Подтверждён</span> @break
                                        @case('paid')
                                            <span class="badge badge-green">Оплачен</span> @break
                                        @case('cancelled')
                                            <span class="badge badge-red">Отменён</span> @break
                                        @case('completed')
                                            <span class="badge badge-green">Завершён</span> @break
                                        @default
                                            <span class="badge badge-gray">{{ $booking->status }}</span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px;">
                                    Бронирований пока нет
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Latest Payments --}}
        <div class="card" style="grid-column: span 1;">
            <div class="card-header">
                <h3>Последние платежи</h3>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-primary">Все</a>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Бронь</th>
                            <th>Метод</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestPayments as $payment)
                            <tr>
                                <td style="font-weight:600;">{{ $payment->booking?->booking_number ?? '—' }}</td>
                                <td>
                                    @switch($payment->method)
                                        @case('click') Click @break
                                        @case('payme') Payme @break
                                        @case('cash') Наличные @break
                                        @case('bank_transfer') Перевод @break
                                        @case('installment') Рассрочка @break
                                    @endswitch
                                </td>
                                <td>{{ number_format($payment->amount, 0, '.', ' ') }} $</td>
                                <td>
                                    @switch($payment->status)
                                        @case('pending')
                                            <span class="badge badge-yellow">Ожидает</span> @break
                                        @case('processing')
                                            <span class="badge badge-blue">Обработка</span> @break
                                        @case('success')
                                            <span class="badge badge-green">Успешно</span> @break
                                        @case('failed')
                                            <span class="badge badge-red">Ошибка</span> @break
                                        @case('refunded')
                                            <span class="badge badge-gray">Возврат</span> @break
                                    @endswitch
                                </td>
                                <td style="color:var(--text-muted);font-size:13px;">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px;">
                                    Платежей пока нет
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@section('styles')
    @media (max-width: 1024px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
        .card[style*="grid-column: span 1"] {
            grid-column: span 1 !important;
        }
    }
@endsection
@endsection
