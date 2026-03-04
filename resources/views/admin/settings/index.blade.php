@extends('layouts.admin')

@section('title', 'Настройки')
@section('page-title', 'Настройки сайта')

@section('styles')
<style>
    .settings-grid { display: grid; grid-template-columns: 220px 1fr; gap: 24px; align-items: start; }
    .settings-nav { background:#fff;border:1px solid var(--border);border-radius:10px;overflow:hidden;position:sticky;top:80px; }
    .settings-nav a { display:flex;align-items:center;gap:10px;padding:12px 16px;font-size:14px;font-weight:500;color:var(--text-muted);border-left:3px solid transparent;transition:all 0.2s; }
    .settings-nav a:hover, .settings-nav a.active { color:var(--text);background:var(--bg);border-left-color:var(--blue); }
    .form-group { margin-bottom:18px; }
    .form-label { display:block;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:6px; }
    .form-control { width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;color:var(--text);background:#fff;transition:border-color 0.2s; }
    .form-control:focus { outline:none;border-color:var(--blue); }
    textarea.form-control { resize:vertical;min-height:80px; }
    .section-card { background:#fff;border:1px solid var(--border);border-radius:10px;padding:24px;margin-bottom:20px; }
    .section-title { font-size:15px;font-weight:700;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px; }
</style>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')

        <div class="settings-grid">
            {{-- Nav --}}
            <nav class="settings-nav">
                <a href="#general" class="active" onclick="scrollTo(event, 'general')">🌐 Основное</a>
                <a href="#social" onclick="scrollTo(event, 'social')">📱 Соцсети</a>
                <a href="#payments" onclick="scrollTo(event, 'payments')">💳 Платежи</a>
                <a href="#notifications" onclick="scrollTo(event, 'notifications')">🔔 Уведомления</a>
            </nav>

            {{-- Sections --}}
            <div>
                @php
                    $icons = ['general' => '🌐', 'social' => '📱', 'payments' => '💳', 'notifications' => '🔔'];
                    $titles = ['general' => 'Основные настройки', 'social' => 'Социальные сети', 'payments' => 'Платёжные системы', 'notifications' => 'Уведомления'];
                @endphp

                @foreach($settings as $group => $fields)
                    <div class="section-card" id="{{ $group }}">
                        <div class="section-title">
                            {{ $icons[$group] ?? '⚙️' }} {{ $titles[$group] ?? ucfirst($group) }}
                        </div>

                        @foreach($fields as $key => $meta)
                            <div class="form-group">
                                <label class="form-label">{{ $meta['label'] }}</label>

                                @if($meta['type'] === 'textarea')
                                    <textarea name="settings[{{ $key }}]" class="form-control">{{ $meta['value'] }}</textarea>

                                @elseif($meta['type'] === 'boolean')
                                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                                        <input type="hidden" name="settings[{{ $key }}]" value="0">
                                        <input type="checkbox" name="settings[{{ $key }}]" value="1"
                                            {{ $meta['value'] ? 'checked' : '' }}>
                                        <span style="font-size:14px;">Включено</span>
                                    </label>

                                @else
                                    <input type="text" name="settings[{{ $key }}]"
                                        value="{{ $meta['value'] }}"
                                        class="form-control">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach

                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary" style="padding:10px 32px;font-size:15px;">
                        💾 Сохранить все настройки
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    function scrollTo(e, id) {
        e.preventDefault();
        document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.querySelectorAll('.settings-nav a').forEach(a => a.classList.remove('active'));
        e.target.classList.add('active');
    }
</script>
@endsection
