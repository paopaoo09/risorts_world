@props(['status'])

@php
    $statusClass = match (strtolower((string) $status)) {
        'pending' => 'admin-status-pending',
        'approved' => 'admin-status-approved',
        'available' => 'admin-status-approved',
        default => 'admin-status-default',
    };
@endphp

<span @class(['admin-status-badge', $statusClass])>
    {{ $status }}
</span>
