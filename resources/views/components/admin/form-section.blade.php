@props([
    'title',
    'icon' => null,
])

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3">
            @if ($icon)
                <i class="bi bi-{{ $icon }} me-2" aria-hidden="true"></i>
            @endif
            {{ $title }}
        </h5>
        {{ $slot }}
    </div>
</div>
