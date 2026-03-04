@extends('layouts.app')

@section('title', 'Бронирование подтверждено — FORRIS TRAVEL')

@section('content')

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">

        <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="font-['Barlow_Condensed'] text-4xl font-black text-[var(--navy)] uppercase mb-3">
            Бронирование оформлено!
        </h1>
        <p class="text-gray-500 mb-2">Номер бронирования:</p>
        <div class="inline-block px-6 py-2 bg-[var(--navy)] text-white rounded-xl font-['Barlow_Condensed'] text-xl font-bold mb-8">
            {{ $booking->booking_number }}
        </div>

        <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 text-left mb-8">
            <h3 class="font-semibold text-[var(--navy)] mb-4">Детали бронирования</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Статус</span>
                    <span class="px-2 py-0.5 bg-amber-100 text-amber-700 rounded text-xs font-semibold uppercase">Ожидает оплаты</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Пассажиры</span>
                    <span class="font-medium">{{ $booking->passengers->count() }} чел.</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Сумма к оплате</span>
                    <span class="font-['Barlow_Condensed'] font-bold text-[var(--navy)] text-lg">
                        {{ number_format($booking->total_price, 0, '.', ' ') }} $
                    </span>
                </div>
            </div>

            {{-- Passengers list --}}
            @if($booking->passengers->count())
            <div class="mt-4 pt-4 border-t border-[#F0F4FF]">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Пассажиры</div>
                @foreach($booking->passengers as $pax)
                    <div class="text-sm text-[var(--navy)] flex items-center gap-2 py-1">
                        <span class="w-5 h-5 rounded-full bg-[var(--blue)] text-white text-xs flex items-center justify-center">{{ $loop->iteration }}</span>
                        {{ strtoupper($pax->last_name) }} {{ strtoupper($pax->first_name) }}
                        @if($pax->is_lead)<span class="text-xs text-gray-400">(lead)</span>@endif
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-700 mb-8 text-left">
            <p class="font-semibold mb-1">Что дальше?</p>
            <ul class="space-y-1 list-disc list-inside text-blue-600">
                <li>Наш менеджер свяжется с вами в ближайшее время</li>
                <li>Оплатите бронирование через Click или Payme в личном кабинете</li>
                <li>Получите подтверждение и документы на e-mail</li>
            </ul>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('cabinet.bookings') }}"
               class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-white transition-all"
               style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                Мои бронирования
            </a>
            <a href="{{ route('tours.index') }}"
               class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider border-2 border-[#E8EDF7] text-[var(--navy)] hover:border-[var(--blue)] transition-all">
                Смотреть другие туры
            </a>
        </div>

        <div class="mt-8 text-sm text-gray-400">
            По вопросам бронирования: <a href="tel:+998901234567" class="text-[var(--blue)] font-semibold">+998 90 123-45-67</a>
        </div>
    </div>

@endsection
