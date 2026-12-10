<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen Profil Bendungan</title>
    @php($printOrientation = 'portrait')
    @include('embung.partials.print-styles')
</head>
<body>
    @include('embung.partials.print-header', ['documentTitle' => 'DOKUMEN PROFIL BENDUNGAN'])

    <h2 class="record-title">{{ $bendungan->nama_bendungan }}</h2>
    @if ($bendungan->foto_path)
        <p><img src="{{ Storage::disk('public')->url($bendungan->foto_path) }}" alt="Foto {{ $bendungan->nama_bendungan }}" style="max-width: 100%; max-height: 180px; object-fit: contain"></p>
    @endif

    <h3 class="section-title">Informasi Utama</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Nama Bendungan</th><td>{{ $bendungan->nama_bendungan }}</td></tr>
            <tr><th>Nama Sungai / DAS</th><td>{{ $bendungan->sungai ?: '-' }}</td></tr>
            <tr><th>Tahun Mulai Operasi</th><td>{{ $bendungan->tahun_mulai_operasi ?? '-' }}</td></tr>
            <tr><th>Kondisi</th><td>{{ $bendungan->kondisi ?: '-' }}</td></tr>
            <tr><th>Status Fungsi</th><td>{{ $bendungan->status_fungsi ?: '-' }}</td></tr>
            <tr><th>Keterangan</th><td>{!! nl2br(e($bendungan->keterangan ?: '-')) !!}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Wilayah Administrasi dan Koordinat Lokasi</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Kabupaten / Kota</th><td>{{ $bendungan->kabupaten?->nama_kabupaten ?? '-' }}</td></tr>
            <tr><th>Kecamatan</th><td>{{ $bendungan->kecamatan ?: '-' }}</td></tr>
            <tr><th>Desa / Kelurahan</th><td>{{ $bendungan->desa ?: '-' }}</td></tr>
            <tr><th>Latitude</th><td>{{ $bendungan->latitude ?? '-' }}</td></tr>
            <tr><th>Longitude</th><td>{{ $bendungan->longitude ?? '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Data Teknik</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>DTA (km²)</th><td>{{ $bendungan->luas_dta_km2 !== null ? number_format($bendungan->luas_dta_km2, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Luas Genangan (Ha)</th><td>{{ $bendungan->luas_genangan_ha !== null ? number_format($bendungan->luas_genangan_ha, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Volume Tampungan (m³)</th><td>{{ $bendungan->kapasitas_tampung !== null ? number_format($bendungan->kapasitas_tampung, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Tinggi Bendungan (m)</th><td>{{ $bendungan->tinggi_bendungan !== null ? number_format($bendungan->tinggi_bendungan, 2, ',', '.') : '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Fungsi Bendungan</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Irigasi (Ha)</th><td>{{ $bendungan->irigasi_ha !== null ? number_format($bendungan->irigasi_ha, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Ternak (ekor)</th><td>{{ $bendungan->ternak_ekor ?? '-' }}</td></tr>
            <tr><th>Air Baku (kk)</th><td>{{ $bendungan->air_baku_kk ?? '-' }}</td></tr>
            <tr><th>Air Baku (l/dt)</th><td>{{ $bendungan->air_baku_debit_l_dtk !== null ? number_format($bendungan->air_baku_debit_l_dtk, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>PLTM (kW)</th><td>{{ $bendungan->pltm_kw !== null ? number_format($bendungan->pltm_kw, 2, ',', '.') : '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Data Rehabilitasi</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Tahun Rehab</th><td>{{ $bendungan->tahun_rehab ?? '-' }}</td></tr>
            <tr>
                <th>Waktu Pelaksanaan Rehab</th>
                <td>
                    @if ($bendungan->waktu_rehab_mulai || $bendungan->waktu_rehab_selesai)
                        {{ $bendungan->waktu_rehab_mulai?->format('d-m-Y') ?? '-' }} s.d. {{ $bendungan->waktu_rehab_selesai?->format('d-m-Y') ?? '-' }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    @include('daerah-irigasi.partials.signature-block')
    @include('daerah-irigasi.partials.signature-prompt')
</body>
</html>
