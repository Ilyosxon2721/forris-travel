{{-- Fixed Header: transparent → navy on scroll --}}
<header x-data="{ open: false, scrolled: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
        :class="scrolled ? 'bg-[#0F1E3C] shadow-lg shadow-black/20' : 'bg-transparent'"
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-baseline gap-1 group">
                <span class="font-['Barlow_Condensed'] text-2xl font-800 tracking-[3px] uppercase text-white">FORRIS</span>
                <span class="font-['Barlow_Condensed'] text-2xl font-400 tracking-[3px] uppercase" style="color: var(--gold-light);">TRAVEL</span>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden lg:flex items-center gap-8">
                <a href="{{ route('tours.index') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">Туры</a>
                <a href="{{ route('flights.index') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">Авиабилеты</a>
                <a href="{{ route('hotels.index') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">Отели</a>
                <a href="{{ route('visa.index') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">Визы</a>
                <a href="{{ route('blog.index') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">Блог</a>
                <a href="{{ route('about') }}" class="text-white/80 hover:text-white text-[15px] font-medium tracking-wide transition-colors duration-200 hover:drop-shadow-[0_0_8px_rgba(240,185,67,0.3)]">О нас</a>
            </nav>

            {{-- Right side --}}
            <div class="hidden lg:flex items-center gap-5">
                {{-- Language switcher --}}
                <div x-data="{ langOpen: false }" class="relative">
                    <button @click="langOpen = !langOpen" @click.outside="langOpen = false"
                            class="text-white/70 hover:text-white text-sm font-medium flex items-center gap-1 transition-colors">
                        {{ strtoupper(app()->getLocale()) }}
                        <svg class="w-3.5 h-3.5 transition-transform" :class="langOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="langOpen" x-transition.opacity class="absolute top-full right-0 mt-2 bg-white rounded-lg shadow-xl overflow-hidden min-w-[100px]" style="display:none;">
                        <a href="{{ route('lang.switch', 'ru') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ app()->getLocale() === 'ru' ? 'font-bold text-[#1D56CE]' : '' }}">Русский</a>
                        <a href="{{ route('lang.switch', 'uz') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ app()->getLocale() === 'uz' ? 'font-bold text-[#1D56CE]' : '' }}">O'zbek</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ app()->getLocale() === 'en' ? 'font-bold text-[#1D56CE]' : '' }}">English</a>
                    </div>
                </div>

                {{-- Auth button --}}
                @auth
                    <a href="{{ auth()->user()->role === 'client' ? route('cabinet.profile') : route('admin.dashboard') }}"
                       class="btn-gold px-5 py-2.5 rounded-lg text-sm font-semibold tracking-wide">
                        Кабинет
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="border border-white/30 text-white hover:bg-white/10 px-5 py-2.5 rounded-lg text-sm font-semibold tracking-wide transition-all duration-200">
                        Войти
                    </a>
                @endauth
            </div>

            {{-- Mobile burger --}}
            <button @click="open = !open" class="lg:hidden text-white p-2">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="lg:hidden bg-[#0F1E3C]/98 backdrop-blur-sm border-t border-white/10" style="display:none;">
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('tours.index') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">Туры</a>
            <a href="{{ route('flights.index') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">Авиабилеты</a>
            <a href="{{ route('hotels.index') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">Отели</a>
            <a href="{{ route('visa.index') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">Визы</a>
            <a href="{{ route('blog.index') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">Блог</a>
            <a href="{{ route('about') }}" class="block px-4 py-3 text-white/80 hover:text-white hover:bg-white/5 rounded-lg font-medium">О нас</a>

            <div class="pt-4 border-t border-white/10 flex items-center gap-3 px-4">
                <a href="{{ route('lang.switch', 'ru') }}" class="px-3 py-1.5 rounded text-sm {{ app()->getLocale() === 'ru' ? 'bg-white/20 text-white font-bold' : 'text-white/60' }}">RU</a>
                <a href="{{ route('lang.switch', 'uz') }}" class="px-3 py-1.5 rounded text-sm {{ app()->getLocale() === 'uz' ? 'bg-white/20 text-white font-bold' : 'text-white/60' }}">UZ</a>
                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded text-sm {{ app()->getLocale() === 'en' ? 'bg-white/20 text-white font-bold' : 'text-white/60' }}">EN</a>
            </div>

            <div class="pt-4 px-4">
                @auth
                    <a href="{{ auth()->user()->role === 'client' ? route('cabinet.profile') : route('admin.dashboard') }}"
                       class="btn-gold block text-center px-5 py-3 rounded-lg text-sm font-semibold">Кабинет</a>
                @else
                    <a href="{{ route('login') }}"
                       class="block text-center border border-white/30 text-white px-5 py-3 rounded-lg text-sm font-semibold">Войти</a>
                @endauth
            </div>
        </div>
    </div>
</header>
