@extends('layouts.app')

@section('title', 'Итог бронирования — FORRIS TRAVEL')

@section('content')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 mb-8">
            @foreach(['Дата и места', 'Пассажиры', 'Итог', 'Оплата'] as $i => $step)
                <div class="flex items-center gap-2 {{ $i > 0 ? 'flex-1' : '' }}">
                    @if($i > 0)<div class="flex-1 h-0.5 bg-{{ $i <= 2 ? '[var(--blue)]' : '[#E8EDF7]' }}"></div>@endif
                    <div class="flex items-center gap-1.5">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $i < 2 ? 'bg-emerald-500 text-white' : ($i === 2 ? 'bg-[var(--blue)] text-white' : 'bg-[#E8EDF7] text-gray-400') }}">
                            {{ $i < 2 ? '✓' : $i + 1 }}
                        </div>
                        <span class="text-xs {{ $i <= 2 ? 'font-semibold text-[var(--navy)]' : 'text-gray-400' }} hidden sm:block">{{ $step }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <h1 class="font-['Barlow_Condensed'] text-3xl font-black text-[var(--navy)] uppercase mb-6">Итог бронирования</h1>

        <div x-data="{
            promoCode: '',
            promoApplied: false,
            promoLabel: '',
            discount: 0,
            promoId: null,
            loading: false,
            error: '',
            total: {{ $totalPrice }},
            get finalTotal() { return Math.max(0, this.total - this.discount); },
            async applyPromo() {
                this.loading = true; this.error = '';
                try {
                    const r = await fetch('{{ route('booking.promo') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ code: this.promoCode, total: this.total }),
                    });
                    const data = await r.json();
                    if (!r.ok) { this.error = data.error; return; }
                    this.discount = data.discount;
                    this.promoId = data.promo_id;
                    this.promoLabel = data.label;
                    this.promoApplied = true;
                } catch(e) { this.error = 'Ошибка сети.'; } finally { this.loading = false; }
            }
        }">

            {{-- Tour info --}}
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 mb-5">
                <h3 class="font-semibold text-[var(--navy)] mb-4">Информация о туре</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Тур</span>
                        <span class="font-medium text-[var(--navy)]">{{ $tour->translation?->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Страна</span>
                        <span class="font-medium">{{ $tour->country?->name['ru'] ?? '' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Дата вылета</span>
                        <span class="font-medium">{{ $date->departure_date->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Продолжительность</span>
                        <span class="font-medium">{{ $date->duration_nights ?? $tour->duration_nights }} ночей</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Туристов</span>
                        <span class="font-medium">{{ $adults }}</span>
                    </div>
                </div>
            </div>

            {{-- Promo code --}}
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 mb-5">
                <h3 class="font-semibold text-[var(--navy)] mb-4">Промокод</h3>
                <template x-if="!promoApplied">
                    <div class="flex gap-3">
                        <input type="text" x-model="promoCode" placeholder="FORRIS20"
                               class="flex-1 px-3 py-2.5 border border-[#E8EDF7] rounded-lg text-sm uppercase focus:outline-none focus:border-[var(--blue)] transition-colors">
                        <button type="button" @click="applyPromo()" :disabled="loading || !promoCode"
                                class="px-5 py-2.5 rounded-lg bg-[var(--blue)] text-white text-sm font-semibold disabled:opacity-50">
                            <span x-show="!loading">Применить</span>
                            <span x-show="loading">...</span>
                        </button>
                    </div>
                </template>
                <template x-if="promoApplied">
                    <div class="flex items-center gap-2 text-emerald-600">
                        <span>✓ Промокод применён</span>
                        <span class="font-bold" x-text="promoLabel"></span>
                    </div>
                </template>
                <p x-show="error" x-text="error" class="text-red-500 text-xs mt-2"></p>
            </div>

            {{-- Price breakdown --}}
            <div class="bg-white border border-[#E8EDF7] rounded-2xl p-6 mb-6">
                <h3 class="font-semibold text-[var(--navy)] mb-4">Стоимость</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Цена за тур × {{ $adults }}</span>
                        <span>{{ number_format($date->price, 0, '.', ' ') }} $ × {{ $adults }}</span>
                    </div>
                    <template x-if="discount > 0">
                        <div class="flex justify-between text-emerald-600">
                            <span>Скидка (промокод)</span>
                            <span x-text="'−' + discount.toFixed(0) + ' $'"></span>
                        </div>
                    </template>
                    <div class="flex justify-between font-['Barlow_Condensed'] text-xl font-bold text-[var(--navy)] pt-3 border-t border-[#F0F4FF] mt-3">
                        <span>Итого</span>
                        <span x-text="finalTotal.toLocaleString('ru-RU') + ' $'">{{ number_format($totalPrice, 0, '.', ' ') }} $</span>
                    </div>
                </div>
            </div>

            {{-- Confirm form --}}
            @auth
            <form method="POST" action="{{ route('booking.confirm') }}">
                @csrf
                <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                <input type="hidden" name="date_id" value="{{ $date->id }}">
                <input type="hidden" name="promo_code_id" x-bind:value="promoId">

                <button type="submit"
                        class="w-full py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider transition-all"
                        style="background: linear-gradient(135deg, #C9932A 0%, #F0B943 100%); color: var(--navy);">
                    Подтвердить и перейти к оплате
                </button>
            </form>
            @else
            <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}"
               class="block w-full py-4 rounded-xl font-['Barlow_Condensed'] text-base font-bold uppercase tracking-wider text-white text-center transition-all"
               style="background: linear-gradient(135deg, #1D56CE 0%, #2D6EF0 100%);">
                Войдите для оформления бронирования
            </a>
            @endauth
        </div>
    </div>

@endsection
