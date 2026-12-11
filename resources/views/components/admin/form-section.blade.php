@props([
    'title',
    'icon' => null,
])

<div class="card border shadow-sm rounded-3 mb-4">
    <div class="card-body p-3 p-md-4">
        <h2 class="h5 text-primary fw-bold mb-3">
            @if ($icon)
                <i class="fas fa-{{ $icon }} me-2" aria-hidden="true"></i>
            @endif
            {{ $title }}
        </h2>
        {{ $slot }}
    </div>
</div>
