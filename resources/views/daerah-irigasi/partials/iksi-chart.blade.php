@php
    $chartPoints = collect($iksiValues)
        ->filter(fn ($value) => $value !== null && $value !== '')
        ->map(function ($value, $year): array {
            $year = (int) $year;
            $value = (float) $value;

            return [
                'year' => $year,
                'value' => $value,
                'x' => 48 + (($year - 2019) / 16 * 612),
                'y' => 205 - ($value / 100 * 165),
            ];
        })
        ->values();
    $chartLinePoints = $chartPoints->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ');
@endphp
<svg id="{{ $chartId }}" class="w-100" viewBox="0 0 680 270" role="img" aria-label="Grafik riwayat IKSI per tahun">
    @foreach ([0, 20, 40, 60, 80, 100] as $tick)
        @php($yPosition = 205 - ($tick / 100 * 165))
        <line x1="48" y1="{{ $yPosition }}" x2="660" y2="{{ $yPosition }}" stroke="#dee2e6" stroke-width="1" />
        <text x="40" y="{{ $yPosition + 4 }}" text-anchor="end" font-size="11" fill="#6c757d">{{ $tick }}</text>
    @endforeach
    <line x1="48" y1="40" x2="48" y2="205" stroke="#6c757d" />
    <line x1="48" y1="205" x2="660" y2="205" stroke="#6c757d" />
    @foreach (range(2019, 2035, 2) as $year)
        @php($xPosition = 48 + (($year - 2019) / 16 * 612))
        <text x="{{ $xPosition }}" y="224" text-anchor="middle" font-size="10" fill="#6c757d">{{ $year }}</text>
    @endforeach
    <text x="354" y="255" text-anchor="middle" font-size="12" fill="#495057">Tahun</text>
    <text x="13" y="122" text-anchor="middle" font-size="12" fill="#495057" transform="rotate(-90 13 122)">IKSI (%)</text>
    <polyline class="iksi-chart-line" points="{{ $chartLinePoints }}" fill="none" stroke="#0d6efd" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
    <g class="iksi-chart-markers">
        @foreach ($chartPoints as $point)
            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="#0d6efd">
                <title>{{ $point['year'] }}: {{ number_format($point['value'], 2) }}%</title>
            </circle>
        @endforeach
    </g>
</svg>
