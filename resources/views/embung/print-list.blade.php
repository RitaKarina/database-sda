<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Daftar Embung</title>
    @php($printOrientation = 'landscape')
    @include('embung.partials.print-styles')
</head>
<body>
    @include('embung.partials.print-header', ['documentTitle' => 'DAFTAR EMBUNG & TAMPUNGAN AIR'])

    @if (filled($filters['search'] ?? null) || filled($filters['kabupaten_id'] ?? null))
        <p>
            <strong>Filter:</strong>
            @if (filled($filters['search'] ?? null))
                Nama Embung: {{ $filters['search'] }}
            @endif
            @if (filled($filters['search'] ?? null) && filled($filters['kabupaten_id'] ?? null))
                &mdash;
            @endif
            @if (filled($filters['kabupaten_id'] ?? null))
                Kabupaten: {{ $filters['kabupaten_id'] }}
            @endif
        </p>
    @endif

    <table class="report-table list-table">
        <colgroup>
            <col style="width: 4%">
            <col style="width: 14%">
            <col style="width: 12%">
            <col style="width: 9%">
            <col style="width: 13%">
            <col style="width: 10%">
            <col style="width: 8%">
            <col style="width: 9%">
            <col style="width: 8%">
            <col style="width: 8%">
        </colgroup>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Embung</th>
                <th>Nama D.I</th>
                <th>Kabupaten</th>
                <th>Kecamatan / Desa</th>
                <th>Volume Tampungan (m³)</th>
                <th>Luas Layanan (Ha)</th>
                <th>Panjang Saluran (m)</th>
                <th>Kondisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($embungs as $index => $embung)
                <tr>
                    <td class="number">{{ $index + 1 }}</td>
                    <td>{{ $embung->nama_embung }}</td>
                    <td>{{ $embung->daerahIrigasi?->nama_di ?? '-' }}</td>
                    <td>{{ $embung->kabupaten ?? '-' }}</td>
                    <td>
                        {{ $embung->kecamatan ?? '-' }}
                        @if ($embung->desa)
                            <br>{{ $embung->desa }}
                        @endif
                    </td>
                    <td class="numeric">{{ $embung->volume_tampungan !== null ? number_format($embung->volume_tampungan, 2, ',', '.') : '-' }}</td>
                    <td class="numeric">{{ $embung->luas_layanan !== null ? number_format($embung->luas_layanan, 2, ',', '.') : '-' }}</td>
                    <td class="numeric">{{ $embung->panjang_saluran_m !== null ? number_format($embung->panjang_saluran_m, 2, ',', '.') : '-' }}</td>
                    <td class="center">{{ $embung->kondisi ?? '-' }}</td>
                    <td class="center">{{ $embung->status_fungsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty-state">Tidak ada data embung yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('daerah-irigasi.partials.signature-block')
    @include('daerah-irigasi.partials.signature-prompt')
</body>
</html>
