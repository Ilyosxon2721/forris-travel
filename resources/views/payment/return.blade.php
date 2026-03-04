@extends('layouts.app')

@section('title', 'Результат оплаты — FORRIS TRAVEL')

@section('content')

    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">

        @if($booking)
            @php $latestPayment = $booking->payments->sortByDesc('updated_at')->first(); @endphp

            @if($latestPayment?->status === 'success' || $booking->isPaid())
                <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-3">Оплата прошла!</h1>
                <p class="text-gray-500 mb-6">Бронирование <span class="font-bold text-[var(--navy)]">{{ $booking->booking_number }}</span> оплачено.</p>
                <p class="text-sm text-gray-400 mb-8">Документы будут отправлены на ваш e-mail в течение нескольких минут.</p>
                <a href="{{ route('cabinet.booking.show', $booking) }}"
                   class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-white inline-block"
                   style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                    Мои бронирования
                </a>

            @elseif($latestPayment?->status === 'failed')
                <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-3">Оплата не прошла</h1>
                <p class="text-gray-500 mb-6">Что-то пошло не так. Попробуйте снова.</p>
                <a href="{{ route('cabinet.booking.show', $booking) }}#payment"
                   class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-white inline-block"
                   style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%); color: #0F1E3C;">
                    Повторить оплату
                </a>

            @else
                <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-6 animate-pulse">
                    <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-3">Обработка платежа...</h1>
                <p class="text-gray-500 mb-6">Ждём подтверждения от платёжной системы. Обычно это занимает несколько секунд.</p>
                <a href="{{ route('cabinet.booking.show', $booking) }}"
                   class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider border-2 border-[var(--navy)] text-[var(--navy)] inline-block hover:bg-[var(--navy)] hover:text-white transition-all">
                    Проверить статус
                </a>
            @endif

        @else
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">❓</span>
            </div>
            <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-3">Статус платежа</h1>
            <p class="text-gray-500 mb-6">Проверьте статус в личном кабинете.</p>
            <a href="{{ route('cabinet.bookings') }}"
               class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-white inline-block"
               style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                Мои бронирования
            </a>
        @endif

        <div class="mt-8 text-sm text-gray-400">
            По вопросам оплаты: <a href="tel:+998901234567" class="text-[var(--blue)]">+998 90 123-45-67</a>
        </div>
    </div>

@endsection
