@extends('layouts.app')

@php
    $ht = $hotel->translation;
    $mainImg = $hotel->images->firstWhere('is_main', true) ?? $hotel->images->first();
    $minPrice = $hotel->rooms->min('price_per_night');
@endphp

@section('title', ($ht?->name ?? 'Отель') . ' — FORRIS TRAVEL')
@section('meta_description', Str::limit(strip_tags($ht?->description ?? ''), 160))
@section('og_title',       ($ht?->name ?? 'Отель') . ' — FORRIS TRAVEL')
@section('og_description', Str::limit(strip_tags($ht?->description ?? ''), 200))
@section('og_image',       $mainImg ? $mainImg->image_url : asset('images/og-default.jpg'))
@section('canonical', route('hotels.show', $hotel->slug))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Hotel",
    "name": "{{ addslashes($ht?->name ?? '') }}",
    "description": "{{ addslashes(Str::limit(strip_tags($ht?->description ?? ''), 300)) }}",
    "url": "{{ route('hotels.show', $hotel->slug) }}",
    @if($mainImg)
    "image": "{{ $mainImg->image_url }}",
    @endif
    "starRating": { "@type": "Rating", "ratingValue": "{{ $hotel->stars }}" },
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "{{ $hotel->city?->name['ru'] ?? '' }}",
        "addressCountry": "{{ $hotel->city?->country?->code ?? '' }}"
    }
    @if($hotel->reviews->count())
    ,"aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "{{ number_format($hotel->reviews->avg('rating'), 1) }}",
        "reviewCount": "{{ $hotel->reviews->count() }}"
    }
    @endif
    @if($minPrice)
    ,"priceRange": "от {{ $minPrice }} $ / ночь"
    @endif
}
</script>
@endpush

