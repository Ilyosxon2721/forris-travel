@props(['flight'])

@php
    $diff = $flight->departure_at->diff($flight->arrival_at);
    $hours = $diff->h + ($diff->days * 24);
    $minutes = $diff->i;
    $duration = $hours . 'ч ' . ($minutes ? $minutes . 'мин' : '');

    $classLabels = [
        'economy' => ['label' => 'Эконом', 'color' => 'bg-gray-100 text-gray-600'],
        'business' => ['label' => 'Бизнес', 'color' => 'bg-blue-50 text-blue-700'],
        'first' => ['label' => 'Первый', 'color' => 'bg-amber-50 text-amber-700'],
    ];
    $cls = $classLabels[$flight->flight_class] ?? $classLabels['economy'];
@endphp

<div class="group relative rounded-xl bg-white border border-gray-100 p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(15,30,60,0.12)]">

    {{-- Airline header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-3">
            @if($flight->airline_logo)
                <img src="{{ $flight->airline_logo }}" alt="{{ $flight->airline_name }}" class="w-8 h-8 rounded object-contain">
            @else
                <div class="w-8 h-8 rounded bg-blue-50 flex items-center justify-center text-sm">✈️</div>
            @endif
            <div>
                <div class="text-sm font-semibold text-[#0F1E3C]">{{ $flight->airline_name }}</div>
                <div class="text-[11px] text-gray-400 font-mono">{{ $flight->flight_number }}</div>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $cls['color'] }}">{{ $cls['label'] }}</span>
    </div>

    {{-- Route --}}
    <div class="flex items-center gap-4 mb-5">
        {{-- Origin --}}
        <div class="text-center min-w-[60px]">
            <div class="font-['Barlow_Condensed'] text-2xl font-bold text-[#0F1E3C] leading-none">
                {{ $flight->originCity?->airport_code ?? '???' }}
            </div>
            <div class="text-[11px] text-gray-400 mt-0.5 truncate max-w-[80px]">
                {{ $flight->originCity?->name[app()->getLocale()] ?? $flight->originCity?->name['ru'] ?? '' }}
            </div>
            <div class="text-sm font-semibold text-[#0F1E3C] mt-1">
                {{ $flight->departure_at->format('H:i') }}
            </div>
        </div>

        {{-- Flight line --}}
        <div class="flex-1 relative">
            <div class="flex items-center justify-center mb-1">
                <span class="text-[10px] text-gray-400 font-medium bg-white px-1.5">{{ $duration }}</span>
            </div>
            <div class="relative h-[2px] bg-gray-200 rounded">
                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-[#1D56CE]"></div>
                <div class="absolute right-0 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-[#1D56CE]"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-[#1D56CE]">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                </div>
            </div>
            <div class="flex items-center justify-center mt-1">
                @if($flight->stops === 0)
                    <span class="text-[10px] font-semibold text-emerald-600">Прямой рейс</span>
                @else
                    <span class="text-[10px] text-gray-400">{{ $flight->stops }} {{ trans_choice('пересадка|пересадки|пересадок', $flight->stops) }}</span>
                @endif
            </div>
        </div>

        {{-- Destination --}}
        <div class="text-center min-w-[60px]">
            <div class="font-['Barlow_Condensed'] text-2xl font-bold text-[#0F1E3C] leading-none">
                {{ $flight->destinationCity?->airport_code ?? '???' }}
            </div>
            <div class="text-[11px] text-gray-400 mt-0.5 truncate max-w-[80px]">
                {{ $flight->destinationCity?->name[app()->getLocale()] ?? $flight->destinationCity?->name['ru'] ?? '' }}
            </div>
            <div class="text-sm font-semibold text-[#0F1E3C] mt-1">
                {{ $flight->arrival_at->format('H:i') }}
            </div>
        </div>
    </div>

    {{-- Date line --}}
    <div class="text-[11px] text-gray-400 text-center mb-4">
        {{ $flight->departure_at->translatedFormat('d F Y') }}
    </div>

    {{-- Footer: Price --}}
    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
        <div>
            <span class="text-[11px] text-gray-400">от </span>
            <span class="font-['Barlow_Condensed'] text-2xl font-bold text-[#0F1E3C]">{{ number_format($flight->price, 0, '.', ' ') }}</span>
            <span class="text-sm font-semibold text-[#0F1E3C]"> $</span>
        </div>
        <a href="{{ route('flights.index', ['flight' => $flight->id]) }}"
           class="px-5 py-2 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-[#1D56CE] to-[#2563EB] hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-200">
            Выбрать
        </a>
    </div>
</div>
