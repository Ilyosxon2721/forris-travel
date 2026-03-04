@extends('layouts.admin')

@section('title', 'Клиент: ' . $user->name)
@section('page-title', 'Профиль клиента')

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.users.index') }}" style="color:var(--text-muted);font-size:14px;">← Все пользователи</a>
    </div>

    <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

        {{-- Main --}}
        <div>
            {{-- Profile info --}}
            <div class="card" style="margin-bottom:20px;">
                <div class="card-header">
                    <h3>Данные пользователя</h3>
                </div>
                <div class="card-body padded">
                    <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border);">
                        <div style="width:64px;height:64px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:20px;font-weight:700;">{{ $user->name }}</div>
                            <div style="font-size:14px;color:var(--text-muted);">{{ $user->email }}</div>
                        </div>
                    </div>

                    <table style="width:100%;border-collapse:collapse;">
                        <tbody>
                            @foreach([
                                'Телефон'        => $user->phone ?? '—',
                                'Роль'           => ucfirst($user->role),
                                'Язык'           => strtoupper($user->language ?? 'ru'),
                                'Зарегистрирован' => $user->created_at->format('d.m.Y H:i'),
                                'Последний вход' => $user->updated_at->format('d.m.Y H:i'),
                            ] as $label => $value)
                                <tr style="border-bottom:1px solid var(--border);">
                                    <td style="padding:10px 0;font-size:13px;font-weight:600;color:var(--text-muted);width:160px;">{{ $label }}</td>
                                    <td style="padding:10px 0;font-size:14px;">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Bookings --}}
            <div class="card">
                <div class="card-header">
                    <h3>Последние бронирования</h3>
                    <a href="{{ route('admin.bookings.index', ['user_id' => $user->id]) }}" class="btn btn-sm btn-primary">Все</a>
                </div>
                <div class="card-body">
                    @if($bookings->isEmpty())
                        <div style="padding:32px;text-align:center;color:var(--text-muted);">Бронирований нет</div>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Тип</th>
                                    <th>Сумма</th>
                                    <th>Статус</th>
                                    <th>Дата</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                    <tr>
                                        <td style="font-size:13px;color:var(--text-muted);">{{ $booking->id }}</td>
                                        <td>
                                            @php
                                                $typeMap = ['tour'=>'🌍 Тур','flight'=>'✈️ Перелёт','hotel'=>'🏨 Отель','visa'=>'🛂 Виза'];
                                            @endphp
                                            <span style="font-size:13px;">{{ $typeMap[$booking->booking_type] ?? $booking->booking_type }}</span>
                                        </td>
                                        <td style="font-weight:600;font-size:14px;">${{ number_format($booking->total_price, 0) }}</td>
                                        <td>
                                            @php
                                                $sMap = ['pending'=>['badge-yellow','Ожидает'],'confirmed'=>['badge-blue','Подтверждён'],'paid'=>['badge-green','Оплачен'],'cancelled'=>['badge-red','Отменён'],'completed'=>['badge-gray','Завершён']];
                                                [$sc, $sl] = $sMap[$booking->status] ?? ['badge-gray',$booking->status];
                                            @endphp
                                            <span class="badge {{ $sc }}">{{ $sl }}</span>
                                        </td>
                                        <td style="font-size:13px;">{{ $booking->created_at->format('d.m.Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-primary">Открыть</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div>
            {{-- Status --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h3>Статус аккаунта</h3></div>
                <div class="card-body padded">
                    <div style="text-align:center;padding:12px 0 20px;">
                        @if($user->is_active)
                            <span class="badge badge-green" style="font-size:14px;padding:6px 16px;">✓ Активен</span>
                        @else
                            <span class="badge badge-red" style="font-size:14px;padding:6px 16px;">✗ Заблокирован</span>
                        @endif
                    </div>
                    @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                            @csrf
                            <button type="submit" class="btn" style="width:100%;background:{{ $user->is_active ? '#FEE2E2' : '#D1FAE5' }};color:{{ $user->is_active ? '#991B1B' : '#065F46' }};border:none;">
                                {{ $user->is_active ? 'Заблокировать' : 'Разблокировать' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Change role --}}
            @if($user->id !== auth()->id())
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h3>Роль</h3></div>
                <div class="card-body padded">
                    <form method="POST" action="{{ route('admin.users.role', $user) }}">
                        @csrf @method('PATCH')
                        <select name="role" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;margin-bottom:12px;">
                            <option value="client" {{ $user->role === 'client' ? 'selected' : '' }}>Клиент</option>
                            <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Менеджер</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
                        </select>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Изменить роль</button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Stats --}}
            <div class="card">
                <div class="card-body padded">
                    <div style="text-align:center;">
                        <div style="font-size:36px;font-weight:700;color:var(--navy);">{{ $user->bookings_count ?? $bookings->count() }}</div>
                        <div style="font-size:13px;color:var(--text-muted);">Всего бронирований</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
