@extends('layouts.app')

@php
    $t = $tour->translation;
    $mainImg = $tour->images->firstWhere('is_main', true) ?? $tour->images->first();
    $mealLabels = ['ai'=>'All Inclusive','uai'=>'Ultra All Inclusive','bb'=>'Завтрак (BB)','hb'=>'Полупансион (HB)','fb'=>'Полный пансион (FB)','ro'=>'Без питания (RO)'];
@endphp

@section('title', ($t?->title ?? 'Тур') . ' — FORRIS TRAVEL')
@section('meta_description', Str::limit(strip_tags($t?->description ?? ''), 160))
@section('og_title',       ($t?->title ?? 'Тур') . ' — FORRIS TRAVEL')
@section('og_description', Str::limit(strip_tags($t?->description ?? ''), 200))
@section('og_image',       $mainImg ? $mainImg->image_url : asset('images/og-default.jpg'))
@section('og_type', 'product')
@section('canonical', route('tours.show', $tour->slug))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "{{ addslashes($t?->title ?? '') }}",
    "description": "{{ addslashes(Str::limit(strip_tags($t?->description ?? ''), 300)) }}",
    "url": "{{ route('tours.show', $tour->slug) }}",
    @if($mainImg)
    "image": "{{ $mainImg->image_url }}",
    @endif
    "offers": {
        "@type": "AggregateOffer",
        "priceCurrency": "USD",
        "lowPrice": "{{ $tour->dates->min('price') ?? $tour->price_from }}",
        "availability": "{{ $tour->dates->where('seats_available', '>', 0)->count() > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
    }
    @if($tour->reviews->count())
    ,"aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "{{ number_format($tour->reviews->avg('rating'), 1) }}",
        "reviewCount": "{{ $tour->reviews->count() }}"
    }
    @endif
}
</script>
@endpush

