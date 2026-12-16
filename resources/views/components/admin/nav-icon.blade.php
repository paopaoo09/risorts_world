@props(['name'])

@php
    $icons = [
        'home' => '<path d="M3 10.8 12 3l9 7.8v9.7a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20.5z"/><path d="M9 21v-7h6v7"/>',
        'accommodation' => '<path d="M3 20v-8.5a2.5 2.5 0 0 1 2.5-2.5h13A2.5 2.5 0 0 1 21 11.5V20"/><path d="M3 14h18"/><path d="M7 9V5h10v4"/>',
        'amenity' => '<path d="m12 2.8 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
        'package' => '<path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4 7.5 8 4.5 8-4.5"/><path d="M12 12v9"/>',
        'reservation' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'logs' => '<path d="M6 2h9l4 4v16H6z"/><path d="M14 2v5h5M9 12h7M9 16h7"/>',
        'sign-out' => '<path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h5a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-5"/>',
    ];
@endphp

<svg class="admin-nav-icon" viewBox="0 0 24 24" aria-hidden="true">
    {!! $icons[$name] ?? $icons['home'] !!}
</svg>
