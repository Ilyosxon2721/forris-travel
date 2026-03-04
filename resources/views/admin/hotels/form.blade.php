@extends('layouts.admin')

@section('title', $hotel ? 'Редактирование отеля' : 'Новый отель')
@section('page-title', $hotel ? 'Редактирование отеля' : 'Новый отель')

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

    .tab-btn.has-error { color: var(--red); }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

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

    textarea.form-control { resize: vertical; min-height: 120px; }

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

    /* Rooms table */
    .rooms-table { width: 100%; border-collapse: collapse; }
    .rooms-table th {
        text-align: left; padding: 8px 10px; font-size: 11px; font-weight: 600;
        text-transform: uppercase; color: var(--text-muted); background: var(--bg);
        border-bottom: 1px solid var(--border);
    }
    .rooms-table td {
        padding: 6px 4px; border-bottom: 1px solid var(--border); vertical-align: top;
    }
    .rooms-table .form-control { padding: 6px 8px; font-size: 13px; }

    .btn-remove-room {
        background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B;
        border-radius: 6px; padding: 5px 10px; cursor: pointer;
        font-size: 13px; font-family: 'Barlow', sans-serif;
    }

    /* Photos */
    .photo-upload-zone {
        border: 2px dashed var(--border); border-radius: 12px; padding: 40px;
        text-align: center; cursor: pointer; transition: all 0.2s; background: var(--bg);
    }
    .photo-upload-zone:hover, .photo-upload-zone.dragover {
        border-color: var(--blue); background: rgba(29,86,206,0.04);
    }
    .photo-upload-zone .icon { font-size: 40px; margin-bottom: 8px; }
    .photo-upload-zone p { font-size: 14px; color: var(--text-muted); }

    .photo-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px; margin-top: 20px;
    }
    .photo-card {
        position: relative; border-radius: 8px; overflow: hidden;
        border: 2px solid var(--border); background: var(--bg); transition: border-color 0.2s;
    }
    .photo-card.is-main { border-color: var(--blue); }
    .photo-card img { width: 100%; height: 120px; object-fit: cover; display: block; }
    .photo-card-actions { display: flex; justify-content: space-between; padding: 8px; }
    .photo-card-actions button {
        font-family: 'Barlow', sans-serif; font-size: 11px; padding: 3px 8px;
        border-radius: 4px; cursor: pointer; border: 1px solid var(--border);
        background: #fff; transition: all 0.15s;
    }
    .photo-card-actions .btn-main { color: var(--blue); }
    .photo-card-actions .btn-main:hover { background: #DBEAFE; }
    .photo-card-actions .btn-del { color: #991B1B; }
    .photo-card-actions .btn-del:hover { background: #FEE2E2; }
    .photo-card .main-badge {
        position: absolute; top: 6px; left: 6px; background: var(--blue); color: #fff;
        font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;
    }
    .photo-uploading {
        position: absolute; inset: 0; background: rgba(255,255,255,0.8);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600; color: var(--blue);
    }

    .form-footer {
        display: flex; align-items: center; justify-content: space-between;
        margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);
    }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.hotels.index') }}" style="font-size:14px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px;">
            &larr; Назад к списку отелей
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

    <form method="POST"
          action="{{ $hotel ? route('admin.hotels.update', $hotel) : route('admin.hotels.store') }}"
          id="hotelForm">
        @csrf
        @if ($hotel) @method('PUT') @endif

        {{-- Tabs --}}
        <div class="tabs">
            <button type="button" class="tab-btn active {{ $errors->hasAny(['slug','city_id','stars','status','translations.ru.name','translations.ru.description']) ? 'has-error' : '' }}" data-tab="main">Основное</button>
            <button type="button" class="tab-btn" data-tab="rooms">Номера</button>
            @if ($hotel)
                <button type="button" class="tab-btn" data-tab="photos">Фотографии</button>
            @endif
        </div>

        {{-- TAB: Main --}}
        <div class="tab-panel active" id="tab-main">
            <div class="card">
                <div class="card-body padded">
                    <div class="form-grid">
                        {{-- Translations --}}
                        @php $ruTrans = $hotel?->translations->firstWhere('locale', 'ru'); @endphp
                        <div class="form-group full-width">
                            <label>Название (RU) <span class="req">*</span></label>
                            <input type="text" name="translations[ru][name]" class="form-control {{ $errors->has('translations.ru.name') ? 'is-invalid' : '' }}"
                                   value="{{ old('translations.ru.name', $ruTrans?->name) }}" placeholder="Rixos Premium Saadiyat Island">
                            @error('translations.ru.name') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group full-width">
                            <label>Описание (RU) <span class="req">*</span></label>
                            <textarea name="translations[ru][description]" class="form-control {{ $errors->has('translations.ru.description') ? 'is-invalid' : '' }}"
                                      rows="4" placeholder="Описание отеля на русском...">{{ old('translations.ru.description', $ruTrans?->description) }}</textarea>
                            @error('translations.ru.description') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        @php $uzTrans = $hotel?->translations->firstWhere('locale', 'uz'); @endphp
                        <div class="form-group">
                            <label>Название (UZ)</label>
                            <input type="text" name="translations[uz][name]" class="form-control"
                                   value="{{ old('translations.uz.name', $uzTrans?->name) }}" placeholder="Mehmonxona nomi">
                        </div>
                        <div class="form-group">
                            <label>Название (EN)</label>
                            @php $enTrans = $hotel?->translations->firstWhere('locale', 'en'); @endphp
                            <input type="text" name="translations[en][name]" class="form-control"
                                   value="{{ old('translations.en.name', $enTrans?->name) }}" placeholder="Hotel name">
                        </div>

                        <div class="form-group">
                            <label>Описание (UZ)</label>
                            <textarea name="translations[uz][description]" class="form-control" rows="3"
                                      placeholder="Mehmonxona haqida...">{{ old('translations.uz.description', $uzTrans?->description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Описание (EN)</label>
                            <textarea name="translations[en][description]" class="form-control" rows="3"
                                      placeholder="Hotel description...">{{ old('translations.en.description', $enTrans?->description) }}</textarea>
                        </div>

                        {{-- Main fields --}}
                        <div class="form-group full-width" style="border-top:1px solid var(--border);padding-top:20px;margin-top:8px;">
                            <label>Slug (URL) <span class="req">*</span></label>
                            <input type="text" name="slug" class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                   value="{{ old('slug', $hotel?->slug) }}" placeholder="rixos-premium-saadiyat">
                            <div class="form-hint">Только строчные латинские буквы, цифры и дефисы</div>
                            @error('slug') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Город <span class="req">*</span></label>
                            <select name="city_id" class="form-control {{ $errors->has('city_id') ? 'is-invalid' : '' }}">
                                <option value="">Выберите город</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" {{ old('city_id', $hotel?->city_id) == $city->id ? 'selected' : '' }}>
                                        {{ $city->name['ru'] ?? $city->airport_code }} ({{ $city->country?->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Адрес</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address', $hotel?->address) }}" placeholder="Al Saadiyat Island, Abu Dhabi">
                        </div>

                        <div class="form-group">
                            <label>Звёзды <span class="req">*</span></label>
                            <select name="stars" class="form-control {{ $errors->has('stars') ? 'is-invalid' : '' }}">
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('stars', $hotel?->stars ?? 5) == $i ? 'selected' : '' }}>{{ $i }} {{ str_repeat('★', $i) }}</option>
                                @endfor
                            </select>
                            @error('stars') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Статус <span class="req">*</span></label>
                            <select name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                @foreach (['draft' => 'Черновик', 'active' => 'Активный', 'inactive' => 'Неактивный'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('status', $hotel?->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="form-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label>Широта (Latitude)</label>
                            <input type="number" name="latitude" class="form-control" step="0.00000001"
                                   value="{{ old('latitude', $hotel?->latitude) }}" placeholder="24.5427200">
                        </div>

                        <div class="form-group">
                            <label>Долгота (Longitude)</label>
                            <input type="number" name="longitude" class="form-control" step="0.00000001"
                                   value="{{ old('longitude', $hotel?->longitude) }}" placeholder="54.4384900">
                        </div>

                        <div class="form-group full-width">
                            <div class="toggle-group">
                                <label class="toggle">
                                    <input type="hidden" name="is_featured" value="0">
                                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $hotel?->is_featured) ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span class="toggle-label">Рекомендуемый отель</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Rooms --}}
        <div class="tab-panel" id="tab-rooms">
            <div class="card">
                <div class="card-header">
                    <h3 style="font-size:16px;font-weight:600;">Номера</h3>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addRoomRow()">+ Добавить номер</button>
                </div>
                <div class="card-body" style="overflow-x:auto;">
                    <table class="rooms-table">
                        <thead>
                            <tr>
                                <th>Тип номера</th>
                                <th>Цена/ночь ($)</th>
                                <th>Вместимость</th>
                                <th>Удобства</th>
                                <th style="width:60px;">Акт.</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="roomsBody">
                            @if ($hotel)
                                @foreach ($hotel->rooms as $i => $room)
                                    <tr class="room-row">
                                        <td>
                                            <input type="hidden" name="rooms[{{ $i }}][id]" value="{{ $room->id }}">
                                            <input type="text" name="rooms[{{ $i }}][room_type]" class="form-control" value="{{ $room->room_type }}" placeholder="Standard Double" required>
                                        </td>
                                        <td><input type="number" name="rooms[{{ $i }}][price_per_night]" class="form-control" value="{{ $room->price_per_night }}" step="0.01" min="0" required></td>
                                        <td><input type="number" name="rooms[{{ $i }}][capacity]" class="form-control" value="{{ $room->capacity }}" min="1" required></td>
                                        <td><input type="text" name="rooms[{{ $i }}][amenities]" class="form-control" value="{{ is_array($room->amenities) ? implode(', ', $room->amenities) : '' }}" placeholder="Wi-Fi, TV, Кондиционер"></td>
                                        <td style="text-align:center;">
                                            <input type="hidden" name="rooms[{{ $i }}][is_available]" value="0">
                                            <input type="checkbox" name="rooms[{{ $i }}][is_available]" value="1" {{ $room->is_available ? 'checked' : '' }}>
                                        </td>
                                        <td><button type="button" class="btn-remove-room" onclick="removeRoomRow(this)">✕</button></td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <div id="noRooms" style="text-align:center;padding:40px;color:var(--text-muted);font-size:14px;{{ ($hotel && $hotel->rooms->count()) ? 'display:none;' : '' }}">
                        Нет добавленных номеров. Нажмите «+ Добавить номер».
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB: Photos (only for edit) --}}
        @if ($hotel)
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
                            @foreach ($hotel->images->sortBy('sort_order') as $image)
                                <div class="photo-card {{ $image->is_main ? 'is-main' : '' }}" data-id="{{ $image->id }}">
                                    @if ($image->is_main)
                                        <span class="main-badge">Главное</span>
                                    @endif
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="">
                                    <div class="photo-card-actions">
                                        <button type="button" class="btn-main" onclick="setMainPhoto({{ $hotel->id }}, {{ $image->id }}, this)">
                                            {{ $image->is_main ? '★ Главное' : '☆ Сделать главным' }}
                                        </button>
                                        <button type="button" class="btn-del" onclick="deletePhoto({{ $hotel->id }}, {{ $image->id }}, this)">Удалить</button>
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
            <a href="{{ route('admin.hotels.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
            <button type="submit" class="btn btn-primary">
                {{ $hotel ? 'Сохранить изменения' : 'Создать отель' }}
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

    // ── Rooms ──
    let roomIndex = {{ $hotel ? $hotel->rooms->count() : 0 }};

    function addRoomRow() {
        const tbody = document.getElementById('roomsBody');
        const tr = document.createElement('tr');
        tr.className = 'room-row';
        tr.innerHTML = `
            <td><input type="text" name="rooms[${roomIndex}][room_type]" class="form-control" placeholder="Standard Double" required></td>
            <td><input type="number" name="rooms[${roomIndex}][price_per_night]" class="form-control" step="0.01" min="0" placeholder="100" required></td>
            <td><input type="number" name="rooms[${roomIndex}][capacity]" class="form-control" value="2" min="1" required></td>
            <td><input type="text" name="rooms[${roomIndex}][amenities]" class="form-control" placeholder="Wi-Fi, TV, Кондиционер"></td>
            <td style="text-align:center;">
                <input type="hidden" name="rooms[${roomIndex}][is_available]" value="0">
                <input type="checkbox" name="rooms[${roomIndex}][is_available]" value="1" checked>
            </td>
            <td><button type="button" class="btn-remove-room" onclick="removeRoomRow(this)">✕</button></td>
        `;
        tbody.appendChild(tr);
        roomIndex++;
        document.getElementById('noRooms').style.display = 'none';
    }

    function removeRoomRow(btn) {
        btn.closest('tr').remove();
        if (document.querySelectorAll('.room-row').length === 0) {
            document.getElementById('noRooms').style.display = '';
        }
    }

    // ── Photos ──
    @if ($hotel)
    const hotelId = {{ $hotel->id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const uploadZone = document.getElementById('uploadZone');
    const photoInput = document.getElementById('photoInput');

    uploadZone.addEventListener('click', () => photoInput.click());
    uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('dragover'); });
    uploadZone.addEventListener('dragleave', () => { uploadZone.classList.remove('dragover'); });
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault(); uploadZone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });
    photoInput.addEventListener('change', () => { handleFiles(photoInput.files); photoInput.value = ''; });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            if (file.size > 5 * 1024 * 1024) { alert('Файл ' + file.name + ' слишком большой (макс. 5 МБ)'); return; }
            uploadPhoto(file);
        });
    }

    function uploadPhoto(file) {
        const grid = document.getElementById('photoGrid');
        const card = document.createElement('div');
        card.className = 'photo-card';
        card.innerHTML = '<div style="height:120px;background:var(--bg);"></div><div class="photo-uploading">Загрузка...</div>';
        grid.appendChild(card);

        const formData = new FormData();
        formData.append('image', file);

        fetch(`/admin/hotels/${hotelId}/images`, {
            method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken }, body: formData,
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
                        <button type="button" class="btn-main" onclick="setMainPhoto(${hotelId}, ${img.id}, this)">
                            ${img.is_main ? '★ Главное' : '☆ Сделать главным'}
                        </button>
                        <button type="button" class="btn-del" onclick="deletePhoto(${hotelId}, ${img.id}, this)">Удалить</button>
                    </div>`;
            } else { card.remove(); alert('Ошибка загрузки'); }
        })
        .catch(() => { card.remove(); alert('Ошибка загрузки'); });
    }

    function setMainPhoto(hotelId, imageId, btn) {
        fetch(`/admin/hotels/${hotelId}/images/${imageId}/main`, {
            method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.photo-card').forEach(c => {
                    c.classList.remove('is-main');
                    const badge = c.querySelector('.main-badge'); if (badge) badge.remove();
                    const mainBtn = c.querySelector('.btn-main'); if (mainBtn) mainBtn.textContent = '☆ Сделать главным';
                });
                const card = btn.closest('.photo-card');
                card.classList.add('is-main');
                const badgeEl = document.createElement('span');
                badgeEl.className = 'main-badge'; badgeEl.textContent = 'Главное';
                card.insertBefore(badgeEl, card.firstChild);
                btn.textContent = '★ Главное';
            }
        });
    }

    function deletePhoto(hotelId, imageId, btn) {
        if (!confirm('Удалить это фото?')) return;
        fetch(`/admin/hotels/${hotelId}/images/${imageId}`, {
            method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        })
        .then(r => r.json())
        .then(data => { if (data.success) btn.closest('.photo-card').remove(); });
    }
    @endif
</script>
@endsection