@push('styles')
<style>
    .gallery-main { height: 480px; border-radius: 16px; overflow: hidden; position: relative; }
    .gallery-main img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-thumbs { display: flex; gap: 10px; margin-top: 10px; overflow-x: auto; }
    .gallery-thumb { width: 100px; height: 68px; border-radius: 8px; overflow: hidden; cursor: pointer; flex-shrink: 0; border: 2px solid transparent; transition: border-color 0.2s; }
    .gallery-thumb.active { border-color: var(--blue); }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .info-card { background: #fff; border: 1px solid #E8EDF7; border-radius: 14px; padding: 24px; }
    .spec-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #F0F4FF; font-size: 14px; }
    .spec-row:last-child { border-bottom: none; }
    .spec-label { color: #8A96B0; }
    .spec-value { font-weight: 600; color: #1A1F35; }
    .date-card {
        border: 1px solid #E8EDF7;
        border-radius: 10px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: all 0.2s;
    }
    .date-card:hover, .date-card.selected { border-color: var(--blue); background: #F0F5FF; }
</style>
@endpush

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <a href="{{ route('tours.index') }}" class="hover:text-[var(--blue)]">Туры</a>
                @if($tour->country)
                    <span>/</span>
                    <a href="{{ route('tours.index', ['country' => $tour->country->code]) }}" class="hover:text-[var(--blue)]">{{ $tour->country->name['ru'] ?? '' }}</a>
                @endif
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">{{ $t?->title }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            {{-- ── Left column ── --}}
            <div class="lg:col-span-2">

                {{-- Gallery --}}
                @if($tour->images->count())
                <div x-data="{ active: '{{ asset('storage/' . ($mainImg?->image_path ?? '')) }}' }" class="mb-8">
                    <div class="gallery-main">
                        <img :src="active" alt="{{ $t?->title }}" class="w-full h-full object-cover">
                        @if($tour->is_hot)
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1.5 bg-red-500 text-white text-sm font-bold uppercase rounded-lg">🔥 Hot Deal</span>
                            </div>
                        @endif
                    </div>
                    @if($tour->images->count() > 1)
                    <div class="gallery-thumbs mt-3 pb-1">
                        @foreach($tour->images as $img)
                            <div class="gallery-thumb {{ $img->is_main ? 'active' : '' }}"
                                 @click="active = '{{ asset('storage/' . $img->image_path) }}'">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @else
                <div class="gallery-main mb-8 bg-gradient-to-br from-[#162B52] to-[#1D56CE] flex items-center justify-center">
                    <span class="text-8xl opacity-20">🌍</span>
                </div>
                @endif

                {{-- Title --}}
                <div class="mb-6">
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                        <span>{{ $tour->country?->flag_emoji }} {{ $tour->country?->name['ru'] ?? '' }}</span>
                        <span>·</span>
                        <span>{{ $tour->duration_nights }} ночей</span>
                        @if($tour->stars)
                            <span>·</span>
                            <span>{{ str_repeat('★', $tour->stars) }}</span>
                        @endif
                    </div>
                    <h1 class="font-['Barlow_Condensed'] text-3xl sm:text-4xl font-black text-[var(--navy)] uppercase leading-tight">
                        {{ $t?->title ?? 'Тур' }}
                    </h1>
                </div>

                {{-- Tabs: Описание / Программа / Включено --}}
                <div x-data="{ tab: 'desc' }" class="mb-8">
                    <div class="flex gap-0 border-b-2 border-gray-100 mb-6">
                        @foreach(['desc' => 'Описание', 'itinerary' => 'Программа', 'included' => 'Включено'] as $key => $label)
                            <button @click="tab = '{{ $key }}'"
                                class="py-3 px-5 font-['Barlow_Condensed'] text-sm font-bold uppercase tracking-wider border-b-2 -mb-[2px] transition-all"
                                :class="tab === '{{ $key }}' ? 'border-[var(--blue)] text-[var(--blue)]' : 'border-transparent text-gray-400 hover:text-gray-600'">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div x-show="tab === 'desc'" class="prose prose-blue max-w-none text-gray-600 leading-relaxed">
                        {!! nl2br(e($t?->description ?? 'Описание готовится...')) !!}
                    </div>

                    <div x-show="tab === 'itinerary'" style="display:none;">
                        @if($t?->itinerary)
                            <div class="prose max-w-none text-gray-600 leading-relaxed">
                                {!! nl2br(e($t->itinerary)) !!}
                            </div>
                        @else
                            <p class="text-gray-400 italic">Программа тура уточняется.</p>
                        @endif
                    </div>

                    <div x-show="tab === 'included'" style="display:none;">
                        <div class="grid sm:grid-cols-2 gap-6">
                            @if($t?->included)
                                <div>
                                    <h4 class="font-['Barlow_Condensed'] text-base font-bold text-[var(--navy)] uppercase mb-3 flex items-center gap-2">
                                        <span class="text-emerald-500">✓</span> В стоимость включено
                                    </h4>
                                    <div class="text-sm text-gray-600 leading-relaxed">{!! nl2br(e($t->included)) !!}</div>
                                </div>
                            @endif
                            @if($t?->excluded)
                                <div>
                                    <h4 class="font-['Barlow_Condensed'] text-base font-bold text-[var(--navy)] uppercase mb-3 flex items-center gap-2">
                                        <span class="text-red-400">✗</span> Не включено
                                    </h4>
                                    <div class="text-sm text-gray-600 leading-relaxed">{!! nl2br(e($t->excluded)) !!}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Dates --}}
                @if($tour->dates->count())
                <div class="mb-8">
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-4">Даты вылета</h2>
                    <div class="space-y-3">
                        @foreach($tour->dates->take(5) as $date)
                            <div class="date-card">
                                <div>
                                    <div class="font-semibold text-[var(--navy)] text-sm">
                                        {{ $date->departure_date->translatedFormat('d F Y') }}
                                        @if($date->departure_airport)
                                            <span class="text-gray-400 font-normal">· {{ $date->departure_airport }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        {{ $date->duration_nights ?? $tour->duration_nights }} ночей
                                        · Мест: {{ $date->seats_available }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)]">
                                        {{ number_format($date->price, 0, '.', ' ') }} $
                                    </div>
                                    <div class="text-xs text-gray-400">/ чел</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Reviews --}}
                @if($tour->reviews->count())
                <div>
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-4">Отзывы</h2>
                    <div class="space-y-4">
                        @foreach($tour->reviews as $review)
                            <div class="info-card">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-9 h-9 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($review->user?->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-[var(--navy)]">{{ $review->user?->name ?? 'Клиент' }}</div>
                                        <div class="text-amber-400 text-xs">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                                    </div>
                                    <div class="ml-auto text-xs text-gray-400">{{ $review->created_at->translatedFormat('d F Y') }}</div>
                                </div>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- ── Right sidebar ── --}}
            <div class="lg:col-span-1">

                {{-- Price block --}}
                <div class="info-card mb-5 sticky top-20">
                    <div class="mb-4">
                        <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Стоимость от</div>
                        <div class="font-['Barlow_Condensed'] text-4xl font-black text-[var(--navy)] leading-none">
                            {{ number_format($tour->price_from, 0, '.', ' ') }} $
                        </div>
                        <div class="text-sm text-gray-400 mt-1">на человека</div>
                    </div>

                    <a href="{{ route('home') }}"
                       class="block w-full text-center py-3.5 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-widest text-white mb-3 transition-all"
                       style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);"
                       onmouseover="this.style.boxShadow='0 8px 24px rgba(201,147,42,0.4)'"
                       onmouseout="this.style.boxShadow='none'">
                        Забронировать
                    </a>

                    <a href="tel:+998901234567"
                       class="block w-full text-center py-3 rounded-xl font-semibold text-sm text-[var(--navy)] border-2 border-[#E8EDF7] hover:border-[var(--blue)] transition-all">
                        📞 Позвонить
                    </a>

                    <div class="mt-4 pt-4 border-t border-[#F0F4FF] space-y-2">
                        <div class="spec-row">
                            <span class="spec-label">Страна</span>
                            <span class="spec-value">{{ $tour->country?->name['ru'] ?? '—' }}</span>
                        </div>
                        <div class="spec-row">
                            <span class="spec-label">Продолжительность</span>
                            <span class="spec-value">{{ $tour->duration_nights }} ночей</span>
                        </div>
                        <div class="spec-row">
                            <span class="spec-label">Питание</span>
                            <span class="spec-value">{{ $mealLabels[$tour->meal_type] ?? $tour->meal_type }}</span>
                        </div>
                        @if($tour->stars)
                            <div class="spec-row">
                                <span class="spec-label">Отель</span>
                                <span class="spec-value text-amber-400">{{ str_repeat('★', $tour->stars) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Related tours --}}
        @if($related->count())
        <section class="mt-16 pt-10 border-t border-[#E8EDF7]">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-6">Похожие туры</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($related as $rel)
                    <x-tour-card :tour="$rel" />
                @endforeach
            </div>
        </section>
        @endif
    </div>

@endsection