@push('styles')
<style>
    .gallery-main { height: 460px; border-radius: 16px; overflow: hidden; }
    .gallery-main img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-thumbs { display: flex; gap: 10px; margin-top: 10px; overflow-x: auto; }
    .gallery-thumb { width: 100px; height: 68px; border-radius: 8px; overflow: hidden; cursor: pointer; flex-shrink: 0; border: 2px solid transparent; transition: border-color 0.2s; }
    .gallery-thumb.active { border-color: var(--blue); }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .info-card { background: #fff; border: 1px solid #E8EDF7; border-radius: 14px; padding: 24px; }
    .room-card { border: 1px solid #E8EDF7; border-radius: 12px; padding: 18px; display: flex; align-items: center; justify-content: space-between; gap: 16px; transition: border-color 0.2s; }
    .room-card:hover { border-color: var(--blue); }
</style>
@endpush

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <a href="{{ route('hotels.index') }}" class="hover:text-[var(--blue)]">Отели</a>
                @if($hotel->city?->country)
                    <span>/</span>
                    <a href="{{ route('hotels.index', ['country' => $hotel->city->country->code]) }}" class="hover:text-[var(--blue)]">{{ $hotel->city->country->name['ru'] ?? '' }}</a>
                @endif
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">{{ $ht?->name }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            {{-- Left --}}
            <div class="lg:col-span-2">

                {{-- Gallery --}}
                @if($hotel->images->count())
                <div x-data="{ active: '{{ asset('storage/' . ($mainImg?->image_path ?? '')) }}' }" class="mb-8">
                    <div class="gallery-main">
                        <img :src="active" alt="{{ $ht?->name }}" class="w-full h-full object-cover">
                    </div>
                    @if($hotel->images->count() > 1)
                    <div class="gallery-thumbs">
                        @foreach($hotel->images as $img)
                            <div class="gallery-thumb {{ $img->is_main ? 'active' : '' }}"
                                 @click="active = '{{ asset('storage/' . $img->image_path) }}'">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                {{-- Title --}}
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-amber-400">{{ str_repeat('★', $hotel->stars) }}</span>
                        @if($hotel->rating)
                            <span class="bg-[var(--blue)] text-white text-xs font-bold px-2 py-0.5 rounded">{{ number_format($hotel->rating, 1) }}</span>
                        @endif
                        @if($hotel->is_featured)
                            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded uppercase">TOP</span>
                        @endif
                    </div>
                    <h1 class="font-['Barlow_Condensed'] text-3xl sm:text-4xl font-black text-[var(--navy)] uppercase leading-tight mb-2">
                        {{ $ht?->name ?? 'Отель' }}
                    </h1>
                    @if($hotel->address)
                        <p class="text-gray-500 text-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $hotel->address }}, {{ $hotel->city?->name['ru'] ?? '' }}
                        </p>
                    @endif
                </div>

                {{-- Description --}}
                @if($ht?->description)
                <div class="mb-8">
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-3">Об отеле</h2>
                    <div class="text-gray-600 leading-relaxed text-sm">{!! nl2br(e($ht->description)) !!}</div>
                </div>
                @endif

                {{-- Amenities --}}
                @if($ht?->amenities)
                <div class="mb-8">
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-4">Удобства</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $ht->amenities) as $a)
                            <span class="px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">{{ trim($a) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Rooms --}}
                @if($hotel->rooms->count())
                <div class="mb-8">
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-4">Номера</h2>
                    <div class="space-y-3">
                        @foreach($hotel->rooms as $room)
                            <div class="room-card">
                                <div>
                                    <div class="font-semibold text-[var(--navy)] text-sm mb-0.5">{{ $room->room_type }}</div>
                                    <div class="text-xs text-gray-500">До {{ $room->capacity }} гостей</div>
                                    @if($room->amenities)
                                        <div class="flex flex-wrap gap-1 mt-2">
                                            @foreach(array_slice(explode(',', $room->amenities), 0, 4) as $a)
                                                <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded">{{ trim($a) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="font-['Barlow_Condensed'] text-2xl font-black text-[var(--navy)]">{{ number_format($room->price_per_night, 0) }} $</div>
                                    <div class="text-xs text-gray-400">/ ночь</div>
                                    <a href="{{ route('home') }}" class="mt-2 block px-4 py-1.5 rounded-lg text-xs font-semibold text-white bg-gradient-to-r from-[var(--blue)] to-[#2563EB]">
                                        Выбрать
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Reviews --}}
                @if($hotel->reviews->count())
                <div>
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-4">Отзывы</h2>
                    <div class="space-y-4">
                        @foreach($hotel->reviews as $review)
                            <div class="info-card">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-9 h-9 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($review->user?->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-[var(--navy)]">{{ $review->user?->name ?? 'Гость' }}</div>
                                        <div class="text-amber-400 text-xs">{{ str_repeat('★', $review->rating) }}</div>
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

            {{-- Sidebar --}}
            <div>
                <div class="info-card sticky top-20">
                    <div class="mb-4">
                        <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Цена от</div>
                        <div class="font-['Barlow_Condensed'] text-4xl font-black text-[var(--navy)] leading-none">
                            {{ $minPrice ? number_format($minPrice, 0) . ' $' : 'По запросу' }}
                        </div>
                        @if($minPrice)
                            <div class="text-sm text-gray-400 mt-1">за ночь</div>
                        @endif
                    </div>

                    <a href="{{ route('home') }}"
                       class="block w-full text-center py-3.5 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-widest text-white mb-3"
                       style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);">
                        Забронировать
                    </a>

                    <a href="tel:+998901234567"
                       class="block w-full text-center py-3 rounded-xl font-semibold text-sm text-[var(--navy)] border-2 border-[#E8EDF7] hover:border-[var(--blue)] transition-all">
                        📞 Позвонить
                    </a>

                    <div class="mt-4 pt-4 border-t border-[#F0F4FF] space-y-2 text-sm">
                        @foreach([
                            'Страна'    => $hotel->city?->country?->name['ru'] ?? '—',
                            'Город'     => $hotel->city?->name['ru'] ?? '—',
                            'Звёзды'    => str_repeat('★', $hotel->stars),
                            'Рейтинг'   => $hotel->rating ? number_format($hotel->rating, 1) . ' / 5' : '—',
                            'Отзывов'   => $hotel->reviews_count,
                        ] as $label => $value)
                            <div class="flex justify-between">
                                <span class="text-gray-400">{{ $label }}</span>
                                <span class="font-semibold text-[var(--navy)] {{ $label === 'Звёзды' ? 'text-amber-400' : '' }}">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Related --}}
        @if($related->count())
        <section class="mt-16 pt-10 border-t border-[#E8EDF7]">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-6">Похожие отели</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($related as $rel)
                    <x-hotel-card :hotel="$rel" />
                @endforeach
            </div>
        </section>
        @endif
    </div>

@endsection
