@extends('layouts.admin')

@section('title', isset($promo) ? 'Редактировать промокод' : 'Новый промокод')
@section('page-title', isset($promo) ? 'Редактировать промокод' : 'Новый промокод')

@section('styles')
<style>
    .form-wrap { max-width: 640px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display:block;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:6px; }
    .form-control { width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:6px;font-family:inherit;font-size:14px;color:var(--text);background:#fff;transition:border-color 0.2s; }
    .form-control:focus { outline:none;border-color:var(--blue); }
    .form-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
    .section-card { background:#fff;border:1px solid var(--border);border-radius:10px;padding:24px;margin-bottom:20px; }
    .section-title { font-size:15px;font-weight:700;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--border); }
    .toggle-wrap { display:flex;align-items:center;gap:12px; }
    .toggle { width:44px;height:24px;background:var(--border);border-radius:12px;position:relative;cursor:pointer;transition:background 0.2s; }
    .toggle.on { background:var(--blue); }
    .toggle::after { content:'';position:absolute;top:3px;left:3px;width:18px;height:18px;background:#fff;border-radius:50%;transition:left 0.2s; }
    .toggle.on::after { left:23px; }
</style>
@endsection

@section('content')
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.promo.index') }}" style="color:var(--text-muted);font-size:14px;">← Все промокоды</a>
    </div>

    <div class="form-wrap">
        <form method="POST" action="{{ isset($promo) ? route('admin.promo.update', $promo) : route('admin.promo.store') }}">
            @csrf
            @if(isset($promo)) @method('PUT') @endif

            <div class="section-card">
                <div class="section-title">Основные параметры</div>

                <div class="form-group">
                    <label class="form-label">Промокод *</label>
                    <input type="text" name="code"
                        value="{{ old('code', $promo->code ?? '') }}"
                        class="form-control" placeholder="SUMMER25" required
                        style="text-transform:uppercase;font-family:monospace;font-size:16px;font-weight:700;letter-spacing:2px;">
                    <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">Латинские буквы и цифры. Автоматически преобразуется в верхний регистр.</p>
                </div>

                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Тип скидки *</label>
                        <select name="discount_type" class="form-control" id="discountType" onchange="updatePlaceholder()">
                            <option value="percent" {{ old('discount_type', $promo->discount_type ?? 'percent') === 'percent' ? 'selected' : '' }}>Процент (%)</option>
                            <option value="fixed" {{ old('discount_type', $promo->discount_type ?? '') === 'fixed' ? 'selected' : '' }}>Фиксированная сумма ($)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Размер скидки *</label>
                        <input type="number" name="discount_value" id="discountValue"
                            value="{{ old('discount_value', $promo->discount_value ?? '') }}"
                            class="form-control" placeholder="10" min="0" step="0.01" required>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-title">Ограничения</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Минимальная сумма заказа ($)</label>
                        <input type="number" name="min_order_amount"
                            value="{{ old('min_order_amount', $promo->min_order_amount ?? '') }}"
                            class="form-control" placeholder="0" min="0" step="0.01">
                        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">0 — без ограничения</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Макс. количество использований</label>
                        <input type="number" name="max_uses"
                            value="{{ old('max_uses', $promo->max_uses ?? '') }}"
                            class="form-control" placeholder="∞ — без лимита" min="1">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Действует с *</label>
                        <input type="date" name="valid_from"
                            value="{{ old('valid_from', isset($promo) ? $promo->valid_from->format('Y-m-d') : '') }}"
                            class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Действует до *</label>
                        <input type="date" name="valid_to"
                            value="{{ old('valid_to', isset($promo) ? $promo->valid_to->format('Y-m-d') : '') }}"
                            class="form-control" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="toggle-wrap" style="cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $promo->is_active ?? true) ? 'checked' : '' }}
                            style="display:none;" id="isActiveCheck">
                        <div class="toggle {{ old('is_active', $promo->is_active ?? true) ? 'on' : '' }}" id="toggleEl" onclick="toggleActive()"></div>
                        <span style="font-size:14px;font-weight:500;">Промокод активен</span>
                    </label>
                </div>
            </div>

            @if(isset($promo))
                <div class="section-card" style="background:#F8FAFD;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;text-align:center;">
                        <div>
                            <div style="font-size:28px;font-weight:700;color:var(--navy);">{{ $promo->used_count }}</div>
                            <div style="font-size:13px;color:var(--text-muted);">Использований</div>
                        </div>
                        <div>
                            <div style="font-size:28px;font-weight:700;color:{{ $promo->isValid() ? 'var(--green)' : 'var(--red)' }};">
                                {{ $promo->isValid() ? '✓' : '✗' }}
                            </div>
                            <div style="font-size:13px;color:var(--text-muted);">{{ $promo->isValid() ? 'Работает' : 'Не активен' }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    {{ isset($promo) ? 'Сохранить изменения' : 'Создать промокод' }}
                </button>
                <a href="{{ route('admin.promo.index') }}" class="btn" style="background:var(--bg);border:1px solid var(--border);">Отмена</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function toggleActive() {
        const check = document.getElementById('isActiveCheck');
        const toggle = document.getElementById('toggleEl');
        check.checked = !check.checked;
        toggle.classList.toggle('on', check.checked);
    }

    function updatePlaceholder() {
        const type = document.getElementById('discountType').value;
        const input = document.getElementById('discountValue');
        input.placeholder = type === 'percent' ? '10 (%)' : '50 ($)';
    }

    document.querySelector('input[name="code"]').addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
</script>
@endsection
