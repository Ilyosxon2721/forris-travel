@extends('layouts.admin')

@section('title', 'Заявка на визу #' . $visa->id)
@section('page-title', 'Заявка на визу #' . $visa->id)

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.visa.index') }}" style="color:var(--text-muted);font-size:14px;">← Все заявки</a>
    </div>

    <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">

        {{-- Main info --}}
        <div>
            <div class="card" style="margin-bottom:20px;">
                <div class="card-header"><h3>Данные заявителя</h3></div>
                <div class="card-body padded">
                    <table style="width:100%;border-collapse:collapse;">
                        <tbody>
                            @foreach([
                                'ФИО'              => $visa->full_name,
                                'Телефон'          => $visa->phone,
                                'Email'            => $visa->email,
                                'Страна'           => $visa->country?->name['ru'] ?? '—',
                                'Тип визы'         => $visa->visa_type,
                                'Дата поездки'     => $visa->travel_date?->format('d.m.Y') ?? '—',
                                'Номер паспорта'   => $visa->passport_number ?? '—',
                                'Пользователь'     => $visa->user?->name ?? 'Гость',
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

            {{-- Notes --}}
            <div class="card">
                <div class="card-header"><h3>Заметки менеджера</h3></div>
                <div class="card-body padded">
                    <form method="POST" action="{{ route('admin.visa.notes', $visa) }}">
                        @csrf @method('PATCH')
                        <textarea name="notes" rows="5"
                            style="width:100%;padding:10px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;resize:vertical;"
                            placeholder="Внутренние заметки...">{{ $visa->notes }}</textarea>
                        <div style="margin-top:12px;">
                            <button type="submit" class="btn btn-primary btn-sm">Сохранить заметки</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div>
            {{-- Status --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h3>Статус заявки</h3></div>
                <div class="card-body padded">
                    <form method="POST" action="{{ route('admin.visa.status', $visa) }}">
                        @csrf @method('PATCH')
                        <select name="status"
                            style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;margin-bottom:12px;">
                            @foreach(['new' => 'Новая', 'processing' => 'В работе', 'approved' => 'Одобрена', 'rejected' => 'Отклонена'] as $val => $label)
                                <option value="{{ $val }}" {{ $visa->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Обновить статус</button>
                    </form>
                </div>
            </div>

            {{-- Manager --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h3>Ответственный менеджер</h3></div>
                <div class="card-body padded">
                    <form method="POST" action="{{ route('admin.visa.manager', $visa) }}">
                        @csrf @method('PATCH')
                        <select name="manager_id"
                            style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;background:#fff;margin-bottom:12px;">
                            <option value="">— Не назначен —</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ $visa->manager_id === $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Назначить</button>
                    </form>
                </div>
            </div>

            {{-- Meta --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-body padded">
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">Создана: <strong style="color:var(--text);">{{ $visa->created_at->format('d.m.Y H:i') }}</strong></div>
                    <div style="font-size:13px;color:var(--text-muted);">Обновлена: <strong style="color:var(--text);">{{ $visa->updated_at->format('d.m.Y H:i') }}</strong></div>
                </div>
            </div>

            {{-- Delete --}}
            <form method="POST" action="{{ route('admin.visa.destroy', $visa) }}" onsubmit="return confirm('Удалить заявку?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn" style="width:100%;background:#FEE2E2;color:#991B1B;border:none;">Удалить заявку</button>
            </form>
        </div>
    </div>
@endsection
