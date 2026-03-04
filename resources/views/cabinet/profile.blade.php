@extends('layouts.app')

@section('title', 'Профиль — FORRIS TRAVEL')

@section('content')

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-5 mb-4 text-center">
                    <div class="w-16 h-16 rounded-full bg-[var(--blue)] text-white flex items-center justify-center font-bold text-2xl mx-auto mb-3">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="font-semibold text-[var(--navy)]">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->email }}</div>
                </div>
                <nav class="bg-white border border-[#E8EDF7] rounded-2xl overflow-hidden">
                    @foreach([
                        ['Обзор', route('cabinet.index'), false],
                        ['Мои бронирования', route('cabinet.bookings'), false],
                        ['Профиль', route('cabinet.profile'), true],
                    ] as [$label, $url, $active])
                    <a href="{{ $url }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium border-l-[3px] transition-all
                           {{ $active ? 'border-l-[var(--blue)] text-[var(--blue)] bg-blue-50' : 'text-gray-600 hover:text-[var(--navy)] hover:bg-[#F8FAFD] border-l-transparent' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-500 hover:bg-red-50 w-full text-left border-l-[3px] border-l-transparent transition-all">
                            Выйти
                        </button>
                    </form>
                </nav>
            </aside>

            {{-- Main --}}
            <div class="lg:col-span-3 space-y-5">

                @if(session('success'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-2">
                        <span>✅</span> {{ session('success') }}
                    </div>
                @endif

                {{-- Profile form --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <h2 class="font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)] uppercase mb-5">Личные данные</h2>

                    <form method="POST" action="{{ route('cabinet.profile.update') }}" class="space-y-4">
                        @csrf @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Имя *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-4 py-3 border rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('name') border-red-400 @else border-[#E8EDF7] @enderror">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">E-mail *</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('email') border-red-400 @enderror">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Телефон</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
                                       placeholder="+998 90 000-00-00"
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                            </div>
                        </div>

                        <button type="submit"
                                class="px-8 py-3 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider text-white text-sm transition-all"
                                style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                            Сохранить изменения
                        </button>
                    </form>
                </div>

                {{-- Change password --}}
                <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6">
                    <h2 class="font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)] uppercase mb-5">Изменить пароль</h2>

                    <form method="POST" action="{{ route('cabinet.password.update') }}" class="space-y-4">
                        @csrf @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Текущий пароль *</label>
                            <input type="password" name="current_password" required
                                   class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('current_password') border-red-400 @enderror">
                            @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Новый пароль *</label>
                                <input type="password" name="password" required minlength="8"
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors @error('password') border-red-400 @enderror">
                                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Повторите пароль *</label>
                                <input type="password" name="password_confirmation" required minlength="8"
                                       class="w-full px-4 py-3 border border-[#E8EDF7] rounded-xl text-sm focus:outline-none focus:border-[var(--blue)] transition-colors">
                            </div>
                        </div>

                        <button type="submit"
                                class="px-8 py-3 rounded-xl font-['Barlow_Condensed'] font-bold uppercase tracking-wider border-2 border-[var(--navy)] text-[var(--navy)] text-sm hover:bg-[var(--navy)] hover:text-white transition-all">
                            Изменить пароль
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
