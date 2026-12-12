@props([
    'value',
    'lowThreshold' => 30,
    'highThreshold' => 70,
])

@php
    $percentage = max(0, min(100, (int) $value));
    $barColor = $percentage < $lowThreshold
        ? 'bg-danger'
        : ($percentage < $highThreshold ? 'bg-warning' : 'bg-success');
@endphp

<div>
    <div class="small fw-bold mb-1">{{ $percentage }}%</div>
    <div class="progress" style="height: 6px;">
        <div
            class="progress-bar {{ $barColor }}"
            role="progressbar"
            style="width: {{ $percentage }}%;"
            aria-valuenow="{{ $percentage }}"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="Kelengkapan data {{ $percentage }} persen"
        ></div>
    </div>
</div>
