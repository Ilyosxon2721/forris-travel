@extends('layouts.admin')

@section('title', 'Авиабилеты')
@section('page-title', 'Авиабилеты')

@section('content')
    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Управление рейсами</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $flights->total() }}</p>
        </div>
        <a href="{{ route('admin.flights.create') }}" class="btn btn-primary">+ Добавить рейс</a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.flights.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:180px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Номер рейса, авиакомпания..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:160px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Откуда</label>
                    <select name="origin_city_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ request('origin_city_id') == $city->id ? 'selected' : '' }}>
                                {{ $city->airport_code }} — {{ $city->name['ru'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:160px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Куда</label>
                    <select name="destination_city_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ request('destination_city_id') == $city->id ? 'selected' : '' }}>
                                {{ $city->airport_code }} — {{ $city->name['ru'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:130px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Класс</label>
                    <select name="flight_class" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="economy" {{ request('flight_class') === 'economy' ? 'selected' : '' }}>Эконом</option>
                        <option value="business" {{ request('flight_class') === 'business' ? 'selected' : '' }}>Бизнес</option>
                        <option value="first" {{ request('flight_class') === 'first' ? 'selected' : '' }}>Первый</option>
                    </select>
                </div>
                <div style="min-width:120px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активный</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Неактивный</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.flights.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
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
                        <th>Рейс</th>
                        <th>Маршрут</th>
                        <th>Авиакомпания</th>
                        <th>Дата вылета</th>
                        <th>Дата прилёта</th>
                        <th>Класс</th>
                        <th>Пересадки</th>
                        <th>Цена</th>
                        <th>Статус</th>
                        <th style="width:100px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($flights as $flight)
                        <tr>
                            <td style="font-weight:600;font-family:monospace;font-size:14px;">{{ $flight->flight_number }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span style="font-weight:600;">{{ $flight->originCity?->airport_code ?? '?' }}</span>
                                    <span style="color:var(--text-muted);font-size:16px;">→</span>
                                    <span style="font-weight:600;">{{ $flight->destinationCity?->airport_code ?? '?' }}</span>
                                </div>
                                <div style="font-size:12px;color:var(--text-muted);">
                                    {{ $flight->originCity?->name['ru'] ?? '' }} → {{ $flight->destinationCity?->name['ru'] ?? '' }}
                                </div>
                            </td>
                            <td>{{ $flight->airline_name }}</td>
                            <td style="font-size:13px;">
                                <div style="font-weight:600;">{{ $flight->departure_at->format('d.m.Y') }}</div>
                                <div style="color:var(--text-muted);">{{ $flight->departure_at->format('H:i') }}</div>
                            </td>
                            <td style="font-size:13px;">
                                <div style="font-weight:600;">{{ $flight->arrival_at->format('d.m.Y') }}</div>
                                <div style="color:var(--text-muted);">{{ $flight->arrival_at->format('H:i') }}</div>
                            </td>
                            <td>
                                @switch($flight->flight_class)
                                    @case('economy') <span class="badge badge-gray">Эконом</span> @break
                                    @case('business') <span class="badge badge-blue">Бизнес</span> @break
                                    @case('first') <span class="badge badge-yellow">Первый</span> @break
                                @endswitch
                            </td>
                            <td style="text-align:center;">
                                @if ($flight->stops === 0)
                                    <span style="color:var(--green);font-weight:600;">Прямой</span>
                                @else
                                    <span>{{ $flight->stops }}</span>
                                @endif
                            </td>
                            <td style="font-weight:600;">{{ number_format($flight->price, 0, '.', ' ') }} $</td>
                            <td>
                                @if ($flight->is_active)
                                    <span class="badge badge-green">Активный</span>
                                @else
                                    <span class="badge badge-gray">Неактивный</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('admin.flights.edit', $flight) }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);" title="Редактировать">✏️</a>
                                    <form method="POST" action="{{ route('admin.flights.destroy', $flight) }}" style="display:inline;"
                                        onsubmit="return confirm('Удалить рейс {{ $flight->flight_number }}?')">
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
                                <div style="font-size:40px;margin-bottom:8px;">✈️</div>
                                Рейсы не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($flights->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;">
            {{ $flights->links() }}
        </div>
    @endif
@endsection
