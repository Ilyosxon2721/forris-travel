@extends('layouts.admin')

@section('title', $flight ? 'Редактирование рейса' : 'Новый рейс')
@section('page-title', $flight ? 'Редактирование рейса' : 'Новый рейс')

@section('styles')
<style>
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-grid .full-width { grid-column: 1 / -1; }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .form-group label .req { color: var(--red); }

    .form-control {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 6px;
        font-family: 'Barlow', sans-serif;
        font-size: 14px;
        color: var(--text);
        background: #fff;
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(29,86,206,0.1);
    }

    .form-control.is-invalid { border-color: var(--red); }

    .form-error { font-size: 12px; color: var(--red); margin-top: 4px; }
    .form-hint { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

    .toggle-group { display: flex; align-items: center; gap: 10px; padding: 8px 0; }

    .toggle { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
    .toggle input { opacity: 0; width: 0; height: 0; }
    .toggle-slider {
        position: absolute; inset: 0; background: #CBD5E1; border-radius: 12px;
        cursor: pointer; transition: background 0.2s;
    }
    .toggle-slider::before {
        content: ''; position: absolute; left: 3px; top: 3px;
        width: 18px; height: 18px; background: #fff; border-radius: 50%; transition: transform 0.2s;
    }
    .toggle input:checked + .toggle-slider { background: var(--blue); }
    .toggle input:checked + .toggle-slider::before { transform: translateX(20px); }
    .toggle-label { font-size: 14px; font-weight: 500; }

    .route-preview {
        background: var(--bg);
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
        margin-bottom: 24px;
    }

    .route-city {
        text-align: center;
    }

    .route-city .code {
        font-size: 28px;
        font-weight: 700;
        color: var(--navy);
        letter-spacing: 2px;
    }

    .route-city .name {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .route-arrow {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .route-arrow .line {
        width: 80px;
        height: 2px;
        background: var(--blue);
        position: relative;
    }

    .route-arrow .line::after {
        content: '';
        position: absolute;
        right: -2px;
        top: -4px;
        border: 5px solid transparent;
        border-left-color: var(--blue);
    }

    .route-arrow .label {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-footer {
        display: flex; align-items: center; justify-content: space-between;
        margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);
    }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .route-preview { flex-direction: column; gap: 12px; }
        .route-arrow .line { width: 2px; height: 30px; }
        .route-arrow .line::after { right: -4px; top: auto; bottom: -2px; border: 5px solid transparent; border-top-color: var(--blue); }
    }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.flights.index') }}" style="font-size:14px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px;">
            &larr; Назад к списку рейсов
        </a>
    </div>

    @if ($errors->any())
        <div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:8px;padding:16px 20px;margin-bottom:20px;">
            <div style="font-weight:600;color:#991B1B;margin-bottom:8px;">Пожалуйста, исправьте ошибки:</div>
            <ul style="margin:0;padding-left:20px;color:#991B1B;font-size:13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Route preview --}}
    @if ($flight)
        <div class="route-preview">
            <div class="route-city">
                <div class="code">{{ $flight->originCity?->airport_code ?? '???' }}</div>
                <div class="name">{{ $flight->originCity?->name['ru'] ?? '' }}</div>
            </div>
            <div class="route-arrow">
                <div class="label">{{ $flight->flight_number }}</div>
                <div class="line"></div>
                <div class="label">
                    @php
                        $diff = $flight->departure_at->diff($flight->arrival_at);
                        $hours = $diff->h + ($diff->days * 24);
                    @endphp
                    {{ $hours }}ч {{ $diff->i }}мин
                </div>
            </div>
            <div class="route-city">
                <div class="code">{{ $flight->destinationCity?->airport_code ?? '???' }}</div>
                <div class="name">{{ $flight->destinationCity?->name['ru'] ?? '' }}</div>
            </div>
        </div>
    @endif

    <form method="POST"
          action="{{ $flight ? route('admin.flights.update', $flight) : route('admin.flights.store') }}"
          id="flightForm">
        @csrf
        @if ($flight) @method('PUT') @endif

        <div class="card">
            <div class="card-body padded">
                <div class="form-grid">
                    {{-- Flight info --}}
                    <div class="form-group">
                        <label>Номер рейса <span class="req">*</span></label>
                        <input type="text" name="flight_number" class="form-control {{ $errors->has('flight_number') ? 'is-invalid' : '' }}"
                               value="{{ old('flight_number', $flight?->flight_number) }}" placeholder="HY 201" style="text-transform:uppercase;">
                        @error('flight_number') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Авиакомпания <span class="req">*</span></label>
                        <input type="text" name="airline_name" class="form-control {{ $errors->has('airline_name') ? 'is-invalid' : '' }}"
                               value="{{ old('airline_name', $flight?->airline_name) }}" placeholder="Uzbekistan Airways">
                        @error('airline_name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Route --}}
                    <div class="form-group" style="border-top:1px solid var(--border);padding-top:20px;margin-top:8px;">
                        <label>Откуда (город вылета) <span class="req">*</span></label>
                        <select name="origin_city_id" class="form-control {{ $errors->has('origin_city_id') ? 'is-invalid' : '' }}" id="originCity">
                            <option value="">Выберите город</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" data-code="{{ $city->airport_code }}"
                                    {{ old('origin_city_id', $flight?->origin_city_id) == $city->id ? 'selected' : '' }}>
                                    {{ $city->airport_code }} — {{ $city->name['ru'] ?? '' }} ({{ $city->country?->name['ru'] ?? $city->country?->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('origin_city_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group" style="border-top:1px solid var(--border);padding-top:20px;margin-top:8px;">
                        <label>Куда (город прибытия) <span class="req">*</span></label>
                        <select name="destination_city_id" class="form-control {{ $errors->has('destination_city_id') ? 'is-invalid' : '' }}" id="destCity">
                            <option value="">Выберите город</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" data-code="{{ $city->airport_code }}"
                                    {{ old('destination_city_id', $flight?->destination_city_id) == $city->id ? 'selected' : '' }}>
                                    {{ $city->airport_code }} — {{ $city->name['ru'] ?? '' }} ({{ $city->country?->name['ru'] ?? $city->country?->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('destination_city_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Datetime --}}
                    <div class="form-group">
                        <label>Дата и время вылета <span class="req">*</span></label>
                        <input type="datetime-local" name="departure_at" class="form-control {{ $errors->has('departure_at') ? 'is-invalid' : '' }}"
                               value="{{ old('departure_at', $flight?->departure_at?->format('Y-m-d\TH:i')) }}">
                        @error('departure_at') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Дата и время прилёта <span class="req">*</span></label>
                        <input type="datetime-local" name="arrival_at" class="form-control {{ $errors->has('arrival_at') ? 'is-invalid' : '' }}"
                               value="{{ old('arrival_at', $flight?->arrival_at?->format('Y-m-d\TH:i')) }}">
                        @error('arrival_at') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    {{-- Price & class --}}
                    <div class="form-group" style="border-top:1px solid var(--border);padding-top:20px;margin-top:8px;">
                        <label>Класс <span class="req">*</span></label>
                        <select name="flight_class" class="form-control {{ $errors->has('flight_class') ? 'is-invalid' : '' }}">
                            @foreach (['economy' => 'Эконом', 'business' => 'Бизнес', 'first' => 'Первый класс'] as $val => $label)
                                <option value="{{ $val }}" {{ old('flight_class', $flight?->flight_class ?? 'economy') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('flight_class') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group" style="border-top:1px solid var(--border);padding-top:20px;margin-top:8px;">
                        <label>Цена ($) <span class="req">*</span></label>
                        <input type="number" name="price" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                               value="{{ old('price', $flight?->price) }}" step="0.01" min="0" placeholder="350">
                        @error('price') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Количество пересадок <span class="req">*</span></label>
                        <select name="stops" class="form-control {{ $errors->has('stops') ? 'is-invalid' : '' }}">
                            <option value="0" {{ old('stops', $flight?->stops ?? 0) == 0 ? 'selected' : '' }}>Прямой рейс (0)</option>
                            <option value="1" {{ old('stops', $flight?->stops) == 1 ? 'selected' : '' }}>1 пересадка</option>
                            <option value="2" {{ old('stops', $flight?->stops) == 2 ? 'selected' : '' }}>2 пересадки</option>
                            <option value="3" {{ old('stops', $flight?->stops) == 3 ? 'selected' : '' }}>3+ пересадки</option>
                        </select>
                        @error('stops') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Логотип авиакомпании (URL)</label>
                        <input type="text" name="airline_logo" class="form-control"
                               value="{{ old('airline_logo', $flight?->airline_logo) }}" placeholder="https://...">
                        <div class="form-hint">Ссылка на изображение логотипа</div>
                    </div>

                    {{-- Toggle --}}
                    <div class="form-group full-width">
                        <div class="toggle-group">
                            <label class="toggle">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $flight?->is_active ?? true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <span class="toggle-label">Рейс активен</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="form-footer">
            <a href="{{ route('admin.flights.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
            <button type="submit" class="btn btn-primary">
                {{ $flight ? 'Сохранить изменения' : 'Создать рейс' }}
            </button>
        </div>
    </form>
@endsection
