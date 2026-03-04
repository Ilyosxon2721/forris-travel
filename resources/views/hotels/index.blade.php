@extends('layouts.app')

@section('title', 'Отели — FORRIS TRAVEL')
@section('meta_description', 'Каталог отелей по всему миру. Бронирование лучших отелей по выгодным ценам.')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg, var(--navy) 0%, #162B52 60%, #1D3A7A 100%); padding: 80px 0 60px; position: relative; overflow: hidden; }
    .page-hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 80% 50%, rgba(29,86,206,0.25) 0%, transparent 60%); }
    .filter-panel { background: #fff; border: 1px solid #E8EDF7; border-radius: 14px; padding: 24px; position: sticky; top: 88px; }
    .filter-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #8A96B0; margin-bottom: 10px; }
    .filter-option { display: flex; align-items: center; gap: 8px; padding: 5px 0; cursor: pointer; font-size: 14px; color: #1A1F35; }
    .filter-option input { cursor: pointer; accent-color: var(--blue); }
    .filter-input { width: 100%; padding: 8px 10px; border: 1px solid #E8EDF7; border-radius: 8px; font-size: 13px; color: #1A1F35; font-family: inherit; }
    .filter-input:focus { outline: none; border-color: var(--blue); }
</style>
@endpush

@section('content')

    <section class="page-hero">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-[var(--gold-light)] text-xs font-semibold uppercase tracking-[3px] mb-3">Каталог</p>
            <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black text-white uppercase leading-tight mb-4">
                Отели
            </h1>
            <p class="text-white/60 text-lg">{{ $hotels->total() }} отелей по всему миру</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex gap-8 items-start">

            {{-- Filter sidebar --}}
            <aside class="hidden lg:block w-72 shrink-0">
                <form method="GET" action="{{ route('hotels.index') }}" id="hotelFilter">
                    <div class="filter-panel">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-['Barlow_Condensed'] text-base font-bold text-[var(--navy)] uppercase">Фильтры</h3>
                            <a href="{{ route('hotels.index') }}" class="text-xs text-[var(--blue)] hover:underline">Сбросить</a>
                        </div>

                        <div class="mb-5">
                            <div class="filter-label">Поиск</div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Название или город..."
                                class="filter-input">
                        </div>

                        <div class="mb-5">
                            <div class="filter-label">Страна</div>
                            @foreach($countries as $country)
                                <label class="filter-option">
                                    <input type="radio" name="country" value="{{ $country->code }}"
                                        {{ request('country') === $country->code ? 'checked' : '' }}
                                        onchange="document.getElementById('hotelFilter').submit()">
                                    <span>{{ $country->flag_emoji }} {{ $country->name['ru'] ?? $country->code }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="mb-5">
                            <div class="filter-label">Звёзды</div>
                            @for($s = 5; $s >= 2; $s--)
                                <label class="filter-option">
                                    <input type="radio" name="stars" value="{{ $s }}"
                                        {{ request('stars') == $s ? 'checked' : '' }}
                                        onchange="document.getElementById('hotelFilter').submit()">
                                    <span class="text-amber-400">{{ str_repeat('★', $s) }}</span>
                                </label>
                            @endfor
                        </div>

                        <div class="mb-5">
                            <div class="filter-label">Макс. цена ($ / ночь)</div>
                            <input type="number" name="price_max" value="{{ request('price_max') }}"
                                placeholder="500" class="filter-input">
                        </div>

                        <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-[var(--blue)] to-[#2563EB] transition-all hover:shadow-lg hover:shadow-blue-500/25">
                            Применить
                        </button>
                    </div>
                </form>
            </aside>

            {{-- Results --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
                    <p class="text-sm text-gray-500">
                        Найдено: <strong class="text-[var(--navy)]">{{ $hotels->total() }}</strong> отелей
                    </p>
                    <select onchange="window.location = '{{ route('hotels.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(location.search)), sort: this.value})"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[var(--blue)] bg-white">
                        <option value="rating" {{ request('sort','rating') === 'rating' ? 'selected' : '' }}>По рейтингу</option>
                        <option value="stars" {{ request('sort') === 'stars' ? 'selected' : '' }}>По звёздам</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Сначала дешевле</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Сначала дороже</option>
                    </select>
                </div>

                @if($hotels->isEmpty())
                    <div class="text-center py-24">
                        <div class="text-6xl mb-4">🏨</div>
                        <h3 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-2">Отели не найдены</h3>
                        <a href="{{ route('hotels.index') }}" class="btn-blue px-6 py-3 rounded-xl font-semibold text-sm inline-block mt-4">Сбросить фильтры</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach($hotels as $hotel)
                            <x-hotel-card :hotel="$hotel" />
                        @endforeach
                    </div>
                    {{ $hotels->links() }}
                @endif
            </div>
        </div>
    </div>

@endsection
