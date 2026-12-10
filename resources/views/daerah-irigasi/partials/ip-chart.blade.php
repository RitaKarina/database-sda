@php
    $ipValues = collect($ipValues ?? [])
        ->filter(fn ($value, $year) => $value !== null && $value !== '')
        ->sortKeys();
    $points = [];
    $years = $ipValues->keys()->values();
    $count = $years->count();
    foreach ($years as $index => $year) {
        $value = (float) $ipValues->get($year);
        $x = $count <= 1 ? 340 : 48 + ($index / ($count - 1) * 612);
        $y = 205 - (($value / 400) * 165);
        $points[] = ['x' => $x, 'y' => $y, 'year' => $year, 'value' => $value];
    }
    $linePoints = collect($points)->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ');
@endphp

<svg class="w-100" viewBox="0 0 680 270" role="img" aria-label="Grafik riwayat Indeks Pertanaman per tahun">
    @foreach ([0, 100, 200, 300, 400] as $tick)
        @php($yPosition = 205 - (($tick / 400) * 165))
        <line x1="48" y1="{{ $yPosition }}" x2="660" y2="{{ $yPosition }}" stroke="#dee2e6" stroke-width="1" />
        <text x="40" y="{{ $yPosition + 4 }}" text-anchor="end" font-size="11" fill="#6c757d">{{ $tick }}</text>
    @endforeach
    @foreach ($points as $point)
        <text x="{{ $point['x'] }}" y="224" text-anchor="middle" font-size="10" fill="#6c757d">{{ $point['year'] }}</text>
    @endforeach
    <text x="354" y="255" text-anchor="middle" font-size="12" fill="#495057">Tahun</text>
    <text x="13" y="122" text-anchor="middle" font-size="12" fill="#495057" transform="rotate(-90 13 122)">IP</text>
    @if ($linePoints !== '')
        <polyline points="{{ $linePoints }}" fill="none" stroke="#198754" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        @foreach ($points as $point)
            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="#198754">
                <title>{{ $point['year'] }}: {{ number_format($point['value'], 2) }}</title>
            </circle>
        @endforeach
    @endif
</svg>
