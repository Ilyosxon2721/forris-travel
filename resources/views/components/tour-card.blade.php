@props(['tour'])

@php
    $t = $tour->translation;
    $img = $tour->mainImage;
    $isNew = $tour->created_at->isAfter(now()->subDays(7));
    $reviewsCount = $tour->reviews_count ?? $tour->reviews->count();
    $avgRating = $tour->reviews_avg_rating ?? ($reviewsCount > 0 ? $tour->reviews->avg('rating') : null);

    $tourTypes = [
        'beach' => ['label' => 'Пляжный', 'icon' => '🏖️'],
        'excursion' => ['label' => 'Экскурсия', 'icon' => '🏛️'],
        'ski' => ['label' => 'Горнолыжный', 'icon' => '⛷️'],
        'medical' => ['label' => 'Лечебный', 'icon' => '🏥'],
        'adventure' => ['label' => 'Приключения', 'icon' => '🧗'],
        'honeymoon' => ['label' => 'Свадебный', 'icon' => '💍'],
    ];

    $mealTypes = [
        'ai' => 'AI', 'uai' => 'UAI', 'bb' => 'BB', 'hb' => 'HB', 'fb' => 'FB', 'ro' => 'RO',
    ];

    $typeInfo = $tourTypes[$tour->tour_type] ?? ['label' => $tour->tour_type, 'icon' => '🌍'];
@endphp

<div class="group relative rounded-xl overflow-hidden bg-white border border-gray-100 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(15,30,60,0.12)]"
     x-data="{ wishlist: false }">

    {{-- Image --}}
    <a href="{{ route('tours.show', $tour->slug) }}" class="block relative h-56 overflow-hidden">
        @if($img)
            <img src="{{ asset('storage/' . $img->image_path) }}"
                 alt="{{ $t?->title }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 loading="lazy">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#162B52] to-[#1D56CE] flex items-center justify-center">
                <span class="text-5xl opacity-30">🌍</span>
            </div>
        @endif

        {{-- Overlay gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>

        {{-- Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($tour->is_hot)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider text-white bg-gradient-to-r from-red-500 to-red-600 shadow-lg shadow-red-500/30">
                    🔥 HOT
                </span>
            @endif
            @if($isNew)
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider text-white bg-gradient-to-r from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/30">
                    NEW
                </span>
            @endif
            @if($tour->price_to && $tour->price_to > $tour->price_from)
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider text-white bg-gradient-to-r from-amber-500 to-amber-600 shadow-lg shadow-amber-500/30">
                    SALE
                </span>
            @endif
        </div>

        {{-- Wishlist button --}}
        <button @click.prevent="wishlist = !wishlist"
                class="absolute top-3 right-3 w-9 h-9 rounded-full flex items-center justify-center transition-all duration-200"
                :class="wishlist ? 'bg-red-500 text-white shadow-lg shadow-red-500/30' : 'bg-white/80 backdrop-blur text-gray-600 hover:bg-white hover:text-red-500'">
            <svg class="w-4.5 h-4.5" :fill="wishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>

        {{-- Price tag --}}
        <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg shadow-lg">
            <span class="text-[11px] text-gray-500">от </span>
            <span class="font-['Barlow_Condensed'] text-xl font-bold text-[#0F1E3C]">{{ number_format($tour->price_from, 0, '.', ' ') }}</span>
            <span class="text-sm font-semibold text-[#0F1E3C]">$</span>
            <span class="text-[11px] text-gray-400"> / чел</span>
        </div>
    </a>

    {{-- Content --}}
    <div class="p-5">
        {{-- Country + Nights --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <span>{{ $tour->country?->flag_emoji }}</span>
            <span>{{ $tour->country?->name[app()->getLocale()] ?? $tour->country?->name['ru'] ?? '' }}</span>
            <span class="text-gray-300">|</span>
            <span>{{ $tour->duration_nights }} ночей</span>
        </div>

        {{-- Title --}}
        <a href="{{ route('tours.show', $tour->slug) }}">
            <h3 class="font-['Barlow_Condensed'] text-lg font-semibold text-[#0F1E3C] uppercase leading-tight mb-2 group-hover:text-[#1D56CE] transition-colors duration-200 line-clamp-2">
                {{ $t?->title ?? 'Тур' }}
            </h3>
        </a>

        {{-- Description excerpt --}}
        @if($t?->description)
            <p class="text-sm text-gray-500 leading-relaxed mb-3 line-clamp-2">
                {{ Str::limit(strip_tags($t->description), 100) }}
            </p>
        @endif

        {{-- Tags --}}
        <div class="flex flex-wrap items-center gap-1.5 mb-4">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold">
                ✈️ Перелёт
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                🍽️ {{ $mealTypes[$tour->meal_type] ?? $tour->meal_type }}
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                {{ $typeInfo['icon'] }} {{ $typeInfo['label'] }}
            </span>
        </div>

        {{-- Rating + Stars --}}
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-1">
                @for($i = 1; $i <= 5; $i++)
                    <span class="text-sm {{ $i <= $tour->stars ? 'text-amber-400' : 'text-gray-200' }}">★</span>
                @endfor
            </div>
            @if($avgRating)
                <div class="flex items-center gap-1.5">
                    <span class="bg-[#1D56CE] text-white text-[11px] font-bold px-1.5 py-0.5 rounded">{{ number_format($avgRating, 1) }}</span>
                    <span class="text-[11px] text-gray-400">{{ $reviewsCount }} отзывов</span>
                </div>
            @endif
        </div>

        {{-- CTA --}}
        <a href="{{ route('tours.show', $tour->slug) }}"
           class="block w-full text-center py-2.5 rounded-lg text-sm font-semibold tracking-wide transition-all duration-200 bg-gradient-to-r from-[#1D56CE] to-[#2563EB] text-white hover:shadow-lg hover:shadow-blue-500/25">
            Забронировать
        </a>
    </div>
</div>
