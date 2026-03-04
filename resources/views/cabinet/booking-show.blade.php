@extends('layouts.app')

@section('title', 'Бронирование ' . $booking->booking_number . ' — FORRIS TRAVEL')

@section('content')

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Back --}}
        <a href="{{ route('cabinet.bookings') }}" class="flex items-center gap-2 text-sm text-gray-500 hover:text-[var(--blue)] mb-6 transition-colors">
            ← Все бронирования
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Info --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Header --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h1 class="font-['Barlow_Condensed'] text-2xl font-black text-[var(--navy)] uppercase">
                                {{ $booking->booking_number }}
                            </h1>
                            <div class="text-sm text-gray-400 mt-0.5">
                                Создано {{ $booking->created_at->translatedFormat('d F Y, H:i') }}
                            </div>
                        </div>
                        @php
                            $statusMap = [
                                'pending'   => ['Ожидает оплаты', 'bg-amber-100 text-amber-700'],
                                'confirmed' => ['Подтверждён', 'bg-blue-100 text-blue-700'],
                                'paid'      => ['Оплачен', 'bg-emerald-100 text-emerald-700'],
                                'cancelled' => ['Отменён', 'bg-red-100 text-red-700'],
                                'completed' => ['Завершён', 'bg-gray-100 text-gray-600'],
                            ];
                            [$label, $cls] = $statusMap[$booking->status] ?? ['—', 'bg-gray-100 text-gray-500'];
                        @endphp
                        <span class="px-3 py-1.5 rounded-lg text-sm font-semibold shrink-0 {{ $cls }}">{{ $label }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-400">Тип</span>
                            <div class="font-medium text-[var(--navy)] capitalize">{{ $booking->booking_type }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Пассажиров</span>
                            <div class="font-medium text-[var(--navy)]">{{ $booking->passengers->count() }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Сумма</span>
                            <div class="font-['Barlow_Condensed'] font-bold text-[var(--navy)] text-lg">{{ number_format($booking->total_price, 0, '.', ' ') }} $</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Оплачено</span>
                            <div class="font-['Barlow_Condensed'] font-bold text-emerald-600 text-lg">{{ number_format($booking->paid_amount, 0, '.', ' ') }} $</div>
                        </div>
                    </div>

                    @if($booking->discount_amount > 0)
                    <div class="mt-3 pt-3 border-t border-[#F0F4FF] text-sm text-emerald-600">
                        Скидка: {{ number_format($booking->discount_amount, 0, '.', ' ') }} $
                        @if($booking->promoCode) (промокод {{ $booking->promoCode->code }}) @endif
                    </div>
                    @endif
                </div>

                {{-- Passengers --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <h3 class="font-semibold text-[var(--navy)] mb-4">Пассажиры</h3>
                    <div class="space-y-4">
                        @foreach($booking->passengers as $pax)
                        <div class="flex items-start gap-3 pb-4 border-b border-[#F0F4FF] last:border-0 last:pb-0">
                            <div class="w-8 h-8 rounded-full bg-[var(--blue)] text-white text-xs flex items-center justify-center font-bold shrink-0">
                                {{ $loop->iteration }}
                            </div>
                            <div class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm flex-1">
                                <div>
                                    <span class="text-gray-400">Имя</span>
                                    <div class="font-medium text-[var(--navy)] uppercase">{{ $pax->last_name }} {{ $pax->first_name }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-400">Дата рождения</span>
                                    <div class="font-medium">{{ $pax->birth_date->translatedFormat('d F Y') }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-400">Паспорт</span>
                                    <div class="font-medium uppercase">{{ $pax->passport_number }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-400">Действителен до</span>
                                    <div class="font-medium">{{ $pax->passport_expiry->translatedFormat('d F Y') }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payments history --}}
                @if($booking->payments->count())
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <h3 class="font-semibold text-[var(--navy)] mb-4">История платежей</h3>
                    <div class="space-y-2">
                        @foreach($booking->payments as $payment)
                        <div class="flex items-center justify-between text-sm py-2 border-b border-[#F0F4FF] last:border-0">
                            <div>
                                <span class="font-medium">{{ strtoupper($payment->method) }}</span>
                                <span class="text-gray-400 ml-2">{{ $payment->created_at->translatedFormat('d F Y, H:i') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-[var(--navy)]">{{ number_format($payment->amount, 0, '.', ' ') }} $</span>
                                @if($payment->status === 'paid')
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded text-xs font-semibold">Оплачен</span>
                                @elseif($payment->status === 'pending')
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-700 rounded text-xs font-semibold">В обработке</span>
                                @else
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-xs font-semibold">{{ $payment->status }}</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar: Payment --}}
            <div class="lg:col-span-1">
                @if(in_array($booking->status, ['pending', 'confirmed']) && $booking->remainingAmount() > 0)
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 sticky top-20" id="payment">
                    <h3 class="font-semibold text-[var(--navy)] mb-4">Оплата</h3>
                    <div class="mb-4">
                        <div class="text-xs text-gray-400 mb-1">Остаток к оплате</div>
                        <div class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)]">
                            {{ number_format($booking->remainingAmount(), 0, '.', ' ') }} $
                        </div>
                    </div>

                    {{-- Click pay --}}
                    <a href="{{ route('payment.click', $booking) }}"
                       class="block w-full text-center py-3 rounded-xl font-semibold text-sm text-white mb-3 transition-all hover:opacity-90"
                       style="background: #00B9F2;">
                        Оплатить через Click
                    </a>

                    {{-- Payme --}}
                    <a href="{{ route('payment.payme', $booking) }}"
                       class="block w-full text-center py-3 rounded-xl font-semibold text-sm text-white transition-all hover:opacity-90"
                       style="background: #00ACED;">
                        Оплатить через Payme
                    </a>

                    <p class="text-xs text-gray-400 text-center mt-3">Безопасная оплата. Данные защищены.</p>
                </div>
                @else
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <h3 class="font-semibold text-[var(--navy)] mb-3">Поддержка</h3>
                    <p class="text-sm text-gray-500 mb-4">По вопросам бронирования:</p>
                    <a href="tel:+998901234567" class="flex items-center gap-2 text-sm font-semibold text-[var(--blue)]">
                        📞 +998 90 123-45-67
                    </a>
                    <a href="https://t.me/forristravel" class="flex items-center gap-2 text-sm font-semibold text-[#0088cc] mt-2">
                        ✈ Telegram
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

@endsection
