@extends('layouts.admin')

@section('title', 'Бронирования')
@section('page-title', 'Бронирования')

@section('content')
    {{-- Stats --}}
    <div class="stats-grid">
        <x-admin.stats-card icon="📋" :value="$stats['total']" label="Всего бронирований" color="blue" />
        <x-admin.stats-card icon="⏳" :value="$stats['pending']" label="Ожидают обработки" color="orange" />
        <x-admin.stats-card icon="📅" :value="$stats['today']" label="Сегодня" color="green" />
        <x-admin.stats-card icon="💰" :value="number_format($stats['revenue'], 0, '.', ' ') . ' $'" label="Выручка (оплачено)" color="blue" />
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.bookings.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:180px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Номер, клиент, телефон..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Тип</label>
                    <select name="booking_type" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="tour" {{ request('booking_type') === 'tour' ? 'selected' : '' }}>Тур</option>
                        <option value="flight" {{ request('booking_type') === 'flight' ? 'selected' : '' }}>Авиабилет</option>
                        <option value="hotel" {{ request('booking_type') === 'hotel' ? 'selected' : '' }}>Отель</option>
                        <option value="visa" {{ request('booking_type') === 'visa' ? 'selected' : '' }}>Виза</option>
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Ожидание</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Подтверждён</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Оплачен</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Отменён</option>
                        <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Возврат</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Завершён</option>
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Менеджер</label>
                    <select name="manager_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        @foreach ($managers as $mgr)
                            <option value="{{ $mgr->id }}" {{ request('manager_id') == $mgr->id ? 'selected' : '' }}>{{ $mgr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Дата от</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Дата до</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Export + Table --}}
    <div class="card">
        <div class="card-header">
            <h3 style="font-size:16px;font-weight:600;">Список бронирований</h3>
            <a href="{{ route('admin.bookings.export', request()->query()) }}" class="btn btn-sm" style="background:#D1FAE5;border:1px solid #6EE7B7;color:#065F46;">
                📥 Экспорт Excel
            </a>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th># Бронирования</th>
                        <th>Клиент</th>
                        <th>Тип</th>
                        <th>Сумма</th>
                        <th>Оплачено</th>
                        <th>Статус</th>
                        <th>Менеджер</th>
                        <th>Дата</th>
                        <th style="width:60px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking) }}" style="font-weight:600;color:var(--blue);font-family:monospace;">
                                    {{ $booking->booking_number }}
                                </a>
                            </td>
                            <td>
                                <div style="font-weight:500;">{{ $booking->user?->name ?? '—' }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $booking->user?->phone }}</div>
                            </td>
                            <td>
                                @switch($booking->booking_type)
                                    @case('tour') <span class="badge badge-blue">Тур</span> @break
                                    @case('flight') <span class="badge badge-blue">Авиабилет</span> @break
                                    @case('hotel') <span class="badge badge-blue">Отель</span> @break
                                    @case('visa') <span class="badge badge-blue">Виза</span> @break
                                @endswitch
                            </td>
                            <td style="font-weight:600;">{{ number_format($booking->total_price, 0, '.', ' ') }} $</td>
                            <td>
                                <div style="font-weight:600;color:{{ $booking->isPaid() ? 'var(--green)' : 'var(--text)' }};">
                                    {{ number_format($booking->paid_amount, 0, '.', ' ') }} $
                                </div>
                                @if (!$booking->isPaid() && $booking->remainingAmount() > 0)
                                    <div style="font-size:12px;color:var(--red);">
                                        Долг: {{ number_format($booking->remainingAmount(), 0, '.', ' ') }} $
                                    </div>
                                @endif
                            </td>
                            <td>
                                @switch($booking->status)
                                    @case('pending') <span class="badge badge-gray">Ожидание</span> @break
                                    @case('confirmed') <span class="badge badge-blue">Подтверждён</span> @break
                                    @case('paid') <span class="badge badge-green">Оплачен</span> @break
                                    @case('cancelled') <span class="badge badge-red">Отменён</span> @break
                                    @case('refunded') <span class="badge badge-yellow">Возврат</span> @break
                                    @case('completed') <span class="badge" style="background:#1E293B;color:#fff;">Завершён</span> @break
                                @endswitch
                            </td>
                            <td>
                                @if ($booking->manager)
                                    <span style="font-size:13px;">{{ $booking->manager->name }}</span>
                                @else
                                    <span style="font-size:13px;color:var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td style="font-size:13px;color:var(--text-muted);">
                                <div>{{ $booking->created_at->format('d.m.Y') }}</div>
                                <div>{{ $booking->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);" title="Подробнее">👁️</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:48px;color:var(--text-muted);">
                                <div style="font-size:40px;margin-bottom:8px;">📋</div>
                                Бронирования не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($bookings->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;">
            {{ $bookings->links() }}
        </div>
    @endif
@endsection
