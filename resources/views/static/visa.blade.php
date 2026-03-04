@extends('layouts.app')

@section('title', 'Визовая поддержка — FORRIS TRAVEL')
@section('meta_description', 'Оформление виз в США, Шенген, Великобританию и другие страны. Профессиональная помощь с документами.')

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">Визовая поддержка</span>
            </nav>
        </div>
    </div>

    {{-- Hero --}}
    <div class="bg-gradient-to-r from-[var(--navy)] to-[var(--blue)] text-white py-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-[var(--gold)] font-['Barlow_Condensed'] uppercase tracking-widest text-sm font-bold mb-2">VISА SUPPORT</p>
                <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black uppercase leading-tight mb-4">
                    Визовая поддержка
                </h1>
                <p class="text-blue-100 text-lg leading-relaxed">
                    Профессиональная помощь в оформлении виз. Работаем с посольствами 40+ стран.
                    Высокий процент одобрений.
                </p>
                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="#apply"
                       class="px-6 py-3 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-[var(--navy)] transition-all"
                       style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);">
                        Подать заявку
                    </a>
                    <a href="tel:+998901234567"
                       class="px-6 py-3 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider border-2 border-white/30 hover:border-white/60 transition-all">
                        📞 Бесплатная консультация
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 mb-14">
            @foreach([
                ['95%', 'процент одобрений'],
                ['40+', 'стран'],
                ['5 000+', 'виз оформлено'],
                ['7 дней', 'средний срок'],
            ] as [$num, $label])
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 text-center">
                <div class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--blue)] mb-1">{{ $num }}</div>
                <div class="text-xs text-gray-500">{{ $label }}</div>
            </div>
            @endforeach
        </div>

        {{-- Countries --}}
        @if($countries->count())
        <div class="mb-14">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-2">Популярные направления</h2>
            <p class="text-gray-500 mb-6">Страны, для которых требуется оформление визы</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($countries as $country)
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-3 mb-3">
                        @if($country->flag_emoji)
                            <span class="text-3xl">{{ $country->flag_emoji }}</span>
                        @endif
                        <div>
                            <h3 class="font-semibold text-[var(--navy)]">{{ $country->name['ru'] ?? '' }}</h3>
                            @if($country->visa_processing_days)
                                <span class="text-xs text-gray-400">Срок: {{ $country->visa_processing_days }} раб. дней</span>
                            @endif
                        </div>
                    </div>
                    @if($country->visa_price)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Стоимость услуги:</span>
                            <span class="font-['Barlow_Condensed'] font-bold text-[var(--navy)]">от {{ number_format($country->visa_price, 0, '.', ' ') }} $</span>
                        </div>
                    @endif
                    <a href="#apply"
                       class="mt-3 block text-center py-2 rounded-lg text-sm font-semibold text-[var(--blue)] border border-[var(--blue)] hover:bg-[var(--blue)] hover:text-white transition-all">
                        Оформить визу
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- How It Works --}}
        <div class="mb-14">
            <h2 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-8 text-center">Как мы работаем</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['1', '📋', 'Заявка', 'Оставьте заявку онлайн или позвоните нам. Бесплатная консультация.'],
                    ['2', '📂', 'Документы', 'Наш менеджер составит точный список необходимых документов.'],
                    ['3', '🏛️', 'Подача', 'Подаём документы в посольство. Сопровождаем вас на собеседование.'],
                    ['4', '✅', 'Получение', 'Получаете готовую визу. Паспорт доставим курьером или вы заберёте сами.'],
                ] as [$step, $icon, $title, $desc])
                <div class="relative text-center">
                    <div class="w-14 h-14 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-['Barlow_Condensed'] font-black text-xl mx-auto mb-3">
                        {{ $step }}
                    </div>
                    <div class="text-2xl mb-2">{{ $icon }}</div>
                    <h3 class="font-semibold text-[var(--navy)] mb-1">{{ $title }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                    @if($step < 4)
                        <div class="hidden lg:block absolute top-7 left-[calc(50%+36px)] w-[calc(100%-72px)] h-0.5 bg-[#E8EDF7]"></div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Documents Required --}}
        <div class="mb-14 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-[#F8FAFD] rounded-2xl p-6">
                <h3 class="font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)] uppercase mb-4 flex items-center gap-2">
                    <span>📄</span> Стандартный пакет документов
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    @foreach([
                        'Загранпаспорт (оригинал + копия)',
                        'Внутренний паспорт (копии всех страниц)',
                        'Фотографии 3.5×4.5 см на белом фоне',
                        'Выписка с банковского счёта (за 6 мес.)',
                        'Справка с места работы / бизнес-регистрация',
                        'Подтверждение бронирования отеля',
                        'Авиабилеты (бронь)',
                        'Туристическая страховка',
                    ] as $doc)
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 mt-0.5">✓</span>
                        {{ $doc }}
                    </li>
                    @endforeach
                </ul>
                <p class="text-xs text-gray-400 mt-4">* Точный список зависит от страны назначения</p>
            </div>

            <div class="space-y-4">
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5">
                    <h4 class="font-semibold text-[var(--navy)] mb-2 flex items-center gap-2">
                        <span>⚡</span> Срочное оформление
                    </h4>
                    <p class="text-sm text-gray-500">Если не успеваете подготовить документы в обычные сроки — поможем с ускоренным оформлением для ряда стран.</p>
                </div>
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5">
                    <h4 class="font-semibold text-[var(--navy)] mb-2 flex items-center gap-2">
                        <span>🔄</span> Повторное обращение
                    </h4>
                    <p class="text-sm text-gray-500">При отказе поможем разобраться в причинах и подготовить новый пакет документов для повторной подачи.</p>
                </div>
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5">
                    <h4 class="font-semibold text-[var(--navy)] mb-2 flex items-center gap-2">
                        <span>👨‍👩‍👧</span> Визы для семьи
                    </h4>
                    <p class="text-sm text-gray-500">Оформляем визы для всей семьи одновременно. Скидка при подаче от 3 человек.</p>
                </div>
            </div>
        </div>

        {{-- Application Form --}}
        <div id="apply" class="bg-white border border-[#E8EDF7] rounded-2xl p-6 sm:p-8">
            <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-2">Оставить заявку</h2>
            <p class="text-gray-500 text-sm mb-6">Менеджер свяжется с вами в течение 30 минут в рабочее время</p>

            @if(session('visa_success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3">
                    <span class="text-xl">✅</span>
                    <p>{{ session('visa_success') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('visa.submit') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Имя *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Ваше имя"
                               class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Телефон *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required
                               placeholder="+998 90 000-00-00"
                               class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Страна назначения *</label>
                        <select name="country_id" required
                                class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors bg-white">
                            <option value="">Выберите страну</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->flag_emoji }} {{ $country->name['ru'] ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Количество человек</label>
                        <select name="passengers_count"
                                class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors bg-white">
                            @foreach([1,2,3,4,5,6,7,8,9,10] as $n)
                                <option value="{{ $n }}" {{ old('passengers_count', 1) == $n ? 'selected' : '' }}>{{ $n }} {{ $n === 1 ? 'человек' : ($n < 5 ? 'человека' : 'человек') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Планируемая дата выезда</label>
                    <input type="date" name="travel_date" value="{{ old('travel_date') }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Комментарий</label>
                    <textarea name="notes" rows="3"
                              placeholder="Дополнительная информация, вопросы..."
                              class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors resize-none">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider text-[var(--navy)] transition-all hover:opacity-90"
                        style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%);">
                    Отправить заявку на визу
                </button>
            </form>
        </div>

    </div>

@endsection
