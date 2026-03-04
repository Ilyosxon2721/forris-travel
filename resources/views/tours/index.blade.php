@extends('layouts.app')

@section('title', 'Туры из Узбекистана — FORRIS TRAVEL')
@section('meta_description', 'Каталог туров из Ташкента. Пляжный отдых, экскурсии, горнолыжные туры. Подберите тур по цене, направлению и типу отдыха.')

@push('styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, var(--navy) 0%, #162B52 60%, #1D3A7A 100%);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 80% 50%, rgba(29,86,206,0.25) 0%, transparent 60%);
    }
    .filter-panel {
        background: #fff;
        border: 1px solid #E8EDF7;
        border-radius: 14px;
        padding: 24px;
        position: sticky;
        top: 88px;
    }
    .filter-section { margin-bottom: 24px; }
    .filter-section:last-child { margin-bottom: 0; }
    .filter-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #8A96B0;
        margin-bottom: 10px;
    }
    .filter-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 0;
        cursor: pointer;
        font-size: 14px;
        color: #1A1F35;
    }
    .filter-option input { cursor: pointer; accent-color: var(--blue); }
    .range-wrap { display: flex; gap: 8px; }
    .range-input {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #E8EDF7;
        border-radius: 8px;
        font-size: 13px;
        color: #1A1F35;
    }
    .range-input:focus { outline: none; border-color: var(--blue); }
</style>
@endpush

@section('content')

    {{-- Hero --}}
    <section class="page-hero">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-[var(--gold-light)] text-xs font-semibold uppercase tracking-[3px] mb-3">Каталог</p>
            <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black text-white uppercase leading-tight mb-4">
                Все туры
            </h1>
            <p class="text-white/60 text-lg max-w-lg">Выбирайте из {{ $tours->total() }} туров по всему миру</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex gap-8 items-start">

            {{-- ── Filter sidebar ── --}}
            <aside class="hidden lg:block w-72 shrink-0">
                <form method="GET" action="{{ route('tours.index') }}" id="filterForm">
                    <div class="filter-panel">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-['Barlow_Condensed'] text-base font-bold text-[var(--navy)] uppercase">Фильтры</h3>
                            <a href="{{ route('tours.index') }}" class="text-xs text-[var(--blue)] hover:underline">Сбросить</a>
                        </div>

                        {{-- Search --}}
                        <div class="filter-section">
                            <div class="filter-label">Поиск</div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Название тура..."
                                class="range-input" style="width:100%;">
                        </div>

                        {{-- Country --}}
                        <div class="filter-section">
                            <div class="filter-label">Направление</div>
                            @foreach($countries as $country)
                                <label class="filter-option">
                                    <input type="radio" name="country" value="{{ $country->code }}"
                                        {{ request('country') === $country->code ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()">
                                    <span>{{ $country->flag_emoji }} {{ $country->name['ru'] ?? $country->code }}</span>
                                </label>
                            @endforeach
                        </div>

                        {{-- Type --}}
                        <div class="filter-section">
                            <div class="filter-label">Тип тура</div>
                            @foreach($tourTypes as $val => $label)
                                <label class="filter-option">
                                    <input type="radio" name="type" value="{{ $val }}"
                                        {{ request('type') === $val ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>

                        {{-- Stars --}}
                        <div class="filter-section">
                            <div class="filter-label">Звёзды отеля</div>
                            @for($s = 5; $s >= 3; $s--)
                                <label class="filter-option">
                                    <input type="radio" name="stars" value="{{ $s }}"
                                        {{ request('stars') == $s ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()">
                                    <span>{{ str_repeat('★', $s) }}</span>
                                </label>
                            @endfor
                        </div>

                        {{-- Nights --}}
                        <div class="filter-section">
                            <div class="filter-label">Ночей</div>
                            <select name="nights" class="range-input" style="width:100%;" onchange="document.getElementById('filterForm').submit()">
                                <option value="">Любое количество</option>
                                @foreach([3,5,7,10,14] as $n)
                                    <option value="{{ $n }}" {{ request('nights') == $n ? 'selected' : '' }}>{{ $n }} ночей</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Price --}}
                        <div class="filter-section">
                            <div class="filter-label">Цена ($ / чел)</div>
                            <div class="range-wrap">
                                <input type="number" name="price_min" value="{{ request('price_min') }}"
                                    placeholder="от" class="range-input">
                                <input type="number" name="price_max" value="{{ request('price_max') }}"
                                    placeholder="до" class="range-input">
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 py-3 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-[var(--blue)] to-[#2563EB] hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                            Применить
                        </button>
                    </div>
                </form>
            </aside>

            {{-- ── Results ── --}}
            <div class="flex-1 min-w-0">

                {{-- Sort bar --}}
                <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
                    <p class="text-sm text-gray-500">
                        Найдено: <strong class="text-[var(--navy)]">{{ $tours->total() }}</strong> туров
                    </p>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500">Сортировка:</span>
                        <select onchange="window.location = '{{ route('tours.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(location.search)), sort: this.value})"
                            class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[var(--blue)] bg-white">
                            <option value="popular" {{ request('sort','popular') === 'popular' ? 'selected' : '' }}>Популярные</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Сначала дешевле</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Сначала дороже</option>
                            <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>По рейтингу</option>
                        </select>
                    </div>
                </div>

                @if($tours->isEmpty())
                    <div class="text-center py-24">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-2">Туры не найдены</h3>
                        <p class="text-gray-500 mb-6">Попробуйте изменить параметры поиска</p>
                        <a href="{{ route('tours.index') }}" class="btn-blue px-6 py-3 rounded-xl font-semibold text-sm inline-block">Сбросить фильтры</a>
                    </div>
                @else
                    {{-- Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach($tours as $tour)
                            <x-tour-card :tour="$tour" />
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    {{ $tours->links() }}
                @endif
            </div>
        </div>
    </div>

@endsection
