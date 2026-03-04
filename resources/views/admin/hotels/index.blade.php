@extends('layouts.admin')

@section('title', 'Отели')
@section('page-title', 'Отели')

@section('content')
    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Управление отелями</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $hotels->total() }}</p>
        </div>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">+ Добавить отель</a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.hotels.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Название отеля..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:180px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Город</label>
                    <select name="city_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все города</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>
                                {{ $city->name['ru'] ?? $city->airport_code }} ({{ $city->country?->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:120px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Звёзды</label>
                    <select name="stars" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('stars') == $i ? 'selected' : '' }}>{{ $i }} {{ str_repeat('★', $i) }}</option>
                        @endfor
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Черновик</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активный</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивный</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.hotels.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">Фото</th>
                        <th>Название</th>
                        <th>Город</th>
                        <th>Звёзды</th>
                        <th>Рейтинг</th>
                        <th>Номеров</th>
                        <th>Статус</th>
                        <th>Создан</th>
                        <th style="width:100px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hotels as $hotel)
                        @php
                            $t = $hotel->translations->firstWhere('locale', 'ru');
                            $img = $hotel->images->firstWhere('is_main', true) ?? $hotel->images->first();
                        @endphp
                        <tr>
                            <td>
                                @if ($img)
                                    <div style="width:48px;height:36px;border-radius:4px;overflow:hidden;background:var(--bg);">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                @else
                                    <div style="width:48px;height:36px;border-radius:4px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:18px;">🏨</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.hotels.edit', $hotel) }}" style="font-weight:600;color:var(--blue);">
                                    {{ $t?->name ?? '(без названия)' }}
                                </a>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $hotel->slug }}</div>
                            </td>
                            <td>
                                {{ $hotel->city?->name['ru'] ?? '—' }}
                                <div style="font-size:12px;color:var(--text-muted);">{{ $hotel->city?->country?->name['ru'] ?? '' }}</div>
                            </td>
                            <td style="color:#F59E0B;letter-spacing:2px;">{{ str_repeat('★', $hotel->stars) }}</td>
                            <td>
                                @if ($hotel->rating)
                                    <span style="font-weight:600;">{{ number_format($hotel->rating, 1) }}</span>
                                    <span style="font-size:12px;color:var(--text-muted);">({{ $hotel->reviews_count }})</span>
                                @else
                                    <span style="color:var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td>{{ $hotel->rooms->count() }}</td>
                            <td>
                                @switch($hotel->status)
                                    @case('draft') <span class="badge badge-gray">Черновик</span> @break
                                    @case('active') <span class="badge badge-green">Активный</span> @break
                                    @case('inactive') <span class="badge badge-yellow">Неактивный</span> @break
                                @endswitch
                                @if ($hotel->is_featured) <span class="badge badge-blue" style="margin-left:4px;">TOP</span> @endif
                            </td>
                            <td style="font-size:13px;color:var(--text-muted);">{{ $hotel->created_at->format('d.m.Y') }}</td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);" title="Редактировать">✏️</a>
                                    <form method="POST" action="{{ route('admin.hotels.destroy', $hotel) }}" style="display:inline;"
                                        onsubmit="return confirm('Удалить отель «{{ $t?->name }}»?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B;" title="Удалить">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:48px;color:var(--text-muted);">
                                <div style="font-size:40px;margin-bottom:8px;">🏨</div>
                                Отели не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($hotels->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;">
            {{ $hotels->links() }}
        </div>
    @endif
@endsection
