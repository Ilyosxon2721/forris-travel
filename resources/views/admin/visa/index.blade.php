@extends('layouts.admin')

@section('title', 'Визовые заявки')
@section('page-title', 'Визовые заявки')

@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Заявки на визу</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $requests->total() }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.visa.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Имя, email, телефон..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:160px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Страна</label>
                    <select name="country_id" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все страны</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                {{ $country->name['ru'] ?? $country->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="status" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>Новая</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>В работе</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Одобрена</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Отклонена</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.visa.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            @if($requests->isEmpty())
                <div style="padding:48px;text-align:center;color:var(--text-muted);">
                    <div style="font-size:48px;margin-bottom:12px;">🛂</div>
                    <p>Заявки не найдены</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Заявитель</th>
                            <th>Страна / Тип</th>
                            <th>Дата поездки</th>
                            <th>Менеджер</th>
                            <th>Статус</th>
                            <th>Создана</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $visa)
                            <tr>
                                <td style="font-size:13px;color:var(--text-muted);">{{ $visa->id }}</td>
                                <td>
                                    <div style="font-weight:600;font-size:14px;">{{ $visa->full_name }}</div>
                                    <div style="font-size:12px;color:var(--text-muted);">{{ $visa->phone }}</div>
                                    <div style="font-size:12px;color:var(--text-muted);">{{ $visa->email }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:600;font-size:14px;">{{ $visa->country?->name['ru'] ?? '—' }}</div>
                                    <div style="font-size:12px;color:var(--text-muted);">{{ $visa->visa_type }}</div>
                                </td>
                                <td style="font-size:13px;">{{ $visa->travel_date?->format('d.m.Y') ?? '—' }}</td>
                                <td style="font-size:13px;">{{ $visa->manager?->name ?? '—' }}</td>
                                <td>
                                    @php
                                        $statusMap = [
                                            'new'        => ['badge-blue',   'Новая'],
                                            'processing' => ['badge-yellow', 'В работе'],
                                            'approved'   => ['badge-green',  'Одобрена'],
                                            'rejected'   => ['badge-red',    'Отклонена'],
                                        ];
                                        [$cls, $label] = $statusMap[$visa->status] ?? ['badge-gray', $visa->status];
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ $label }}</span>
                                </td>
                                <td style="font-size:13px;">{{ $visa->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.visa.show', $visa) }}" class="btn btn-sm btn-primary">Открыть</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($requests->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border);">
                        {{ $requests->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
