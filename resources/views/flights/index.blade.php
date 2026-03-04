@extends('layouts.app')

@section('title', 'Авиабилеты из Узбекистана — FORRIS TRAVEL')
@section('meta_description', 'Поиск и бронирование авиабилетов из Ташкента и других городов Узбекистана. Эконом, бизнес, первый класс.')

@push('styles')
<style>
    .page-hero { background: linear-gradient(135deg, var(--navy) 0%, #162B52 60%, #1D3A7A 100%); padding: 80px 0 60px; position: relative; overflow: hidden; }
    .page-hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 80% 50%, rgba(29,86,206,0.25) 0%, transparent 60%); }
    .filter-bar { background: #fff; border: 1px solid #E8EDF7; border-radius: 14px; padding: 20px 24px; margin-bottom: 24px; }
    .fl-input { width: 100%; padding: 9px 12px; border: 1px solid #E8EDF7; border-radius: 8px; font-size: 14px; color: #1A1F35; font-family: inherit; }
    .fl-input:focus { outline: none; border-color: var(--blue); }
</style>
@endpush

@section('content')

    {{-- Hero --}}
    <section class="page-hero">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-[var(--gold-light)] text-xs font-semibold uppercase tracking-[3px] mb-3">Поиск</p>
            <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black text-white uppercase leading-tight mb-4">
                Авиабилеты
            </h1>
            <p class="text-white/60 text-lg">Прямые рейсы и рейсы с пересадками из Узбекистана</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Filter bar --}}
        <form method="GET" action="{{ route('flights.index') }}" class="filter-bar">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Откуда</label>
                    <input type="text" name="origin" value="{{ request('origin') }}"
                        placeholder="Ташкент (TAS)" class="fl-input" list="originList">
                    <datalist id="originList">
                        @foreach($cities as $city)
                            <option value="{{ $city->airport_code }}">{{ $city->name['ru'] ?? $city->airport_code }}</option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Куда</label>
                    <input type="text" name="destination" value="{{ request('destination') }}"
                        placeholder="Дубай (DXB)" class="fl-input" list="destList">
                    <datalist id="destList">
                        @foreach($cities as $city)
                            <option value="{{ $city->airport_code }}">{{ $city->name['ru'] ?? $city->airport_code }}</option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Дата</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="fl-input">
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Класс</label>
                    <select name="flight_class" class="fl-input">
                        <option value="">Любой класс</option>
                        <option value="economy" {{ request('flight_class') === 'economy' ? 'selected' : '' }}>Эконом</option>
                        <option value="business" {{ request('flight_class') === 'business' ? 'selected' : '' }}>Бизнес</option>
                        <option value="first" {{ request('flight_class') === 'first' ? 'selected' : '' }}>Первый</option>
                    </select>
                </div>

                <div class="flex items-end gap-3">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer whitespace-nowrap">
                        <input type="checkbox" name="direct" value="1" {{ request('direct') ? 'checked' : '' }} class="accent-blue-600">
                        Прямые
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-[var(--blue)] to-[#2563EB] hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                    Найти рейс
                </button>
            </div>
        </form>

        {{-- Sort + count --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <p class="text-sm text-gray-500">
                Найдено: <strong class="text-[var(--navy)]">{{ $flights->total() }}</strong> рейсов
            </p>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Сортировка:</span>
                <select onchange="window.location = '{{ route('flights.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(location.search)), sort: this.value})"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-[var(--blue)] bg-white">
                    <option value="date" {{ request('sort','date') === 'date' ? 'selected' : '' }}>По дате</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Сначала дешевле</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Сначала дороже</option>
                </select>
            </div>
        </div>

        {{-- Results --}}
        @if($flights->isEmpty())
            <div class="text-center py-24">
                <div class="text-6xl mb-4">✈️</div>
                <h3 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-2">Рейсы не найдены</h3>
                <p class="text-gray-500 mb-6">Попробуйте изменить параметры поиска</p>
                <a href="{{ route('flights.index') }}" class="btn-blue px-6 py-3 rounded-xl font-semibold text-sm inline-block">Сбросить фильтры</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                @foreach($flights as $flight)
                    <x-flight-card :flight="$flight" />
                @endforeach
            </div>

            {{ $flights->links() }}
        @endif
    </div>

@endsection
