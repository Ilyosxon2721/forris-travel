@extends('layouts.app')

@section('title', 'Мои бронирования — FORRIS TRAVEL')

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
                        ['Обзор', route('cabinet.index'), false],
                        ['Мои бронирования', route('cabinet.bookings'), true],
                        ['Профиль', route('cabinet.profile'), false],
                    ] as [$label, $url, $active])
                    <a href="{{ $url }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium border-l-[3px] transition-all
                           {{ $active ? 'border-l-[var(--blue)] text-[var(--blue)] bg-blue-50' : 'text-gray-600 hover:text-[var(--navy)] hover:bg-[#F8FAFD] border-l-transparent' }}">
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
                <div class="flex items-center justify-between mb-5">
                    <h1 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase">Мои бронирования</h1>
                    {{-- Filter --}}
                    <form method="GET" class="flex items-center gap-2">
                        <select name="status" onchange="this.form.submit()"
                                class="px-3 py-2 border border-[#E8EDF7] rounded-lg text-sm focus:outline-none focus:border-[var(--blue)] bg-white">
                            <option value="">Все статусы</option>
                            @foreach(['pending' => 'Ожидает', 'confirmed' => 'Подтверждён', 'paid' => 'Оплачен', 'cancelled' => 'Отменён', 'completed' => 'Завершён'] as $val => $label)
                                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if($bookings->isEmpty())
                    <div class="bg-white border border-[#E8EDF7] rounded-2xl py-14 text-center text-gray-400">
                        <div class="text-4xl mb-3">📋</div>
                        <p class="text-sm">Нет бронирований</p>
                        <a href="{{ route('tours.index') }}" class="mt-4 inline-block px-5 py-2.5 rounded-lg bg-[var(--blue)] text-white text-sm font-semibold">
                            Найти тур
                        </a>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($bookings as $booking)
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
                        <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5">
                            <div class="flex items-start justify-between gap-4 mb-3">
                                <div>
                                    <div class="font-semibold text-[var(--navy)]">{{ $booking->booking_number }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        {{ $booking->created_at->translatedFormat('d F Y, H:i') }}
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold shrink-0 {{ $cls }}">{{ $label }}</span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <div class="text-gray-500">
                                    {{ $booking->passengers->count() }} пасс. ·
                                    @if($booking->discount_amount > 0)
                                        <span class="text-emerald-600">скидка {{ number_format($booking->discount_amount, 0, '.', ' ') }} $</span> ·
                                    @endif
                                    <span class="font-['Barlow_Condensed'] font-bold text-[var(--navy)] text-base">{{ number_format($booking->total_price, 0, '.', ' ') }} $</span>
                                </div>
                                <a href="{{ route('cabinet.booking.show', $booking) }}"
                                   class="px-4 py-1.5 rounded-lg border border-[#E8EDF7] text-xs font-semibold text-[var(--navy)] hover:border-[var(--blue)] hover:text-[var(--blue)] transition-all">
                                    Подробнее
                                </a>
                            </div>

                            {{-- Payment CTA for pending --}}
                            @if($booking->status === 'pending' || $booking->status === 'confirmed')
                            <div class="mt-3 pt-3 border-t border-[#F0F4FF] flex gap-2">
                                <a href="{{ route('cabinet.booking.show', $booking) }}#payment"
                                   class="flex-1 text-center py-2 rounded-lg text-sm font-semibold text-white transition-all"
                                   style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%); color: #0F1E3C;">
                                    Оплатить
                                </a>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-5">{{ $bookings->links() }}</div>
                @endif
            </div>
        </div>
    </div>

@endsection
