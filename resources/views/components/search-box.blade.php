@props(['class' => ''])

<div x-data="searchBox()" class="rounded-2xl overflow-hidden {{ $class }}"
     style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.12);">

    {{-- Tabs --}}
    <div class="flex border-b border-white/10">
        <button @click="tab = 'tours'" class="flex-1 py-4 px-4 text-sm font-semibold tracking-wide transition-all duration-200 relative"
                :class="tab === 'tours' ? 'text-white' : 'text-white/50 hover:text-white/70'">
            <span class="relative z-10 flex items-center justify-center gap-2">
                <span class="text-base">🌍</span> Туры
            </span>
            <div x-show="tab === 'tours'" class="absolute bottom-0 left-4 right-4 h-0.5 bg-gradient-to-r from-[#C9932A] to-[#F0B943] rounded-full" x-transition></div>
        </button>
        <button @click="tab = 'flights'" class="flex-1 py-4 px-4 text-sm font-semibold tracking-wide transition-all duration-200 relative"
                :class="tab === 'flights' ? 'text-white' : 'text-white/50 hover:text-white/70'">
            <span class="relative z-10 flex items-center justify-center gap-2">
                <span class="text-base">✈️</span> Авиабилеты
            </span>
            <div x-show="tab === 'flights'" class="absolute bottom-0 left-4 right-4 h-0.5 bg-gradient-to-r from-[#C9932A] to-[#F0B943] rounded-full" x-transition></div>
        </button>
        <button @click="tab = 'hotels'" class="flex-1 py-4 px-4 text-sm font-semibold tracking-wide transition-all duration-200 relative"
                :class="tab === 'hotels' ? 'text-white' : 'text-white/50 hover:text-white/70'">
            <span class="relative z-10 flex items-center justify-center gap-2">
                <span class="text-base">🏨</span> Отели
            </span>
            <div x-show="tab === 'hotels'" class="absolute bottom-0 left-4 right-4 h-0.5 bg-gradient-to-r from-[#C9932A] to-[#F0B943] rounded-full" x-transition></div>
        </button>
    </div>

    <div class="p-6">
        {{-- Tours form --}}
        <form x-show="tab === 'tours'" action="{{ route('tours.index') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0">

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Направление</label>
                <input type="text" name="search" placeholder="Страна или город..."
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm placeholder-white/35 focus:outline-none focus:border-[#F0B943] focus:bg-white/12 transition-all"
                       autocomplete="off">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Город вылета</label>
                <select name="departure_city" class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all appearance-none" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='rgba(255,255,255,0.5)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 01.753 1.659l-4.796 5.48a1 1 0 01-1.506 0z'/%3E%3C/svg%3E&quot;);background-repeat:no-repeat;background-position:right 12px center;">
                    <option value="" style="color:#333;">Любой</option>
                    <option value="TAS" style="color:#333;">Ташкент (TAS)</option>
                    <option value="SKD" style="color:#333;">Самарканд (SKD)</option>
                    <option value="BHK" style="color:#333;">Бухара (BHK)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Дата вылета</label>
                <input type="date" name="date"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Туристы</label>
                <select name="tourists" class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all appearance-none" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='rgba(255,255,255,0.5)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 01.753 1.659l-4.796 5.48a1 1 0 01-1.506 0z'/%3E%3C/svg%3E&quot;);background-repeat:no-repeat;background-position:right 12px center;">
                    <option value="1" style="color:#333;">1 турист</option>
                    <option value="2" style="color:#333;" selected>2 туриста</option>
                    <option value="3" style="color:#333;">3 туриста</option>
                    <option value="4" style="color:#333;">4+ туристов</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-sm tracking-wide text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);"
                    onmouseover="this.style.boxShadow='0 8px 24px rgba(201,147,42,0.4)'"
                    onmouseout="this.style.boxShadow='none'">
                Найти тур
            </button>
        </form>

        {{-- Flights form --}}
        <form x-show="tab === 'flights'" action="{{ route('flights.index') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end"
              style="display:none;"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0">

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Откуда</label>
                <input type="text" name="origin" placeholder="Ташкент (TAS)"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm placeholder-white/35 focus:outline-none focus:border-[#F0B943] transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Куда</label>
                <input type="text" name="destination" placeholder="Город или аэропорт"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm placeholder-white/35 focus:outline-none focus:border-[#F0B943] transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Дата туда</label>
                <input type="date" name="date_from"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Дата обратно</label>
                <input type="date" name="date_to"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Пассажиры / Класс</label>
                <div class="flex gap-2">
                    <select name="passengers" class="flex-1 px-3 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all appearance-none" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='rgba(255,255,255,0.5)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 01.753 1.659l-4.796 5.48a1 1 0 01-1.506 0z'/%3E%3C/svg%3E&quot;);background-repeat:no-repeat;background-position:right 8px center;">
                        <option value="1" style="color:#333;">1</option>
                        <option value="2" style="color:#333;">2</option>
                        <option value="3" style="color:#333;">3+</option>
                    </select>
                    <select name="flight_class" class="flex-1 px-3 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all appearance-none" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='rgba(255,255,255,0.5)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 01.753 1.659l-4.796 5.48a1 1 0 01-1.506 0z'/%3E%3C/svg%3E&quot;);background-repeat:no-repeat;background-position:right 8px center;">
                        <option value="economy" style="color:#333;">Эконом</option>
                        <option value="business" style="color:#333;">Бизнес</option>
                        <option value="first" style="color:#333;">Первый</option>
                    </select>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-sm tracking-wide text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);"
                    onmouseover="this.style.boxShadow='0 8px 24px rgba(201,147,42,0.4)'"
                    onmouseout="this.style.boxShadow='none'">
                Найти рейс
            </button>
        </form>

        {{-- Hotels form --}}
        <form x-show="tab === 'hotels'" action="{{ route('hotels.index') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end"
              style="display:none;"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0">

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Город</label>
                <input type="text" name="search" placeholder="Дубай, Стамбул, Анталья..."
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm placeholder-white/35 focus:outline-none focus:border-[#F0B943] transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Заезд</label>
                <input type="date" name="check_in"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Выезд</label>
                <input type="date" name="check_out"
                       class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-white/50 uppercase tracking-wider mb-1.5">Гости</label>
                <select name="guests" class="w-full px-4 py-3 rounded-xl bg-white/8 border border-white/12 text-white text-sm focus:outline-none focus:border-[#F0B943] transition-all appearance-none" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='rgba(255,255,255,0.5)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 01.753 1.659l-4.796 5.48a1 1 0 01-1.506 0z'/%3E%3C/svg%3E&quot;);background-repeat:no-repeat;background-position:right 12px center;">
                    <option value="1" style="color:#333;">1 гость</option>
                    <option value="2" style="color:#333;" selected>2 гостя</option>
                    <option value="3" style="color:#333;">3 гостя</option>
                    <option value="4" style="color:#333;">4+ гостей</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-sm tracking-wide text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);"
                    onmouseover="this.style.boxShadow='0 8px 24px rgba(201,147,42,0.4)'"
                    onmouseout="this.style.boxShadow='none'">
                Найти отель
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('searchBox', () => ({
            tab: 'tours',
        }));
    });
</script>
