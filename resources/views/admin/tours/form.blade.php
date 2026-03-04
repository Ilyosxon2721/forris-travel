@extends('layouts.admin')

@section('title', $tour ? 'Редактирование тура' : 'Новый тур')
@section('page-title', $tour ? 'Редактирование тура' : 'Новый тур')

@section('styles')
<style>
    .tabs {
        display: flex;
        gap: 0;
        border-bottom: 2px solid var(--border);
        margin-bottom: 24px;
        overflow-x: auto;
    }

    .tab-btn {
        padding: 12px 20px;
        font-family: 'Barlow', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .tab-btn:hover { color: var(--text); }

    .tab-btn.active {
        color: var(--blue);
        border-bottom-color: var(--blue);
        font-weight: 600;
    }

    .tab-btn.has-error {
        color: var(--red);
    }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .form-group {
        margin-bottom: 0;
    }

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

    .form-control.is-invalid {
        border-color: var(--red);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .form-error {
        font-size: 12px;
        color: var(--red);
        margin-top: 4px;
    }

    .form-hint {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .toggle-group {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
    }

    .toggle {
        position: relative;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }

    .toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        inset: 0;
        background: #CBD5E1;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .toggle-slider::before {
        content: '';
        position: absolute;
        left: 3px;
        top: 3px;
        width: 18px;
        height: 18px;
        background: #fff;
        border-radius: 50%;
        transition: transform 0.2s;
    }

    .toggle input:checked + .toggle-slider {
        background: var(--blue);
    }

    .toggle input:checked + .toggle-slider::before {
        transform: translateX(20px);
    }

    .toggle-label {
        font-size: 14px;
        font-weight: 500;
    }

    /* Dates table */
    .dates-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dates-table th {
        text-align: left;
        padding: 8px 10px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        background: var(--bg);
        border-bottom: 1px solid var(--border);
    }

    .dates-table td {
        padding: 6px 4px;
        border-bottom: 1px solid var(--border);
        vertical-align: top;
    }

    .dates-table .form-control {
        padding: 6px 8px;
        font-size: 13px;
    }

    .btn-remove-date {
        background: #FEE2E2;
        border: 1px solid #FCA5A5;
        color: #991B1B;
        border-radius: 6px;
        padding: 5px 10px;
        cursor: pointer;
        font-size: 13px;
        font-family: 'Barlow', sans-serif;
    }

    /* Photos */
    .photo-upload-zone {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--bg);
    }

    .photo-upload-zone:hover,
    .photo-upload-zone.dragover {
        border-color: var(--blue);
        background: rgba(29,86,206,0.04);
    }

    .photo-upload-zone .icon {
        font-size: 40px;
        margin-bottom: 8px;
    }

    .photo-upload-zone p {
        font-size: 14px;
        color: var(--text-muted);
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
        margin-top: 20px;
    }

    .photo-card {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--border);
        background: var(--bg);
        transition: border-color 0.2s;
    }

    .photo-card.is-main {
        border-color: var(--blue);
    }

    .photo-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
    }

    .photo-card-actions {
        display: flex;
        justify-content: space-between;
        padding: 8px;
    }

    .photo-card-actions button {
        font-family: 'Barlow', sans-serif;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 4px;
        cursor: pointer;
        border: 1px solid var(--border);
        background: #fff;
        transition: all 0.15s;
    }

    .photo-card-actions .btn-main {
        color: var(--blue);
    }

    .photo-card-actions .btn-main:hover {
        background: #DBEAFE;
    }

    .photo-card-actions .btn-del {
        color: #991B1B;
    }

    .photo-card-actions .btn-del:hover {
        background: #FEE2E2;
    }

    .photo-card .main-badge {
        position: absolute;
        top: 6px;
        left: 6px;
        background: var(--blue);
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        text-transform: uppercase;
    }

    .photo-uploading {
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: var(--blue);
    }

    /* Form footer */
    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
    }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .tabs { gap: 0; }
        .tab-btn { padding: 10px 14px; font-size: 13px; }
    }
</style>
@endsection

