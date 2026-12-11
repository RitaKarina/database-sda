@php
    $currentYear = (int) now()->format('Y');
    $ipHistoryYears = range($currentYear, $currentYear - 4);
    $ipHistoryValues = old(
        'ip_riwayat',
        isset($di) ? $di->riwayatIndeksPertanamans->pluck('nilai_ip', 'tahun')->all() : []
    );
    if (! is_array($ipHistoryValues)) {
        $ipHistoryValues = [];
    }
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3">
            <i class="fas fa-chart-line me-2"></i>Riwayat Indeks Pertanaman (5 Tahun Terakhir)
        </h5>
        <div class="table-responsive border rounded" style="max-width: 520px;">
            <table class="table table-sm table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Tahun</th><th>Nilai IP</th></tr>
                </thead>
                <tbody>
                    @foreach ($ipHistoryYears as $year)
                        <tr>
                            <th scope="row">{{ $year }}</th>
                            <td>
                                <input
                                    type="number"
                                    min="0"
                                    max="400"
                                    step="0.01"
                                    name="ip_riwayat[{{ $year }}]"
                                    value="{{ $ipHistoryValues[$year] ?? $ipHistoryValues[(string) $year] ?? '' }}"
                                    class="form-control form-control-sm @error("ip_riwayat.$year") is-invalid @enderror"
                                    aria-label="Nilai IP tahun {{ $year }}"
                                >
                                @error("ip_riwayat.$year")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
