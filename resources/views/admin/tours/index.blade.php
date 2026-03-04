@extends('layouts.admin')

@section('title', 'Туры')
@section('page-title', 'Туры')

@section('content')
    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Управление турами</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $tours->total() }}</p>
        </div>
        <a href="{{ route('admin.tours.create') }}" class="btn btn-primary">+ Добавить тур</a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.tours.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Название тура..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:160px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Страна</label>
                    <select name="country_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все страны</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                {{ $country->flag_emoji }} {{ $country->name['ru'] ?? $country->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Черновик</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активный</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивный</option>
                        <option value="sold_out" {{ request('status') === 'sold_out' ? 'selected' : '' }}>Распродан</option>
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Тип</label>
                    <select name="tour_type" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все типы</option>
                        <option value="beach" {{ request('tour_type') === 'beach' ? 'selected' : '' }}>Пляжный</option>
                        <option value="excursion" {{ request('tour_type') === 'excursion' ? 'selected' : '' }}>Экскурсионный</option>
                        <option value="ski" {{ request('tour_type') === 'ski' ? 'selected' : '' }}>Горнолыжный</option>
                        <option value="medical" {{ request('tour_type') === 'medical' ? 'selected' : '' }}>Лечебный</option>
                        <option value="adventure" {{ request('tour_type') === 'adventure' ? 'selected' : '' }}>Приключения</option>
                        <option value="honeymoon" {{ request('tour_type') === 'honeymoon' ? 'selected' : '' }}>Свадебный</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.tours.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk Actions + Table --}}
    <form method="POST" action="{{ route('admin.tours.bulk') }}" id="bulkForm">
        @csrf
        <div class="card">
            <div class="card-header">
                <div style="display:flex;align-items:center;gap:12px;">
                    <select name="action" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:13px;background:#fff;">
                        <option value="">Массовое действие</option>
                        <option value="activate">Активировать</option>
                        <option value="deactivate">Деактивировать</option>
                        <option value="delete">Удалить</option>
                    </select>
                    <button type="submit" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);"
                        onclick="return confirm('Выполнить действие для выбранных туров?')">Применить</button>
                </div>
                <div style="font-size:13px;color:var(--text-muted);">
                    Выбрано: <span id="selectedCount">0</span>
                </div>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px;"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
                            <th style="width:60px;">Фото</th>
                            <th>Название</th>
                            <th>Страна</th>
                            <th>Цена от</th>
                            <th>Ночей</th>
                            <th>Тип</th>
                            <th>Статус</th>
                            <th>Создан</th>
                            <th style="width:100px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tours as $tour)
                            @php
                                $t = $tour->translations->firstWhere('locale', 'ru');
                                $img = $tour->images->firstWhere('is_main', true) ?? $tour->images->first();
                            @endphp
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="{{ $tour->id }}" class="tour-check" onchange="updateCount()"></td>
                                <td>
                                    @if ($img)
                                        <div style="width:48px;height:36px;border-radius:4px;overflow:hidden;background:var(--bg);">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        </div>
                                    @else
                                        <div style="width:48px;height:36px;border-radius:4px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:18px;">🌍</div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.tours.edit', $tour) }}" style="font-weight:600;color:var(--blue);">
                                        {{ $t?->title ?? '(без названия)' }}
                                    </a>
                                    <div style="font-size:12px;color:var(--text-muted);">{{ $tour->slug }}</div>
                                </td>
                                <td>{{ $tour->country?->flag_emoji }} {{ $tour->country?->name['ru'] ?? '—' }}</td>
                                <td style="font-weight:600;">{{ number_format($tour->price_from, 0, '.', ' ') }} $</td>
                                <td>{{ $tour->duration_nights }}</td>
                                <td>
                                    @switch($tour->tour_type)
                                        @case('beach') <span class="badge badge-blue">Пляжный</span> @break
                                        @case('excursion') <span class="badge badge-green">Экскурсия</span> @break
                                        @case('ski') <span class="badge badge-blue">Горнолыжный</span> @break
                                        @case('medical') <span class="badge badge-green">Лечебный</span> @break
                                        @case('adventure') <span class="badge badge-yellow">Приключения</span> @break
                                        @case('honeymoon') <span class="badge badge-red">Свадебный</span> @break
                                    @endswitch
                                </td>
                                <td>
                                    @switch($tour->status)
                                        @case('draft') <span class="badge badge-gray">Черновик</span> @break
                                        @case('active') <span class="badge badge-green">Активный</span> @break
                                        @case('inactive') <span class="badge badge-yellow">Неактивный</span> @break
                                        @case('sold_out') <span class="badge badge-red">Распродан</span> @break
                                    @endswitch
                                    @if ($tour->is_hot) <span class="badge badge-red" style="margin-left:4px;">HOT</span> @endif
                                </td>
                                <td style="font-size:13px;color:var(--text-muted);">{{ $tour->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('admin.tours.edit', $tour) }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);" title="Редактировать">✏️</a>
                                        <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" style="display:inline;"
                                            onsubmit="return confirm('Удалить тур «{{ $t?->title }}»?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B;" title="Удалить">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" style="text-align:center;padding:48px;color:var(--text-muted);">
                                    <div style="font-size:40px;margin-bottom:8px;">🌍</div>
                                    Туры не найдены
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>

    {{-- Pagination --}}
    @if ($tours->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;">
            {{ $tours->links() }}
        </div>
    @endif
@endsection

@section('scripts')
<script>
    function toggleAll(el) {
        document.querySelectorAll('.tour-check').forEach(cb => cb.checked = el.checked);
        updateCount();
    }
    function updateCount() {
        const count = document.querySelectorAll('.tour-check:checked').length;
        document.getElementById('selectedCount').textContent = count;
    }
</script>
@endsection
