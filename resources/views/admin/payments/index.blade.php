@extends('layouts.admin')

@section('title', 'Платежи — Admin')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Платежи</h1>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="card text-center">
        <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_success'], 0, '.', ' ') }} $</div>
        <div class="text-xs text-gray-500 mt-0.5">Всего получено</div>
    </div>
    <div class="card text-center">
        <div class="text-2xl font-bold text-green-600">{{ number_format($stats['today_success'], 0, '.', ' ') }} $</div>
        <div class="text-xs text-gray-500 mt-0.5">Сегодня</div>
    </div>
    <div class="card text-center">
        <div class="text-2xl font-bold text-amber-600">{{ $stats['pending_count'] }}</div>
        <div class="text-xs text-gray-500 mt-0.5">В ожидании</div>
    </div>
    <div class="card text-center">
        <div class="text-2xl font-bold text-[#00B9F2]">{{ number_format($stats['click_sum'], 0, '.', ' ') }} $</div>
        <div class="text-xs text-gray-500 mt-0.5">Click</div>
    </div>
    <div class="card text-center">
        <div class="text-2xl font-bold text-[#00ACED]">{{ number_format($stats['payme_sum'], 0, '.', ' ') }} $</div>
        <div class="text-xs text-gray-500 mt-0.5">Payme</div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Поиск</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Номер бронирования..."
                   class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Метод</label>
            <select name="method" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 bg-white">
                <option value="">Все</option>
                <option value="click" {{ request('method') === 'click' ? 'selected' : '' }}>Click</option>
                <option value="payme" {{ request('method') === 'payme' ? 'selected' : '' }}>Payme</option>
                <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Наличные</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Статус</label>
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 bg-white">
                <option value="">Все</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Ожидает</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>В процессе</option>
                <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Успешен</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Неудачен</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Фильтр</button>
        @if(request()->anyFilled(['search','method','status']))
            <a href="{{ route('admin.payments.index') }}" class="btn">Сброс</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Бронирование</th>
                    <th class="px-4 py-3 text-left">Клиент</th>
                    <th class="px-4 py-3 text-left">Метод</th>
                    <th class="px-4 py-3 text-right">Сумма</th>
                    <th class="px-4 py-3 text-left">Статус</th>
                    <th class="px-4 py-3 text-left">Transaction ID</th>
                    <th class="px-4 py-3 text-left">Дата</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $payment)
                    @php
                        $statusMap = [
                            'pending'    => ['Ожидает',    'badge-warning'],
                            'processing' => ['В процессе', 'badge-info'],
                            'success'    => ['Оплачен',    'badge-success'],
                            'failed'     => ['Неудачен',   'badge-danger'],
                            'refunded'   => ['Возврат',    'badge-secondary'],
                        ];
                        [$label, $cls] = $statusMap[$payment->status] ?? ['—', 'badge-secondary'];
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400">#{{ $payment->id }}</td>
                        <td class="px-4 py-3">
                            @if($payment->booking)
                                <a href="{{ route('admin.bookings.show', $payment->booking) }}"
                                   class="font-medium text-blue-600 hover:text-blue-800">
                                    {{ $payment->booking->booking_number }}
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $payment->booking?->user?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs font-bold uppercase
                                {{ $payment->method === 'click' ? 'bg-[#E0F7FF] text-[#00ACED]' : ($payment->method === 'payme' ? 'bg-[#E0F7FF] text-[#00ACED]' : 'bg-gray-100 text-gray-600') }}">
                                {{ strtoupper($payment->method) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold">{{ number_format($payment->amount, 2, '.', ' ') }} $</td>
                        <td class="px-4 py-3"><span class="badge {{ $cls }}">{{ $label }}</span></td>
                        <td class="px-4 py-3 text-xs text-gray-400 font-mono max-w-[150px] truncate">
                            {{ $payment->transaction_id ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">
                            {{ $payment->paid_at?->format('d.m.Y H:i') ?? $payment->created_at->format('d.m.Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">Платежей нет</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="px-4 py-4 border-t border-gray-100">{{ $payments->links() }}</div>
    @endif
</div>

@endsection
