@extends('layouts.app')

@section('title', 'FORRIS TRAVEL — Туры, Авиабилеты, Отели из Узбекистана')

@push('styles')
<style>
    /* ── Hero ── */
    .hero {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--navy);
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #0F1E3C 0%, #162B52 40%, #1D56CE 100%);
        z-index: 0;
    }

    .hero-bg::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse at 20% 50%, rgba(29,86,206,0.3) 0%, transparent 60%),
            radial-gradient(ellipse at 80% 20%, rgba(201,147,42,0.15) 0%, transparent 50%),
            radial-gradient(ellipse at 60% 80%, rgba(29,86,206,0.2) 0%, transparent 50%);
        animation: heroShift 12s ease-in-out infinite alternate;
    }

    @keyframes heroShift {
        0% { opacity: 0.7; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.1); }
    }

    .hero-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.5;
    }

    .hero-content { position: relative; z-index: 1; }

    /* ── Destination cards ── */
    .dest-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
    }

    .dest-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .dest-card:hover img { transform: scale(1.08); }

    .dest-card .overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15,30,60,0.85) 0%, transparent 60%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 24px;
    }

    /* ── Advantage ── */
    .advantage-card {
        text-align: center;
        padding: 32px 24px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #E2E8F0;
    }

    .advantage-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px;
    }

    /* ── CTA ── */
    .cta-section {
        background: linear-gradient(135deg, var(--navy) 0%, #162B52 50%, var(--blue) 100%);
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(201,147,42,0.12) 0%, transparent 60%);
    }
</style>
@endpush

