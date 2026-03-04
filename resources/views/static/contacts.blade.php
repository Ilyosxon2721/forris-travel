@extends('layouts.app')

@section('title', 'Контакты — FORRIS TRAVEL')
@section('meta_description', 'Свяжитесь с FORRIS TRAVEL: телефон, WhatsApp, Telegram, e-mail, адрес офиса в Ташкенте.')

@section('content')

    {{-- Breadcrumbs --}}
    <div class="bg-[#F8FAFD] border-b border-[#E8EDF7] py-3">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[var(--blue)]">Главная</a>
                <span>/</span>
                <span class="text-[var(--navy)] font-medium">Контакты</span>
            </nav>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="text-center mb-12">
            <p class="text-[var(--blue)] font-['Barlow_Condensed'] uppercase tracking-widest text-sm font-bold mb-2">МЫ ВСЕГДА НА СВЯЗИ</p>
            <h1 class="font-['Barlow_Condensed'] text-4xl sm:text-5xl font-black text-[var(--navy)] uppercase">Контакты</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Phone --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[var(--blue)] text-white flex items-center justify-center text-lg shrink-0">📞</div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Телефон</div>
                        <a href="tel:+998901234567" class="font-semibold text-[var(--navy)] hover:text-[var(--blue)] transition-colors block">+998 90 123-45-67</a>
                        <a href="tel:+998711234567" class="font-semibold text-[var(--navy)] hover:text-[var(--blue)] transition-colors block">+998 71 123-45-67</a>
                        <div class="text-xs text-gray-400 mt-1">Пн–Вс, 09:00–21:00</div>
                    </div>
                </div>

                {{-- Messengers --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg shrink-0">💬</div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Мессенджеры</div>
                        <a href="https://t.me/forristravel" target="_blank" class="font-semibold text-[#0088cc] hover:opacity-80 transition-opacity block">Telegram</a>
                        <a href="https://wa.me/998901234567" target="_blank" class="font-semibold text-emerald-600 hover:opacity-80 transition-opacity block">WhatsApp</a>
                        <div class="text-xs text-gray-400 mt-1">Быстрый ответ в рабочее время</div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-purple-500 text-white flex items-center justify-center text-lg shrink-0">✉️</div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">E-mail</div>
                        <a href="mailto:info@forristravel.uz" class="font-semibold text-[var(--navy)] hover:text-[var(--blue)] transition-colors">info@forristravel.uz</a>
                        <div class="text-xs text-gray-400 mt-1">Ответим в течение 2 часов</div>
                    </div>
                </div>

                {{-- Address --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[var(--navy)] text-white flex items-center justify-center text-lg shrink-0">📍</div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Адрес офиса</div>
                        <div class="font-semibold text-[var(--navy)]">г. Ташкент, ул. Амира Темура, 107</div>
                        <div class="text-sm text-gray-500 mt-0.5">БЦ «Империал», 3 этаж, офис 312</div>
                        <div class="text-xs text-gray-400 mt-1">Пн–Пт 09:00–18:00, Сб 10:00–15:00</div>
                    </div>
                </div>

                {{-- Social --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5">
                    <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-3">Мы в соцсетях</div>
                    <div class="flex gap-3">
                        <a href="https://instagram.com/forristravel" target="_blank"
                           class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-orange-400 text-white flex items-center justify-center text-sm font-bold hover:opacity-80 transition-opacity">
                            In
                        </a>
                        <a href="https://t.me/forristravel" target="_blank"
                           class="w-10 h-10 rounded-xl bg-[#0088cc] text-white flex items-center justify-center text-sm hover:opacity-80 transition-opacity">
                            ✈
                        </a>
                        <a href="https://facebook.com/forristravel" target="_blank"
                           class="w-10 h-10 rounded-xl bg-[#1877F2] text-white flex items-center justify-center text-sm font-bold hover:opacity-80 transition-opacity">
                            f
                        </a>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3">
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 sm:p-8">
                    <h2 class="font-['Barlow_Condensed'] text-2xl font-bold text-[var(--navy)] uppercase mb-6">Написать нам</h2>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3">
                            <span class="text-xl">✅</span>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contacts.submit') }}" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Имя *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       placeholder="Ваше имя"
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('name') border-red-400 @enderror">
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Телефон *</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required
                                       placeholder="+998 90 000-00-00"
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('phone') border-red-400 @enderror">
                                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">E-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="your@email.com"
                                   class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('email') border-red-400 @enderror">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Тема обращения</label>
                            <select name="subject"
                                    class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors bg-white">
                                @foreach([
                                    'tour' => 'Подбор тура',
                                    'flight' => 'Авиабилеты',
                                    'hotel' => 'Бронирование отеля',
                                    'visa' => 'Визовая поддержка',
                                    'other' => 'Другое',
                                ] as $val => $label)
                                    <option value="{{ $val }}" {{ old('subject') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Сообщение *</label>
                            <textarea name="message" rows="5" required
                                      placeholder="Расскажите, что вас интересует..."
                                      class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors resize-y @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit"
                                class="w-full py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider text-white transition-all hover:opacity-90"
                                style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                            Отправить сообщение ✉️
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Map placeholder --}}
        <div class="mt-10 rounded-2xl overflow-hidden border border-[#E8EDF7] bg-[#F8FAFD] h-64 flex items-center justify-center">
            <div class="text-center text-gray-400">
                <div class="text-5xl mb-3">🗺️</div>
                <p class="text-sm">г. Ташкент, ул. Амира Темура, 107</p>
            </div>
        </div>

    </div>

@endsection
