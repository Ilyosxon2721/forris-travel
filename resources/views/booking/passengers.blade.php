@extends('layouts.app')

@section('title', 'Данные пассажиров — FORRIS TRAVEL')

@section('content')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 mb-8">
            @foreach(['Дата и места', 'Пассажиры', 'Итог', 'Оплата'] as $i => $step)
                <div class="flex items-center gap-2 {{ $i > 0 ? 'flex-1' : '' }}">
                    @if($i > 0)<div class="flex-1 h-0.5 bg-{{ $i <= 1 ? '[var(--blue)]' : '[#E8EDF7]' }}"></div>@endif
                    <div class="flex items-center gap-1.5">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $i === 0 ? 'bg-emerald-500 text-white' : ($i === 1 ? 'bg-[var(--blue)] text-white' : 'bg-[#E8EDF7] text-gray-400') }}">
                            {{ $i === 0 ? '✓' : $i + 1 }}
                        </div>
                        <span class="text-xs {{ $i <= 1 ? 'font-semibold text-[var(--navy)]' : 'text-gray-400' }} hidden sm:block">{{ $step }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Summary bar --}}
        <div class="bg-[#F8FAFD] border border-[#E8EDF7] rounded-xl p-4 mb-8 flex flex-wrap items-center gap-4 text-sm">
            <div>
                <span class="text-gray-500">Тур:</span>
                <span class="font-semibold text-[var(--navy)]">{{ $tour->translation?->title }}</span>
            </div>
            <div>
                <span class="text-gray-500">Дата:</span>
                <span class="font-semibold text-[var(--navy)]">{{ $date->departure_date->translatedFormat('d F Y') }}</span>
            </div>
            <div>
                <span class="text-gray-500">Туристов:</span>
                <span class="font-semibold text-[var(--navy)]">{{ $adults }}</span>
            </div>
            <div class="ml-auto font-['Barlow_Condensed'] text-lg font-bold text-[var(--navy)]">
                {{ number_format($date->price * $adults, 0, '.', ' ') }} $
            </div>
        </div>

        <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-6">Данные пассажиров</h1>

        <form method="POST" action="{{ route('booking.summary') }}">
            @csrf
            <input type="hidden" name="tour_id" value="{{ $tour->id }}">
            <input type="hidden" name="date_id" value="{{ $date->id }}">

            @for($i = 0; $i < $adults; $i++)
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 mb-5">
                <h3 class="font-semibold text-[var(--navy)] mb-4 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-[var(--blue)] text-white text-xs flex items-center justify-center font-bold">{{ $i + 1 }}</span>
                    {{ $i === 0 ? 'Основной пассажир (lead)' : "Пассажир " . ($i + 1) }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Имя (латиницей) *</label>
                        <input type="text" name="passengers[{{ $i }}][first_name]"
                               value="{{ old("passengers.$i.first_name") }}"
                               placeholder="IVAN" required
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm uppercase focus:outline-none focus:border-[var(--blue)] transition-colors @error("passengers.$i.first_name") border-red-400 @enderror">
                        @error("passengers.$i.first_name")<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Фамилия (латиницей) *</label>
                        <input type="text" name="passengers[{{ $i }}][last_name]"
                               value="{{ old("passengers.$i.last_name") }}"
                               placeholder="IVANOV" required
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm uppercase focus:outline-none focus:border-[var(--blue)] transition-colors @error("passengers.$i.last_name") border-red-400 @enderror">
                        @error("passengers.$i.last_name")<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Дата рождения *</label>
                        <input type="date" name="passengers[{{ $i }}][birth_date]"
                               value="{{ old("passengers.$i.birth_date") }}"
                               max="{{ date('Y-m-d') }}" required
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error("passengers.$i.birth_date") border-red-400 @enderror">
                        @error("passengers.$i.birth_date")<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Гражданство</label>
                        <input type="text" name="passengers[{{ $i }}][nationality]"
                               value="{{ old("passengers.$i.nationality", 'Узбекистан') }}"
                               placeholder="Узбекистан"
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Номер загранпаспорта *</label>
                        <input type="text" name="passengers[{{ $i }}][passport_number]"
                               value="{{ old("passengers.$i.passport_number") }}"
                               placeholder="AA1234567" required
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm uppercase focus:outline-none focus:border-[var(--blue)] transition-colors @error("passengers.$i.passport_number") border-red-400 @enderror">
                        @error("passengers.$i.passport_number")<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Срок действия паспорта *</label>
                        <input type="date" name="passengers[{{ $i }}][passport_expiry]"
                               value="{{ old("passengers.$i.passport_expiry") }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                               class="w-full px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error("passengers.$i.passport_expiry") border-red-400 @enderror">
                        @error("passengers.$i.passport_expiry")<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            @endfor

            <div class="flex gap-3">
                <a href="{{ route('tours.show', $tour->slug) }}"
                   class="flex-1 py-4 rounded-xl font-semibold text-sm text-[var(--navy)] border-2 border-[#E8EDF7] hover:border-[var(--blue)] transition-all text-center">
                    ← Назад
                </a>
                <button type="submit"
                        class="flex-[3] py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider text-white transition-all"
                        style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                    Далее — Итог и оплата →
                </button>
            </div>
        </form>
    </div>

@endsection
