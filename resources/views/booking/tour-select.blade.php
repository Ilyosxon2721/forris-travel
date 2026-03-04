@extends('layouts.app')

@section('title', 'Бронирование — ' . ($tour->translation?->title ?? 'Тур') . ' — FORRIS TRAVEL')

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <a href="{{ route('tours.show', $tour->slug) }}" class="hover:text-[var(--blue)]">{{ Str::limit($tour->translation?->title, 40) }}</a>
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">Бронирование</span>
            </nav>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 mb-8">
            @foreach(['Дата и места', 'Пассажиры', 'Итог', 'Оплата'] as $i => $step)
                <div class="flex items-center gap-2 {{ $i > 0 ? 'flex-1' : '' }}">
                    @if($i > 0)<div class="flex-1 h-0.5 bg-{{ $i === 0 ? '[var(--blue)]' : '[#E8EDF7]' }}"></div>@endif
                    <div class="flex items-center gap-1.5">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $i === 0 ? 'bg-[var(--blue)] text-white' : 'bg-[#E8EDF7] text-gray-400' }}">
                            {{ $i + 1 }}
                        </div>
                        <span class="text-xs {{ $i === 0 ? 'font-semibold text-[var(--navy)]' : 'text-gray-400' }} hidden sm:block">{{ $step }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-2">Выберите дату</h1>
        <p class="text-gray-500 text-sm mb-8">{{ $tour->translation?->title }} · {{ $tour->country?->name['ru'] ?? '' }}</p>

        <form method="GET" action="{{ route('booking.passengers') }}" x-data="{ dateId: '{{ $selectedDate?->id ?? '' }}', adults: 2 }">
            <input type="hidden" name="tour_id" value="{{ $tour->id }}">
            <input type="hidden" name="date_id" x-model="dateId">
            <input type="hidden" name="adults" x-model="adults">

            {{-- Dates --}}
            <div class="space-y-3 mb-6">
                @forelse($tour->dates as $date)
                    <label class="block cursor-pointer">
                        <input type="radio" name="_date" value="{{ $date->id }}"
                               x-model="dateId"
                               @change="dateId = '{{ $date->id }}'"
                               class="sr-only">
                        <div :class="dateId === '{{ $date->id }}' ? 'border-[var(--blue)] bg-[#F0F5FF]' : 'border-[#E8EDF7] bg-white'"
                             class="border-2 rounded-xl p-4 flex items-center justify-between transition-all">
                            <div>
                                <div class="font-semibold text-[var(--navy)]">
                                    {{ $date->departure_date->translatedFormat('d F Y') }}
                                    @if($date->departure_airport)
                                        <span class="font-normal text-gray-400 text-sm">· {{ $date->departure_airport }}</span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500 mt-0.5">
                                    {{ $date->duration_nights ?? $tour->duration_nights }} ночей
                                    ·
                                    @if($date->seats_available > 5)
                                        <span class="text-emerald-600">Мест: {{ $date->seats_available }}</span>
                                    @elseif($date->seats_available > 0)
                                        <span class="text-amber-600">Осталось: {{ $date->seats_available }}</span>
                                    @else
                                        <span class="text-red-500">Мест нет</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)]">
                                    {{ number_format($date->price, 0, '.', ' ') }} $
                                </div>
                                <div class="text-xs text-gray-400">/ чел</div>
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="text-center py-10 text-gray-400">
                        <p>Доступных дат нет. Свяжитесь с нами для уточнения расписания.</p>
                    </div>
                @endforelse
            </div>

            {{-- Adults count --}}
            @if($tour->dates->count())
            <div class="bg-white border border-[#E8EDF7] rounded-xl p-5 mb-6">
                <label class="block text-sm font-semibold text-[var(--navy)] mb-3">Количество туристов</label>
                <div class="flex items-center gap-4">
                    <button type="button" @click="adults = Math.max(1, adults - 1)"
                            class="w-10 h-10 rounded-full border-2 border-[#E8EDF7] flex items-center justify-center text-lg font-bold text-[var(--navy)] hover:border-[var(--blue)] transition-colors">
                        −
                    </button>
                    <span x-text="adults" class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] w-8 text-center"></span>
                    <button type="button" @click="adults = Math.min(9, adults + 1)"
                            class="w-10 h-10 rounded-full border-2 border-[#E8EDF7] flex items-center justify-center text-lg font-bold text-[var(--navy)] hover:border-[var(--blue)] transition-colors">
                        +
                    </button>
                    <span class="text-sm text-gray-500">взрослых</span>
                </div>
            </div>

            <button type="submit" :disabled="!dateId"
                    class="w-full py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider text-white transition-all disabled:opacity-40"
                    style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                Далее — Данные пассажиров →
            </button>
            @endif
        </form>
    </div>

@endsection
