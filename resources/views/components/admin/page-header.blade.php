@props(['title', 'subtitle' => null])

<div class="admin-page-header mb-4">
    <h1 class="fw-bold mb-1">{{ $title }}</h1>

    @if ($subtitle)
        <p class="text-body-secondary mb-0">{{ $subtitle }}</p>
    @endif
</div>
