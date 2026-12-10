<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Detail Embung</title>
    @php($printOrientation = 'portrait')
    @include('embung.partials.print-styles')
</head>
<body>
    @include('embung.partials.print-header', ['documentTitle' => 'DOKUMEN PROFIL EMBUNG'])

    <h2 class="record-title">{{ $embung->nama_embung }}</h2>
    @if ($embung->foto_path)
        <p><img src="{{ Storage::disk('public')->url($embung->foto_path) }}" alt="Foto {{ $embung->nama_embung }}" style="max-width: 100%; max-height: 180px; object-fit: contain"></p>
    @endif

    <h3 class="section-title">Informasi Utama</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Nama Embung</th><td>{{ $embung->nama_embung }}</td></tr>
            <tr><th>Nama Daerah Irigasi (D.I)</th><td>{{ $embung->daerahIrigasi?->nama_di ?? '-' }}</td></tr>
            <tr><th>Sumber Air</th><td>{{ $embung->sumber_air ?: '-' }}</td></tr>
            <tr><th>Tahun Pembangunan</th><td>{{ $embung->tahun_pembangunan ?? '-' }}</td></tr>
            <tr><th>Tahun OP Terakhir</th><td>{{ $embung->tahun_op_terakhir ?? '-' }}</td></tr>
            <tr><th>Kondisi</th><td>{{ $embung->kondisi ?: '-' }}</td></tr>
            <tr><th>Status Fungsi</th><td>{{ $embung->status_fungsi ?: '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Wilayah Administrasi dan Koordinat Lokasi</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Kabupaten / Kota</th><td>{{ $embung->kabupaten ?: '-' }}</td></tr>
            <tr><th>Kecamatan</th><td>{{ $embung->kecamatan ?: '-' }}</td></tr>
            <tr><th>Desa / Kelurahan</th><td>{{ $embung->desa ?: '-' }}</td></tr>
            <tr><th>Latitude</th><td>{{ $embung->latitude ?? '-' }}</td></tr>
            <tr><th>Longitude</th><td>{{ $embung->longitude ?? '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Data Teknis dan Infrastruktur</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Volume Tampungan (m³)</th><td>{{ $embung->volume_tampungan !== null ? number_format($embung->volume_tampungan, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Luas Layanan (Ha)</th><td>{{ $embung->luas_layanan !== null ? number_format($embung->luas_layanan, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Panjang Saluran (m)</th><td>{{ $embung->panjang_saluran_m !== null ? number_format($embung->panjang_saluran_m, 2, ',', '.') : '-' }}</td></tr>
            <tr><th>Tipe Konstruksi</th><td>{{ $embung->tipe_konstruksi ?: '-' }}</td></tr>
        </tbody>
    </table>

    <h3 class="section-title">Riwayat Perencanaan (2019–2035)</h3>
    <table class="report-table">
        <thead>
            <tr><th>Tahun</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @for ($year = 2019; $year <= 2035; $year++)
                <tr>
                    <td>{{ $year }}</td>
                    <td>{{ (int) $embung->tahun_perencanaan === $year ? 'Tahun perencanaan yang tercatat' : '-' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <h3 class="section-title">Keterangan</h3>
    <table class="report-table detail-table">
        <tbody>
            <tr><th>Keterangan / Catatan</th><td>{{ $embung->keterangan ?: '-' }}</td></tr>
        </tbody>
    </table>

    @include('daerah-irigasi.partials.signature-block')
    @include('daerah-irigasi.partials.signature-prompt')
</body>
</html>
