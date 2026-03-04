@props([
    'icon' => '📊',
    'value' => 0,
    'label' => '',
    'change' => null,
    'changeLabel' => 'vs прошлый период',
    'color' => '#1D56CE',
])

<div class="card" style="padding: 20px 24px;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;">
        <div>
            <div style="font-size:13px;color:var(--text-muted);font-weight:500;margin-bottom:8px;">{{ $label }}</div>
            <div style="font-size:28px;font-weight:700;line-height:1;color:var(--text);">{{ $value }}</div>
            @if ($change !== null)
                <div style="margin-top:8px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:4px;
                    color:{{ $change >= 0 ? 'var(--green)' : 'var(--red)' }};">
                    <span>{{ $change >= 0 ? '↑' : '↓' }} {{ abs($change) }}%</span>
                    <span style="color:var(--text-muted);font-weight:400;">{{ $changeLabel }}</span>
                </div>
            @endif
        </div>
        <div style="width:48px;height:48px;border-radius:12px;background:{{ $color }}15;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
            {{ $icon }}
        </div>
    </div>
</div>
