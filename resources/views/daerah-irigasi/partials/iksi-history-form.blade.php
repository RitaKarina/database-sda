@php
    $iksiHistoryValues = old(
        'iksi_riwayat',
        isset($di) ? $di->iksiRiwayats->pluck('nilai', 'tahun')->all() : []
    );
    if (! is_array($iksiHistoryValues)) {
        $iksiHistoryValues = [];
    }
@endphp
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-chart-line me-2"></i>Riwayat IKSI</h5>
        <div class="row g-4">
            <div class="col-lg-6">
                <label for="iksi" class="form-label fw-semibold">IKSI</label>
                <input type="number" min="0" max="100" step="0.01" name="iksi" id="iksi" class="form-control @error('iksi') is-invalid @enderror mb-1" value="{{ old('iksi', isset($di) ? $di->iksi : null) }}">
                @error('iksi')
                    <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                @enderror
                <div class="mb-3"></div>
                <div class="table-responsive border rounded" style="max-height: 390px;">
                    <table class="table table-sm table-striped align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr><th>Tahun</th><th>IKSI (%)</th></tr>
                        </thead>
                        <tbody>
                            @foreach (range(2019, 2035) as $year)
                                <tr>
                                    <th scope="row">{{ $year }}</th>
                                    <td>
                                        <input type="number" min="0" max="100" step="0.01" name="iksi_riwayat[{{ $year }}]" value="{{ $iksiHistoryValues[$year] ?? $iksiHistoryValues[(string) $year] ?? '' }}" class="form-control form-control-sm iksi-history-input @error("iksi_riwayat.$year") is-invalid @enderror" aria-label="Nilai IKSI tahun {{ $year }}">
                                        @error("iksi_riwayat.$year")
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <h6 class="fw-semibold text-secondary">Grafik IKSI Tahunan</h6>
                <div class="border rounded p-2 bg-white">
                    @include('daerah-irigasi.partials.iksi-chart', [
                        'iksiValues' => $iksiHistoryValues,
                        'chartId' => 'iksi-history-chart',
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chart = document.getElementById('iksi-history-chart');
        const inputs = document.querySelectorAll('.iksi-history-input');
        const line = chart?.querySelector('.iksi-chart-line');
        const markers = chart?.querySelector('.iksi-chart-markers');

        if (!chart || !line || !markers) {
            return;
        }

        const drawChart = function () {
            const points = Array.from(inputs)
                .map(function (input) {
                    const year = Number(input.name.match(/\[(\d+)\]/)?.[1]);
                    const value = input.value.trim() === '' ? null : Number(input.value);

                    return value === null || !Number.isFinite(value) ? null : {
                        year: year,
                        value: value,
                        x: 48 + ((year - 2019) / 16 * 612),
                        y: 205 - (value / 100 * 165)
                    };
                })
                .filter(Boolean);

            line.setAttribute('points', points.map(point => point.x + ',' + point.y).join(' '));
            markers.replaceChildren(...points.map(function (point) {
                const marker = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                const title = document.createElementNS('http://www.w3.org/2000/svg', 'title');
                marker.setAttribute('cx', point.x);
                marker.setAttribute('cy', point.y);
                marker.setAttribute('r', '4');
                marker.setAttribute('fill', '#0d6efd');
                title.textContent = point.year + ': ' + point.value + '%';
                marker.appendChild(title);

                return marker;
            }));
        };

        inputs.forEach(input => input.addEventListener('input', drawChart));
    });
</script>