@section('content')
    {{-- ═══════ HERO ═══════ --}}
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-content w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
            <div class="max-w-3xl">
                <p class="text-[var(--gold-light)] font-semibold text-sm tracking-[3px] uppercase mb-4 animate-pulse">Путешествуйте с лучшими</p>
                <h1 class="font-['Barlow_Condensed'] text-5xl sm:text-6xl lg:text-7xl font-800 text-white uppercase leading-[1.05] mb-6">
                    Откройте мир<br>
                    <span class="text-gold-gradient">вместе с нами</span>
                </h1>
                <p class="text-white/60 text-lg sm:text-xl max-w-xl mb-10 leading-relaxed">
                    Туры, авиабилеты, отели и визовая поддержка. Более 50 направлений из Узбекистана.
                </p>
            </div>

            {{-- Search form --}}
            <x-search-box class="max-w-4xl" />
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 animate-bounce">
            <svg class="w-6 h-6 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </div>
    </section>

    {{-- ═══════ DESTINATIONS ═══════ --}}
    @if($popularDestinations->count())
    <section class="section bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Популярные направления</h2>
                <div class="accent-line"></div>
                <p>Самые востребованные страны среди наших путешественников</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($popularDestinations as $country)
                    <a href="{{ route('tours.index', ['country' => $country->code]) }}" class="dest-card card-hover group" style="height: 240px;">
                        <div class="w-full h-full bg-gradient-to-br from-[#162B52] to-[#1D56CE]">
                            <div class="w-full h-full flex items-center justify-center text-6xl opacity-30 group-hover:opacity-50 transition-opacity">
                                {{ $country->flag_emoji }}
                            </div>
                        </div>
                        <div class="overlay">
                            <span class="text-3xl mb-2">{{ $country->flag_emoji }}</span>
                            <h3 class="font-['Barlow_Condensed'] text-xl font-700 text-white uppercase">{{ $country->name['ru'] ?? $country->code }}</h3>
                            <p class="text-white/60 text-sm">{{ $country->tours_count }} {{ trans_choice('тур|тура|туров', $country->tours_count) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ HOT TOURS ═══════ --}}
    @if($hotTours->count())
    <section class="section bg-[#F8FAFD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Горящие туры</h2>
                <div class="accent-line"></div>
                <p>Специальные предложения с ограниченным количеством мест</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($hotTours as $tour)
                    <x-tour-card :tour="$tour" />
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('tours.index') }}" class="btn-blue px-8 py-3.5 rounded-xl font-semibold text-sm tracking-wide inline-block">Все туры</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ FEATURED TOURS ═══════ --}}
    @if($featuredTours->count())
    <section class="section bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Рекомендуемые туры</h2>
                <div class="accent-line"></div>
                <p>Лучшие предложения, отобранные нашими экспертами</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredTours as $tour)
                    <x-tour-card :tour="$tour" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ FLIGHTS ═══════ --}}
    @if($recentFlights->count())
    <section class="section bg-[#F8FAFD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Авиабилеты</h2>
                <div class="accent-line"></div>
                <p>Ближайшие рейсы по лучшим ценам</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($recentFlights as $flight)
                    <x-flight-card :flight="$flight" />
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('flights.index') }}" class="btn-blue px-8 py-3.5 rounded-xl font-semibold text-sm tracking-wide inline-block">Все рейсы</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ HOTELS ═══════ --}}
    @if($popularHotels->count())
    <section class="section bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Популярные отели</h2>
                <div class="accent-line"></div>
                <p>Лучшие отели для вашего комфортного отдыха</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($popularHotels as $hotel)
                    <x-hotel-card :hotel="$hotel" />
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('hotels.index') }}" class="btn-blue px-8 py-3.5 rounded-xl font-semibold text-sm tracking-wide inline-block">Все отели</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ WHY US ═══════ --}}
    <section class="section bg-[#F8FAFD]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Почему выбирают нас</h2>
                <div class="accent-line"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="advantage-card card-hover">
                    <div class="advantage-icon bg-[#DBEAFE]">🛡️</div>
                    <h3 class="font-['Barlow_Condensed'] text-lg font-600 text-[var(--navy)] uppercase mb-2">Надёжность</h3>
                    <p class="text-sm text-[#64748B] leading-relaxed">Лицензированное агентство с многолетним опытом и тысячами довольных клиентов</p>
                </div>
                <div class="advantage-card card-hover">
                    <div class="advantage-icon bg-[#FEF3C7]">💰</div>
                    <h3 class="font-['Barlow_Condensed'] text-lg font-600 text-[var(--navy)] uppercase mb-2">Лучшие цены</h3>
                    <p class="text-sm text-[#64748B] leading-relaxed">Прямые контракты с отелями и авиакомпаниями — никаких переплат и скрытых комиссий</p>
                </div>
                <div class="advantage-card card-hover">
                    <div class="advantage-icon bg-[#D1FAE5]">🌍</div>
                    <h3 class="font-['Barlow_Condensed'] text-lg font-600 text-[var(--navy)] uppercase mb-2">50+ направлений</h3>
                    <p class="text-sm text-[#64748B] leading-relaxed">Турция, ОАЭ, Мальдивы, Европа, Азия — отдых на любой вкус и бюджет</p>
                </div>
                <div class="advantage-card card-hover">
                    <div class="advantage-icon bg-[#FEE2E2]">📞</div>
                    <h3 class="font-['Barlow_Condensed'] text-lg font-600 text-[var(--navy)] uppercase mb-2">Поддержка 24/7</h3>
                    <p class="text-sm text-[#64748B] leading-relaxed">Ваш персональный менеджер на связи до, во время и после путешествия</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════ BLOG ═══════ --}}
    @if($recentPosts->count())
    <section class="section bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="section-header">
                <h2>Блог</h2>
                <div class="accent-line"></div>
                <p>Полезные статьи, советы и новости о путешествиях</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($recentPosts as $post)
                    <x-blog-card :post="$post" />
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('blog.index') }}" class="btn-blue px-8 py-3.5 rounded-xl font-semibold text-sm tracking-wide inline-block">Все статьи</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════ CTA ═══════ --}}
    <section class="cta-section py-24">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-800 text-white uppercase mb-6">
                Готовы к <span class="text-gold-gradient">путешествию?</span>
            </h2>
            <p class="text-white/60 text-lg max-w-xl mx-auto mb-10 leading-relaxed">
                Оставьте заявку и наш менеджер подберёт идеальный тур, рейс или отель специально для вас.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="tel:+998901234567" class="btn-gold px-8 py-4 rounded-xl font-semibold text-sm tracking-wide inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    +998 90 123 45 67
                </a>
                <a href="{{ route('contacts') }}" class="border border-white/30 text-white hover:bg-white/10 px-8 py-4 rounded-xl font-semibold text-sm tracking-wide transition-all duration-200 inline-block">
                    Написать нам
                </a>
            </div>
        </div>
    </section>

    {{-- ═══════ CONTACTS STRIP ═══════ --}}
    <section class="bg-white py-12 border-t border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-2xl mb-2">📍</div>
                    <h4 class="font-['Barlow_Condensed'] text-sm font-600 uppercase tracking-wider text-[var(--navy)] mb-1">Адрес</h4>
                    <p class="text-sm text-[#64748B]">г. Ташкент, ул. Амира Темура, 100</p>
                </div>
                <div>
                    <div class="text-2xl mb-2">📞</div>
                    <h4 class="font-['Barlow_Condensed'] text-sm font-600 uppercase tracking-wider text-[var(--navy)] mb-1">Телефон</h4>
                    <p class="text-sm text-[#64748B]"><a href="tel:+998901234567" class="hover:text-[var(--blue)]">+998 90 123 45 67</a></p>
                </div>
                <div>
                    <div class="text-2xl mb-2">✉️</div>
                    <h4 class="font-['Barlow_Condensed'] text-sm font-600 uppercase tracking-wider text-[var(--navy)] mb-1">Email</h4>
                    <p class="text-sm text-[#64748B]"><a href="mailto:info@forristravel.uz" class="hover:text-[var(--blue)]">info@forristravel.uz</a></p>
                </div>
                <div>
                    <div class="text-2xl mb-2">🕐</div>
                    <h4 class="font-['Barlow_Condensed'] text-sm font-600 uppercase tracking-wider text-[var(--navy)] mb-1">Режим работы</h4>
                    <p class="text-sm text-[#64748B]">Пн–Сб: 09:00–18:00</p>
                </div>
            </div>
        </div>
    </section>
@endsection
