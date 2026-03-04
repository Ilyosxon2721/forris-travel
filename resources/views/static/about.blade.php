@extends('layouts.app')

@section('title', 'О компании — FORRIS TRAVEL')
@section('meta_description', 'FORRIS TRAVEL — ведущее туристическое агентство Узбекистана. Авиабилеты, туры, отели, визовая поддержка.')
@section('og_title', 'О компании — FORRIS TRAVEL')

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "TravelAgency",
    "name": "FORRIS TRAVEL",
    "url": "{{ config('app.url') }}",
    "description": "Ведущее туристическое агентство Узбекистана",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "ул. Амира Темура, 107",
        "addressLocality": "Ташкент",
        "addressCountry": "UZ"
    },
    "telephone": "+998901234567",
    "email": "info@forristravel.uz"
}
</script>
@endpush

@section('content')

    {{-- Hero --}}
    <div class="relative overflow-hidden bg-[var(--navy)] text-white py-20">
        <div class="absolute inset-0 opacity-10"
             style="background: url('{{ asset('images/world-map.svg') }}') center/cover no-repeat;"></div>
        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-[var(--gold)] font-['Barlow_Condensed'] uppercase tracking-[0.2em] text-sm font-bold mb-3">О КОМПАНИИ</p>
            <h1 class="font-['Barlow_Condensed'] text-5xl sm:text-6xl font-black uppercase leading-tight mb-6">
                FORRIS TRAVEL
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                Ваш надёжный партнёр в мире путешествий с 2015 года
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 mb-16 -mt-8">
            @foreach([
                ['10+', 'лет на рынке'],
                ['50 000+', 'довольных клиентов'],
                ['120+', 'направлений'],
                ['24/7', 'поддержка'],
            ] as [$num, $label])
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 text-center shadow-sm">
                <div class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] mb-1">{{ $num }}</div>
                <div class="text-sm text-gray-500">{{ $label }}</div>
            </div>
            @endforeach
        </div>

        {{-- Mission --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-4">Наша миссия</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    FORRIS TRAVEL — ведущее туристическое агентство Узбекистана, специализирующееся на организации
                    незабываемых путешествий для частных лиц, семей и корпоративных клиентов.
                </p>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Мы предлагаем полный спектр туристических услуг: авиабилеты по лучшим ценам, эксклюзивные туры,
                    бронирование отелей, визовую поддержку и страховку.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Наша команда профессиональных менеджеров работает 24/7, чтобы каждое ваше путешествие
                    было идеальным с первого звонка до возвращения домой.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-[var(--navy)] to-[var(--blue)] h-72 flex items-center justify-center">
                <span class="text-9xl opacity-30">✈️</span>
            </div>
        </div>

        {{-- Services --}}
        <div class="mb-16">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-8 text-center">Что мы предлагаем</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['✈️', 'Авиабилеты', 'Лучшие цены на рейсы из Ташкента. Прямые и стыковочные маршруты по всему миру.'],
                    ['🌴', 'Пляжные туры', 'Турция, ОАЭ, Таиланд, Мальдивы и другие курорты. All Inclusive и не только.'],
                    ['🏛️', 'Экскурсионные туры', 'Европа, Азия, Ближний Восток. Насыщенные программы с гидом.'],
                    ['🏨', 'Отели', 'Огромная база отелей по всему миру. Скидки для постоянных клиентов.'],
                    ['🛂', 'Визовая поддержка', 'Помогаем с оформлением виз в США, Шенген, Великобританию и другие страны.'],
                    ['🛡️', 'Страховка', 'Туристические страховки от ведущих компаний. Медицинское и гражданское покрытие.'],
                ] as [$icon, $title, $desc])
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-3">{{ $icon }}</div>
                    <h3 class="font-['Barlow_Condensed'] text-lg font-bold text-[var(--navy)] uppercase mb-2">{{ $title }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Why Us --}}
        <div class="bg-[#F8FAFD] rounded-3xl p-8 sm:p-12 mb-16">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-8 text-center">Почему выбирают нас</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach([
                    ['🏆', 'Официальная лицензия', 'Полностью лицензированное туристическое агентство, член АТОУ.'],
                    ['💰', 'Лучшие цены', 'Прямые договоры с авиакомпаниями и отелями — без переплат посредникам.'],
                    ['👨‍💼', 'Опытные менеджеры', 'Средний стаж менеджера — 5+ лет. Каждый специализируется на своих направлениях.'],
                    ['🔄', 'Гибкие условия', 'Бесплатная отмена до 14 дней, переносы дат, изменение маршрута.'],
                    ['📱', 'Удобный сервис', 'Онлайн-бронирование, оплата Click/Payme, личный кабинет с историей поездок.'],
                    ['⭐', 'Тысячи отзывов', 'Рейтинг 4.9/5 на Google Maps и Yandex Maps от реальных клиентов.'],
                ] as [$icon, $title, $desc])
                <div class="flex items-start gap-4">
                    <div class="text-2xl shrink-0">{{ $icon }}</div>
                    <div>
                        <div class="font-semibold text-[var(--navy)] mb-1">{{ $title }}</div>
                        <div class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Team --}}
        <div class="mb-16">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-8 text-center">Наша команда</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                @foreach([
                    ['А', 'Алишер Рашидов', 'Директор', 'var(--blue)'],
                    ['Н', 'Нилуфар Каримова', 'Ст. менеджер', 'var(--navy)'],
                    ['Д', 'Дилшод Усманов', 'Авиабилеты', '#059669'],
                    ['З', 'Зарина Хасанова', 'Визы', '#7C3AED'],
                ] as [$initial, $name, $role, $color])
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full text-white flex items-center justify-center font-bold text-2xl mx-auto mb-3"
                         style="background: {{ $color }};">
                        {{ $initial }}
                    </div>
                    <div class="font-semibold text-[var(--navy)] text-sm">{{ $name }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ $role }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA --}}
        <div class="text-center bg-[var(--navy)] rounded-3xl p-10 text-white">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black uppercase mb-3">Готовы путешествовать?</h2>
            <p class="text-blue-200 mb-6">Оставьте заявку и мы подберём идеальный тур для вас</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('tours.index') }}"
                   class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-[var(--navy)] transition-all"
                   style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);">
                    Смотреть туры
                </a>
                <a href="{{ route('contacts') }}"
                   class="px-8 py-3.5 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider border-2 border-white/30 hover:border-white/60 transition-all">
                    Связаться с нами
                </a>
            </div>
        </div>

    </div>

@endsection
