<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Daftar Bendungan</title>
    @php($printOrientation = 'landscape')
    @include('embung.partials.print-styles')
</head>
<body>
    @include('embung.partials.print-header', ['documentTitle' => 'DAFTAR BENDUNGAN'])

    @if (filled($filters['search'] ?? null) || filled($filters['kabupaten_id'] ?? null))
        <p>
            <strong>Filter:</strong>
            @if (filled($filters['search'] ?? null))
                Nama Bendungan: {{ $filters['search'] }}
            @endif
            @if (filled($filters['search'] ?? null) && filled($filters['kabupaten_id'] ?? null))
                &mdash;
            @endif
            @if (filled($filters['kabupaten_id'] ?? null))
                Kabupaten: {{ $filterKabupatenName ?? $filters['kabupaten_id'] }}
            @endif
        </p>
    @endif

    <table class="report-table list-table">
        <colgroup>
            <col style="width: 4%">
            <col style="width: 13%">
            <col style="width: 9%">
            <col style="width: 12%">
            <col style="width: 9%">
            <col style="width: 7%">
            <col style="width: 8%">
            <col style="width: 9%">
            <col style="width: 14%">
            <col style="width: 7%">
            <col style="width: 8%">
        </colgroup>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bendungan</th>
                <th>Kabupaten</th>
                <th>Kecamatan / Desa</th>
                <th>Sungai / DAS</th>
                <th>DTA (km²)</th>
                <th>Luas Genangan (Ha)</th>
                <th>Volume Tampungan (m³)</th>
                <th>Fungsi</th>
                <th>Kondisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bendungans as $index => $bendungan)
                <tr>
                    <td class="number">{{ $index + 1 }}</td>
                    <td>{{ $bendungan->nama_bendungan }}</td>
                    <td>{{ $bendungan->kabupaten?->nama_kabupaten ?? '-' }}</td>
                    <td>
                        Kecamatan: {{ $bendungan->kecamatan ?: '-' }}<br>
                        Desa: {{ $bendungan->desa ?: '-' }}
                    </td>
                    <td>{{ $bendungan->sungai ?: '-' }}</td>
                    <td class="numeric">{{ $bendungan->luas_dta_km2 !== null ? number_format($bendungan->luas_dta_km2, 2, ',', '.') : '-' }}</td>
                    <td class="numeric">{{ $bendungan->luas_genangan_ha !== null ? number_format($bendungan->luas_genangan_ha, 2, ',', '.') : '-' }}</td>
                    <td class="numeric">{{ $bendungan->kapasitas_tampung !== null ? number_format($bendungan->kapasitas_tampung, 2, ',', '.') : '-' }}</td>
                    <td>
                        Irigasi: {{ $bendungan->irigasi_ha !== null ? number_format($bendungan->irigasi_ha, 2, ',', '.') : '-' }} Ha<br>
                        Ternak: {{ $bendungan->ternak_ekor ?? '-' }} ekor<br>
                        Air baku: {{ $bendungan->air_baku_kk !== null ? number_format($bendungan->air_baku_kk, 0, ',', '.') : '-' }} kk / {{ $bendungan->air_baku_debit_l_dtk !== null ? number_format($bendungan->air_baku_debit_l_dtk, 2, ',', '.') : '-' }} l/dt<br>
                        PLTM: {{ $bendungan->pltm_kw !== null ? number_format($bendungan->pltm_kw, 2, ',', '.') : '-' }} kW
                    </td>
                    <td class="center">{{ $bendungan->kondisi ?: '-' }}</td>
                    <td class="center">{{ $bendungan->status_fungsi ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="empty-state">Tidak ada data bendungan yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('daerah-irigasi.partials.signature-block')
    @include('daerah-irigasi.partials.signature-prompt')
</body>
</html>