@section('content')
    {{-- Back link --}}
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.tours.index') }}" style="font-size:14px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px;">
            &larr; Назад к списку туров
        </a>
    </div>

    {{-- Validation errors --}}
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

    <form method="POST"
          action="{{ $tour ? route('admin.tours.update', $tour) : route('admin.tours.store') }}"
          id="tourForm">
        @csrf
        @if ($tour) @method('PUT') @endif

        {{-- Tabs --}}
        <div class="tabs">
            <button type="button" class="tab-btn active {{ $errors->hasAny(['slug','country_id','tour_type','meal_type','stars','price_from','price_to','duration_nights','status']) ? 'has-error' : '' }}" data-tab="main">Основное</button>
            <button type="button" class="tab-btn {{ $errors->hasAny(['translations.ru.title','translations.ru.description']) ? 'has-error' : '' }}" data-tab="ru">Описание RU</button>
            <button type="button" class="tab-btn" data-tab="uz">Описание UZ</button>
            <button type="button" class="tab-btn" data-tab="en">Описание EN</button>
            <button type="button" class="tab-btn" data-tab="dates">Даты вылетов</button>
            @if ($tour)
                <button type="button" class="tab-btn" data-tab="photos">Фотографии</button>
            @endif
        </div>

        {{-- TAB: Main --}}
        <div class="tab-panel active" id="tab-main">
            <div class="card">
                <div class="card-body padded">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Slug (URL) <span class="req">*</span></label>
                            <input type="text" name="slug" class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                   value="{{ old('slug', $tour?->slug) }}" placeholder="turkey-antalya-summer-2026">
                            <div class="form-hint">Только строчные латинские буквы, цифры и дефисы</div>
                            @error('slug') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Страна <span class="req">*</span></label>
                            <select name="country_id" class="form-control {{ $errors->has('country_id') ? 'is-invalid' : '' }}">
                                <option value="">Выберите страну</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_id', $tour?->country_id) == $country->id ? 'selected' : '' }}>
                                        {{ $country->flag_emoji }} {{ $country->name['ru'] ?? $country->code }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Город</label>
                            <select name="city_id" class="form-control">
                                <option value="">— не выбран —</option>
                            </select>
                            <div class="form-hint">Города загружаются после выбора страны</div>
                        </div>

                        <div class="form-group">
                            <label>Тип тура <span class="req">*</span></label>
                            <select name="tour_type" class="form-control {{ $errors->has('tour_type') ? 'is-invalid' : '' }}">
                                <option value="">Выберите тип</option>
                                @foreach (['beach' => 'Пляжный', 'excursion' => 'Экскурсионный', 'ski' => 'Горнолыжный', 'medical' => 'Лечебный', 'adventure' => 'Приключения', 'honeymoon' => 'Свадебный'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('tour_type', $tour?->tour_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('tour_type') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Питание <span class="req">*</span></label>
                            <select name="meal_type" class="form-control {{ $errors->has('meal_type') ? 'is-invalid' : '' }}">
                                <option value="">Выберите тип</option>
                                @foreach (['ai' => 'All Inclusive', 'uai' => 'Ultra All Inclusive', 'bb' => 'Bed & Breakfast', 'hb' => 'Half Board', 'fb' => 'Full Board', 'ro' => 'Room Only'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('meal_type', $tour?->meal_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('meal_type') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Звёзды <span class="req">*</span></label>
                            <select name="stars" class="form-control {{ $errors->has('stars') ? 'is-invalid' : '' }}">
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('stars', $tour?->stars) == $i ? 'selected' : '' }}>{{ $i }} {{ str_repeat('★', $i) }}</option>
                                @endfor
                            </select>
                            @error('stars') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Цена от ($) <span class="req">*</span></label>
                            <input type="number" name="price_from" class="form-control {{ $errors->has('price_from') ? 'is-invalid' : '' }}"
                                   value="{{ old('price_from', $tour?->price_from) }}" step="0.01" min="0" placeholder="500">
                            @error('price_from') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Цена до ($)</label>
                            <input type="number" name="price_to" class="form-control {{ $errors->has('price_to') ? 'is-invalid' : '' }}"
                                   value="{{ old('price_to', $tour?->price_to) }}" step="0.01" min="0" placeholder="1500">
                            @error('price_to') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Кол-во ночей <span class="req">*</span></label>
                            <input type="number" name="duration_nights" class="form-control {{ $errors->has('duration_nights') ? 'is-invalid' : '' }}"
                                   value="{{ old('duration_nights', $tour?->duration_nights) }}" min="1" placeholder="7">
                            @error('duration_nights') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Статус <span class="req">*</span></label>
                            <select name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                @foreach (['draft' => 'Черновик', 'active' => 'Активный', 'inactive' => 'Неактивный', 'sold_out' => 'Распродан'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('status', $tour?->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Сортировка</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $tour?->sort_order ?? 0) }}" min="0">
                        </div>

                        <div class="form-group full-width">
                            <div style="display:flex;gap:32px;">
                                <div class="toggle-group">
                                    <label class="toggle">
                                        <input type="hidden" name="is_hot" value="0">
                                        <input type="checkbox" name="is_hot" value="1" {{ old('is_hot', $tour?->is_hot) ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="toggle-label">Горящий тур (HOT)</span>
                                </div>
                                <div class="toggle-group">
                                    <label class="toggle">
                                        <input type="hidden" name="is_featured" value="0">
                                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $tour?->is_featured) ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="toggle-label">Рекомендуемый</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Description RU --}}
        <div class="tab-panel" id="tab-ru">
            <div class="card">
                <div class="card-body padded">
                    @php $ruTrans = $tour?->translations->firstWhere('locale', 'ru'); @endphp
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Название <span class="req">*</span></label>
                            <input type="text" name="translations[ru][title]" class="form-control {{ $errors->has('translations.ru.title') ? 'is-invalid' : '' }}"
                                   value="{{ old('translations.ru.title', $ruTrans?->title) }}" placeholder="Горящий тур в Анталью">
                            @error('translations.ru.title') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group full-width">
                            <label>Описание <span class="req">*</span></label>
                            <textarea name="translations[ru][description]" class="form-control {{ $errors->has('translations.ru.description') ? 'is-invalid' : '' }}"
                                      rows="6" placeholder="Подробное описание тура...">{{ old('translations.ru.description', $ruTrans?->description) }}</textarea>
                            @error('translations.ru.description') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group full-width">
                            <label>Программа тура</label>
                            <textarea name="translations[ru][itinerary]" class="form-control" rows="5"
                                      placeholder="День 1: Прибытие...">{{ old('translations.ru.itinerary', $ruTrans?->itinerary) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Включено в стоимость</label>
                            <textarea name="translations[ru][included]" class="form-control" rows="4"
                                      placeholder="Перелёт, трансфер, проживание...">{{ old('translations.ru.included', $ruTrans?->included) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Не включено</label>
                            <textarea name="translations[ru][excluded]" class="form-control" rows="4"
                                      placeholder="Виза, страховка, экскурсии...">{{ old('translations.ru.excluded', $ruTrans?->excluded) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Description UZ --}}
        <div class="tab-panel" id="tab-uz">
            <div class="card">
                <div class="card-body padded">
                    @php $uzTrans = $tour?->translations->firstWhere('locale', 'uz'); @endphp
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Sarlavha (Название)</label>
                            <input type="text" name="translations[uz][title]" class="form-control"
                                   value="{{ old('translations.uz.title', $uzTrans?->title) }}" placeholder="Tur nomi">
                        </div>

                        <div class="form-group full-width">
                            <label>Tavsif (Описание)</label>
                            <textarea name="translations[uz][description]" class="form-control" rows="6"
                                      placeholder="Tur haqida batafsil...">{{ old('translations.uz.description', $uzTrans?->description) }}</textarea>
                        </div>

                        <div class="form-group full-width">
                            <label>Dastur (Программа)</label>
                            <textarea name="translations[uz][itinerary]" class="form-control" rows="5"
                                      placeholder="1-kun: Kelish...">{{ old('translations.uz.itinerary', $uzTrans?->itinerary) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Narxga kiritilgan (Включено)</label>
                            <textarea name="translations[uz][included]" class="form-control" rows="4"
                                      placeholder="Parvoz, transfer, turar joy...">{{ old('translations.uz.included', $uzTrans?->included) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Kiritilmagan (Не включено)</label>
                            <textarea name="translations[uz][excluded]" class="form-control" rows="4"
                                      placeholder="Viza, sug'urta...">{{ old('translations.uz.excluded', $uzTrans?->excluded) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Description EN --}}
        <div class="tab-panel" id="tab-en">
            <div class="card">
                <div class="card-body padded">
                    @php $enTrans = $tour?->translations->firstWhere('locale', 'en'); @endphp
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Title</label>
                            <input type="text" name="translations[en][title]" class="form-control"
                                   value="{{ old('translations.en.title', $enTrans?->title) }}" placeholder="Hot tour to Antalya">
                        </div>

                        <div class="form-group full-width">
                            <label>Description</label>
                            <textarea name="translations[en][description]" class="form-control" rows="6"
                                      placeholder="Detailed tour description...">{{ old('translations.en.description', $enTrans?->description) }}</textarea>
                        </div>

                        <div class="form-group full-width">
                            <label>Itinerary</label>
                            <textarea name="translations[en][itinerary]" class="form-control" rows="5"
                                      placeholder="Day 1: Arrival...">{{ old('translations.en.itinerary', $enTrans?->itinerary) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Included</label>
                            <textarea name="translations[en][included]" class="form-control" rows="4"
                                      placeholder="Flight, transfer, accommodation...">{{ old('translations.en.included', $enTrans?->included) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Excluded</label>
                            <textarea name="translations[en][excluded]" class="form-control" rows="4"
                                      placeholder="Visa, insurance, excursions...">{{ old('translations.en.excluded', $enTrans?->excluded) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Dates --}}
        <div class="tab-panel" id="tab-dates">
            <div class="card">
                <div class="card-header">
                    <h3 style="font-size:16px;font-weight:600;">Даты вылетов</h3>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addDateRow()">+ Добавить дату</button>
                </div>
                <div class="card-body" style="overflow-x:auto;">
                    <table class="dates-table">
                        <thead>
                            <tr>
                                <th>Вылет</th>
                                <th>Возврат</th>
                                <th>Аэропорт</th>
                                <th>Мест всего</th>
                                <th>Доступно</th>
                                <th>Цена ($)</th>
                                <th style="width:60px;">Акт.</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="datesBody">
                            @if ($tour)
                                @foreach ($tour->dates as $i => $date)
                                    <tr class="date-row">
                                        <td>
                                            <input type="hidden" name="dates[{{ $i }}][id]" value="{{ $date->id }}">
                                            <input type="date" name="dates[{{ $i }}][departure_date]" class="form-control" value="{{ $date->departure_date->format('Y-m-d') }}" required>
                                        </td>
                                        <td><input type="date" name="dates[{{ $i }}][return_date]" class="form-control" value="{{ $date->return_date->format('Y-m-d') }}" required></td>
                                        <td><input type="text" name="dates[{{ $i }}][departure_airport]" class="form-control" value="{{ $date->departure_airport }}" placeholder="TAS" required></td>
                                        <td><input type="number" name="dates[{{ $i }}][seats_total]" class="form-control" value="{{ $date->seats_total }}" min="1" required></td>
                                        <td><input type="number" name="dates[{{ $i }}][seats_available]" class="form-control" value="{{ $date->seats_available }}" min="0" required></td>
                                        <td><input type="number" name="dates[{{ $i }}][price]" class="form-control" value="{{ $date->price }}" step="0.01" min="0" required></td>
                                        <td style="text-align:center;">
                                            <input type="hidden" name="dates[{{ $i }}][is_active]" value="0">
                                            <input type="checkbox" name="dates[{{ $i }}][is_active]" value="1" {{ $date->is_active ? 'checked' : '' }}>
                                        </td>
                                        <td><button type="button" class="btn-remove-date" onclick="removeDateRow(this)">✕</button></td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <div id="noDates" style="text-align:center;padding:40px;color:var(--text-muted);font-size:14px;{{ ($tour && $tour->dates->count()) ? 'display:none;' : '' }}">
                        Нет добавленных дат. Нажмите «+ Добавить дату» для добавления.
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Photos (only for edit) --}}
        @if ($tour)
            <div class="tab-panel" id="tab-photos">
                <div class="card">
                    <div class="card-body padded">
                        <div class="photo-upload-zone" id="uploadZone">
                            <div class="icon">📷</div>
                            <p><strong>Перетащите фотографии сюда</strong> или нажмите для выбора</p>
                            <p style="font-size:12px;margin-top:4px;">JPG, PNG до 5 МБ</p>
                            <input type="file" id="photoInput" accept="image/*" multiple style="display:none;">
                        </div>

                        <div class="photo-grid" id="photoGrid">
                            @foreach ($tour->images->sortBy('sort_order') as $image)
                                <div class="photo-card {{ $image->is_main ? 'is-main' : '' }}" data-id="{{ $image->id }}">
                                    @if ($image->is_main)
                                        <span class="main-badge">Главное</span>
                                    @endif
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->alt_text }}">
                                    <div class="photo-card-actions">
                                        <button type="button" class="btn-main" onclick="setMainPhoto({{ $tour->id }}, {{ $image->id }}, this)">
                                            {{ $image->is_main ? '★ Главное' : '☆ Сделать главным' }}
                                        </button>
                                        <button type="button" class="btn-del" onclick="deletePhoto({{ $tour->id }}, {{ $image->id }}, this)">Удалить</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Footer --}}
        <div class="form-footer">
            <a href="{{ route('admin.tours.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
            <button type="submit" class="btn btn-primary">
                {{ $tour ? 'Сохранить изменения' : 'Создать тур' }}
            </button>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    // ── Tabs ──
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });

    // ── Dates ──
    let dateIndex = {{ $tour ? $tour->dates->count() : 0 }};

    function addDateRow() {
        const tbody = document.getElementById('datesBody');
        const tr = document.createElement('tr');
        tr.className = 'date-row';
        tr.innerHTML = `
            <td><input type="date" name="dates[${dateIndex}][departure_date]" class="form-control" required></td>
            <td><input type="date" name="dates[${dateIndex}][return_date]" class="form-control" required></td>
            <td><input type="text" name="dates[${dateIndex}][departure_airport]" class="form-control" placeholder="TAS" required></td>
            <td><input type="number" name="dates[${dateIndex}][seats_total]" class="form-control" value="20" min="1" required></td>
            <td><input type="number" name="dates[${dateIndex}][seats_available]" class="form-control" value="20" min="0" required></td>
            <td><input type="number" name="dates[${dateIndex}][price]" class="form-control" step="0.01" min="0" required></td>
            <td style="text-align:center;">
                <input type="hidden" name="dates[${dateIndex}][is_active]" value="0">
                <input type="checkbox" name="dates[${dateIndex}][is_active]" value="1" checked>
            </td>
            <td><button type="button" class="btn-remove-date" onclick="removeDateRow(this)">✕</button></td>
        `;
        tbody.appendChild(tr);
        dateIndex++;
        document.getElementById('noDates').style.display = 'none';
    }

    function removeDateRow(btn) {
        btn.closest('tr').remove();
        if (document.querySelectorAll('.date-row').length === 0) {
            document.getElementById('noDates').style.display = '';
        }
    }

    // ── Photos (only when editing) ──
    @if ($tour)
    const tourId = {{ $tour->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const uploadZone = document.getElementById('uploadZone');
    const photoInput = document.getElementById('photoInput');

    uploadZone.addEventListener('click', () => photoInput.click());

    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });

    photoInput.addEventListener('change', () => {
        handleFiles(photoInput.files);
        photoInput.value = '';
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Файл ' + file.name + ' слишком большой (макс. 5 МБ)');
                return;
            }
            uploadPhoto(file);
        });
    }

    function uploadPhoto(file) {
        const grid = document.getElementById('photoGrid');

        // Create placeholder
        const card = document.createElement('div');
        card.className = 'photo-card';
        card.innerHTML = '<div style="height:120px;background:var(--bg);"></div><div class="photo-uploading">Загрузка...</div>';
        grid.appendChild(card);

        const formData = new FormData();
        formData.append('image', file);

        fetch(`/admin/tours/${tourId}/images`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData,
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const img = data.image;
                card.dataset.id = img.id;
                if (img.is_main) card.classList.add('is-main');
                card.innerHTML = `
                    ${img.is_main ? '<span class="main-badge">Главное</span>' : ''}
                    <img src="${data.url}" alt="">
                    <div class="photo-card-actions">
                        <button type="button" class="btn-main" onclick="setMainPhoto(${tourId}, ${img.id}, this)">
                            ${img.is_main ? '★ Главное' : '☆ Сделать главным'}
                        </button>
                        <button type="button" class="btn-del" onclick="deletePhoto(${tourId}, ${img.id}, this)">Удалить</button>
                    </div>
                `;
            } else {
                card.remove();
                alert('Ошибка загрузки');
            }
        })
        .catch(() => {
            card.remove();
            alert('Ошибка загрузки');
        });
    }

    function setMainPhoto(tourId, imageId, btn) {
        fetch(`/admin/tours/${tourId}/images/${imageId}/main`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Reset all
                document.querySelectorAll('.photo-card').forEach(c => {
                    c.classList.remove('is-main');
                    const badge = c.querySelector('.main-badge');
                    if (badge) badge.remove();
                    const mainBtn = c.querySelector('.btn-main');
                    if (mainBtn) mainBtn.textContent = '☆ Сделать главным';
                });
                // Set current
                const card = btn.closest('.photo-card');
                card.classList.add('is-main');
                const badgeEl = document.createElement('span');
                badgeEl.className = 'main-badge';
                badgeEl.textContent = 'Главное';
                card.insertBefore(badgeEl, card.firstChild);
                btn.textContent = '★ Главное';
            }
        });
    }

    function deletePhoto(tourId, imageId, btn) {
        if (!confirm('Удалить это фото?')) return;

        fetch(`/admin/tours/${tourId}/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                btn.closest('.photo-card').remove();
            }
        });
    }
    @endif
</script>
@endsection
