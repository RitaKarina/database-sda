@props([
    'title',
    'addUrl' => null,
    'addLabel' => 'Tambah Data',
    'printUrl' => null,
])

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="fw-bold m-0">{{ $title }}</h2>
    <div class="d-flex flex-wrap gap-2">
        @if ($printUrl)
            <a href="{{ $printUrl }}" target="_blank" rel="noopener" class="btn btn-outline-dark px-3 rounded-3">
                <i class="bi bi-printer me-1" aria-hidden="true"></i> Cetak Semua
            </a>
        @endif
        @if ($addUrl)
            <a href="{{ $addUrl }}" class="btn btn-primary px-3 rounded-3">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ $addLabel }}
            </a>
        @endif
        {{ $slot }}
    </div>
</div>
