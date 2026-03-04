@extends('layouts.admin')

@section('title', 'Промокоды')
@section('page-title', 'Промокоды')

@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Промокоды</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $promos->total() }}</p>
        </div>
        <a href="{{ route('admin.promo.create') }}" class="btn btn-primary">+ Добавить промокод</a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.promo.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Код</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="SUMMER25..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="active" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Активные</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Неактивные</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.promo.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            @if($promos->isEmpty())
                <div style="padding:48px;text-align:center;color:var(--text-muted);">
                    <div style="font-size:48px;margin-bottom:12px;">🏷️</div>
                    <p>Промокоды не найдены</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Код</th>
                            <th>Скидка</th>
                            <th>Мин. сумма</th>
                            <th>Использований</th>
                            <th>Период</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promos as $promo)
                            <tr>
                                <td>
                                    <span style="font-family:monospace;font-size:15px;font-weight:700;color:var(--navy);background:var(--bg);padding:3px 10px;border-radius:4px;">
                                        {{ $promo->code }}
                                    </span>
                                </td>
                                <td style="font-weight:600;font-size:14px;color:var(--blue);">
                                    @if($promo->discount_type === 'percent')
                                        {{ $promo->discount_value }}%
                                    @else
                                        ${{ number_format($promo->discount_value, 0) }}
                                    @endif
                                </td>
                                <td style="font-size:13px;">
                                    {{ $promo->min_order_amount > 0 ? 'от $' . number_format($promo->min_order_amount, 0) : '—' }}
                                </td>
                                <td style="font-size:13px;">
                                    {{ $promo->used_count }}
                                    @if($promo->max_uses)
                                        / {{ $promo->max_uses }}
                                    @else
                                        / ∞
                                    @endif
                                </td>
                                <td style="font-size:12px;">
                                    <div>{{ $promo->valid_from->format('d.m.Y') }}</div>
                                    <div style="color:var(--text-muted);">— {{ $promo->valid_to->format('d.m.Y') }}</div>
                                </td>
                                <td>
                                    @if($promo->isValid())
                                        <span class="badge badge-green">Активен</span>
                                    @elseif(!$promo->is_active)
                                        <span class="badge badge-gray">Отключён</span>
                                    @else
                                        <span class="badge badge-red">Истёк</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('admin.promo.edit', $promo) }}" class="btn btn-sm btn-primary">Изменить</a>
                                        <form method="POST" action="{{ route('admin.promo.toggle', $promo) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">
                                                {{ $promo->is_active ? 'Откл.' : 'Вкл.' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.promo.destroy', $promo) }}" onsubmit="return confirm('Удалить промокод?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;border:none;">✕</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($promos->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border);">
                        {{ $promos->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
