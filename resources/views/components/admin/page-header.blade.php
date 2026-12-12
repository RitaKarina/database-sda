@props([
    'title',
    'description' => null,
    'addUrl' => null,
    'addLabel' => 'Tambah Data',
    'printUrl' => null,
])

<div class="admin-page-header d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div class="admin-page-header-copy">
        <h1 class="admin-page-title fw-bold m-0">{{ $title }}</h1>
        @if ($description)
            <p class="admin-page-description mb-0 mt-2">{{ $description }}</p>
        @endif
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if ($printUrl)
            <a href="{{ $printUrl }}" target="_blank" rel="noopener" class="btn btn-outline-dark px-3 rounded-3">
                <i class="fas fa-print me-1" aria-hidden="true"></i> Cetak Semua
            </a>
        @endif
        @if ($addUrl)
            <a href="{{ $addUrl }}" class="btn btn-primary px-3 rounded-3">
                <i class="fas fa-plus me-1" aria-hidden="true"></i>{{ $addLabel }}
            </a>
        @endif
        {{ $slot }}
    </div>
</div>
