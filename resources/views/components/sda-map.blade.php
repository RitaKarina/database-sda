@props([
    'id' => 'sda-map',
    'lat' => 'latitude',
    'lng' => 'longitude',
    'county' => '',
    'district' => '',
    'village' => '',
    'category' => 'irigasi',
    'variant' => 'form',
])

@once
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        @vite('resources/css/sda-map.css')
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        @vite('resources/js/sda-map.js')
    @endpush
@endonce

<div class="sda-map-frame sda-map-frame--{{ $variant }}">
    <div
        id="{{ $id }}"
        class="sda-map-canvas"
        data-sda-map
        data-latitude-input="{{ $lat }}"
        data-longitude-input="{{ $lng }}"
        data-kabupaten-selector="{{ $county }}"
        data-kecamatan-selector="{{ $district }}"
        data-desa-input="{{ $village }}"
        data-category="{{ $category }}"
        data-geocode-url="{{ route('maps.geocode') }}"
        role="region"
        aria-label="Peta lokasi"
    ></div>
    <div class="sda-map-toolbar" aria-label="Kontrol peta">
        <button class="sda-map-button sda-map-label-toggle" type="button" aria-pressed="false">
            Label
        </button>
        <button class="sda-map-button sda-map-reset" type="button">
            Kembali ke NTB
        </button>
        <button class="sda-map-button sda-map-fullscreen" type="button" aria-label="Layar penuh">
            <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
        </button>
    </div>
    <div class="sda-map-loading" role="status">
        <span class="sda-map-spinner" aria-hidden="true"></span>
        <span>Memuat citra peta…</span>
    </div>
    <div class="sda-map-notice" role="status" aria-live="polite" hidden></div>
</div>
