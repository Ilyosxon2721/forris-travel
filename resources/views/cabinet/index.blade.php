@extends('layouts.app')

@section('title', 'Личный кабинет — FORRIS TRAVEL')

@section('content')

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 mb-4 text-center">
                    <div class="w-16 h-16 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-bold text-2xl mx-auto mb-3">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="font-semibold text-[var(--navy)]">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->email }}</div>
                </div>

                <nav class="bg-white border border-[#E8EDF7] rounded-2xl overflow-hidden">
                    @foreach([
                        ['Обзор', route('cabinet.index'), 'home'],
                        ['Мои бронирования', route('cabinet.bookings'), 'bookings'],
                        ['Профиль', route('cabinet.profile'), 'profile'],
                    ] as [$label, $url, $key])
                    <a href="{{ $url }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium border-l-3 transition-all
                           {{ request()->routeIs('cabinet.index') && $key === 'home' ? 'border-l-[var(--blue)] text-[var(--blue)] bg-blue-50 border-l-[3px]' : 'text-gray-600 hover:text-[var(--navy)] hover:bg-[#F8FAFD] border-l-transparent border-l-[3px]' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-500 hover:bg-red-50 w-full text-left border-l-[3px] border-l-transparent transition-all">
                            Выйти
                        </button>
                    </form>
                </nav>
            </aside>

            {{-- Main --}}
            <div class="lg:col-span-3">

                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white border border-[#E8EDF7] rounded-2xl p-4 text-center">
                        <div class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)]">{{ $stats['total'] }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Всего поездок</div>
                    </div>
                    <div class="bg-white border border-[#E8EDF7] rounded-2xl p-4 text-center">
                        <div class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--blue)]">{{ $stats['active'] }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Активных</div>
                    </div>
                    <div class="bg-white border border-[#E8EDF7] rounded-2xl p-4 text-center">
                        <div class="font-['Barlow_Condensed'] text-2xl font-black text-[var(--gold)]">{{ number_format($stats['spent'], 0, '.', ' ') }}$</div>
                        <div class="text-xs text-gray-500 mt-0.5">Потрачено</div>
                    </div>
                </div>

                {{-- Recent bookings --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-[#F0F4FF]">
                        <h2 class="font-semibold text-[var(--navy)]">Последние бронирования</h2>
                        <a href="{{ route('cabinet.bookings') }}" class="text-sm text-[var(--blue)] hover:underline">Все →</a>
                    </div>

                    @if($bookings->isEmpty())
                        <div class="py-12 text-center text-gray-400">
                            <div class="text-4xl mb-3">✈️</div>
                            <p class="text-sm">У вас пока нет бронирований</p>
                            <a href="{{ route('tours.index') }}" class="mt-4 inline-block px-5 py-2.5 rounded-lg bg-[var(--blue)] text-white text-sm font-semibold">
                                Найти тур
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-[#F0F4FF]">
                            @foreach($bookings as $booking)
                            <div class="px-5 py-4 flex items-center justify-between gap-4">
                                <div>
                                    <div class="font-semibold text-sm text-[var(--navy)]">{{ $booking->booking_number }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">{{ $booking->created_at->translatedFormat('d F Y') }} · {{ $booking->passengers->count() }} пасс.</div>
                                </div>
                                <div class="text-right">
                                    @php
                                        $statusMap = [
                                            'pending'   => ['Ожидает', 'bg-amber-100 text-amber-700'],
                                            'confirmed' => ['Подтверждён', 'bg-blue-100 text-blue-700'],
                                            'paid'      => ['Оплачен', 'bg-emerald-100 text-emerald-700'],
                                            'cancelled' => ['Отменён', 'bg-red-100 text-red-700'],
                                            'completed' => ['Завершён', 'bg-gray-100 text-gray-600'],
                                        ];
                                        [$label, $cls] = $statusMap[$booking->status] ?? ['—', 'bg-gray-100 text-gray-500'];
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $cls }}">{{ $label }}</span>
                                    <div class="font-['Barlow_Condensed'] font-bold text-[var(--navy)] text-sm mt-1">
                                        {{ number_format($booking->total_price, 0, '.', ' ') }} $
                                    </div>
                                </div>
                                <a href="{{ route('cabinet.booking.show', $booking) }}"
                                   class="text-xs text-[var(--blue)] hover:underline shrink-0">Детали</a>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
