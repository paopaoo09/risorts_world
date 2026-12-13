@props(['label', 'value', 'detail' => null, 'variant' => 'default'])

<div @class([
    'card admin-stat-card h-100',
    'admin-stat-card-warning' => $variant === 'warning',
])>
    <div class="card-body">
        <div class="admin-stat-label">{{ $label }}</div>
        <div class="admin-stat-value">{{ $value }}</div>

        @if ($detail)
            <div class="admin-stat-detail">{{ $detail }}</div>
        @endif
    </div>
</div>
