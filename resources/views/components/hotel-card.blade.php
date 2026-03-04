@props(['hotel'])

@php
    $ht = $hotel->translation;
    $himg = $hotel->mainImage;
    $minPrice = $hotel->rooms_min_price ?? ($hotel->rooms->count() ? $hotel->rooms->min('price_per_night') : null);
    $ratingLabel = match(true) {
        $hotel->rating >= 4.5 => 'Превосходно',
        $hotel->rating >= 4.0 => 'Отлично',
        $hotel->rating >= 3.5 => 'Очень хорошо',
        $hotel->rating >= 3.0 => 'Хорошо',
        default => 'Нормально',
    };
@endphp

<div class="group relative rounded-xl overflow-hidden bg-white border border-gray-100 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(15,30,60,0.12)]">

    {{-- Image --}}
    <a href="{{ route('hotels.show', $hotel->slug) }}" class="block relative h-52 overflow-hidden">
        @if($himg)
            <img src="{{ asset('storage/' . $himg->image_path) }}"
                 alt="{{ $ht?->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 loading="lazy">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#162B52] to-[#1D56CE] flex items-center justify-center">
                <span class="text-5xl opacity-30">🏨</span>
            </div>
        @endif

        {{-- Gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

        {{-- Stars overlay --}}
        <div class="absolute bottom-3 left-3 flex items-center gap-0.5">
            @for($i = 0; $i < $hotel->stars; $i++)
                <span class="text-amber-400 text-sm drop-shadow-[0_1px_2px_rgba(0,0,0,0.5)]">★</span>
            @endfor
        </div>

        {{-- Featured badge --}}
        @if($hotel->is_featured)
            <div class="absolute top-3 left-3">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider text-white bg-gradient-to-r from-[#C9932A] to-[#F0B943] shadow-lg shadow-amber-500/30">
                    TOP
                </span>
            </div>
        @endif

        {{-- Rating badge --}}
        @if($hotel->rating)
            <div class="absolute top-3 right-3 flex items-center gap-2 bg-white/95 backdrop-blur-sm rounded-lg px-2.5 py-1.5 shadow-lg">
                <span class="bg-[#1D56CE] text-white text-xs font-bold px-1.5 py-0.5 rounded">{{ number_format($hotel->rating, 1) }}</span>
                <div class="text-right">
                    <div class="text-[11px] font-semibold text-[#0F1E3C] leading-none">{{ $ratingLabel }}</div>
                    <div class="text-[10px] text-gray-400">{{ $hotel->reviews_count }} отзывов</div>
                </div>
            </div>
        @endif
    </a>

    {{-- Content --}}
    <div class="p-5">
        {{-- Name --}}
        <a href="{{ route('hotels.show', $hotel->slug) }}">
            <h3 class="font-['Barlow_Condensed'] text-lg font-semibold text-[#0F1E3C] uppercase leading-tight mb-1.5 group-hover:text-[#1D56CE] transition-colors duration-200 line-clamp-1">
                {{ $ht?->name ?? 'Отель' }}
            </h3>
        </a>

        {{-- Location --}}
        <div class="flex items-center gap-1.5 text-sm text-gray-500 mb-4">
            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="truncate">{{ $hotel->city?->name[app()->getLocale()] ?? $hotel->city?->name['ru'] ?? '' }}, {{ $hotel->city?->country?->name[app()->getLocale()] ?? $hotel->city?->country?->name['ru'] ?? '' }}</span>
        </div>

        {{-- Price + CTA --}}
        <div class="flex items-center justify-between">
            @if($minPrice)
                <div>
                    <span class="text-[11px] text-gray-400">от </span>
                    <span class="font-['Barlow_Condensed'] text-2xl font-bold text-[#0F1E3C]">{{ number_format($minPrice, 0, '.', ' ') }}</span>
                    <span class="text-sm font-semibold text-[#0F1E3C]"> $</span>
                    <span class="text-[11px] text-gray-400"> / ночь</span>
                </div>
            @else
                <div class="text-sm text-gray-400">Цена по запросу</div>
            @endif

            <a href="{{ route('hotels.show', $hotel->slug) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold text-[#1D56CE] bg-blue-50 hover:bg-blue-100 transition-colors duration-200">
                Подробнее
            </a>
        </div>
    </div>
</div>
