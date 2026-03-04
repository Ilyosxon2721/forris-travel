{{-- Footer --}}
<footer class="bg-[#0F1E3C] text-white">
    {{-- Main footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            {{-- Column 1: About --}}
            <div>
                <a href="{{ route('home') }}" class="flex items-baseline gap-1 mb-5">
                    <span class="font-['Barlow_Condensed'] text-xl font-800 tracking-[3px] uppercase">FORRIS</span>
                    <span class="font-['Barlow_Condensed'] text-xl font-400 tracking-[3px] uppercase" style="color: var(--gold-light);">TRAVEL</span>
                </a>
                <p class="text-white/50 text-sm leading-relaxed mb-6">
                    Ваш надёжный партнёр в мире путешествий. Туры, авиабилеты, отели и визовая поддержка из Узбекистана по всему миру.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#1D56CE] transition-colors duration-200" aria-label="Telegram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#1D56CE] transition-colors duration-200" aria-label="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#1D56CE] transition-colors duration-200" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: Services --}}
            <div>
                <h4 class="font-['Barlow_Condensed'] text-lg font-600 uppercase tracking-wider mb-5" style="color: var(--gold-light);">Услуги</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('tours.index') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Туры</a></li>
                    <li><a href="{{ route('flights.index') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Авиабилеты</a></li>
                    <li><a href="{{ route('hotels.index') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Бронирование отелей</a></li>
                    <li><a href="{{ route('visa.index') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Визовая поддержка</a></li>
                    <li><a href="#" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Корпоративный туризм</a></li>
                    <li><a href="#" class="text-white/50 hover:text-white text-sm transition-colors duration-200">VIP обслуживание</a></li>
                </ul>
            </div>

            {{-- Column 3: Company --}}
            <div>
                <h4 class="font-['Barlow_Condensed'] text-lg font-600 uppercase tracking-wider mb-5" style="color: var(--gold-light);">Компания</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">О нас</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Блог</a></li>
                    <li><a href="{{ route('contacts') }}" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Контакты</a></li>
                    <li><a href="#" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Политика конфиденциальности</a></li>
                    <li><a href="#" class="text-white/50 hover:text-white text-sm transition-colors duration-200">Оферта</a></li>
                </ul>
            </div>

            {{-- Column 4: Contacts --}}
            <div>
                <h4 class="font-['Barlow_Condensed'] text-lg font-600 uppercase tracking-wider mb-5" style="color: var(--gold-light);">Контакты</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#F0B943] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-white/50 text-sm">г. Ташкент, ул. Амира Темура, 100</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#F0B943] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <div class="text-white/50 text-sm">
                            <a href="tel:+998901234567" class="hover:text-white transition-colors">+998 90 123 45 67</a><br>
                            <a href="tel:+998712345678" class="hover:text-white transition-colors">+998 71 234 56 78</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#F0B943] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:info@forristravel.uz" class="text-white/50 text-sm hover:text-white transition-colors">info@forristravel.uz</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#F0B943] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-white/50 text-sm">Пн–Сб: 09:00–18:00</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-white/30 text-sm">&copy; {{ date('Y') }} FORRIS TRAVEL. Все права защищены.</p>
            <div class="flex items-center gap-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/80px-Visa_Inc._logo.svg.png" alt="Visa" class="h-5 opacity-40">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/80px-Mastercard-logo.svg.png" alt="Mastercard" class="h-5 opacity-40">
            </div>
        </div>
    </div>
</footer>
