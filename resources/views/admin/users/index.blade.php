@extends('layouts.admin')

@section('title', 'Клиенты')
@section('page-title', 'Клиенты')

@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="font-size:20px;font-weight:700;">Пользователи</h2>
            <p style="font-size:14px;color:var(--text-muted);margin-top:2px;">Всего: {{ $users->total() }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body padded">
            <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Имя, email, телефон..."
                        style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;">
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Роль</label>
                    <select name="role" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все роли</option>
                        <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Клиент</option>
                        <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Менеджер</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Администратор</option>
                    </select>
                </div>
                <div style="min-width:140px;">
                    <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Статус</label>
                    <select name="active" style="width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;">
                        <option value="">Все</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Активные</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Заблокированные</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary btn-sm">Найти</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm" style="background:var(--bg);border:1px solid var(--border);">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body">
            @if($users->isEmpty())
                <div style="padding:48px;text-align:center;color:var(--text-muted);">
                    <div style="font-size:48px;margin-bottom:12px;">👥</div>
                    <p>Пользователи не найдены</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Пользователь</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Бронирований</th>
                            <th>Зарегистрирован</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div style="width:36px;height:36px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:14px;flex-shrink:0;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;font-size:14px;">{{ $user->name }}</div>
                                            <div style="font-size:12px;color:var(--text-muted);">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:13px;">{{ $user->phone ?? '—' }}</td>
                                <td>
                                    @php
                                        $roleMap = ['admin' => ['badge-red','Администратор'], 'manager' => ['badge-yellow','Менеджер'], 'client' => ['badge-blue','Клиент']];
                                        [$cls, $rlabel] = $roleMap[$user->role] ?? ['badge-gray', $user->role];
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ $rlabel }}</span>
                                </td>
                                <td style="font-size:13px;text-align:center;">{{ $user->bookings_count }}</td>
                                <td style="font-size:13px;">{{ $user->created_at->format('d.m.Y') }}</td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge badge-green">Активен</span>
                                    @else
                                        <span class="badge badge-red">Заблокирован</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-primary">Открыть</a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm"
                                                    style="background:{{ $user->is_active ? '#FEF3C7' : '#D1FAE5' }};color:{{ $user->is_active ? '#92400E' : '#065F46' }};border:none;">
                                                    {{ $user->is_active ? 'Блок.' : 'Разблок.' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($users->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border);">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
