<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Paket Pekerjaan - {{ $subKegiatan->nama_sub_kegiatan }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { width: 30%; background: #f2f2f2; }
        img { max-width: 100%; max-height: 180px; object-fit: contain; margin-bottom: 16px; }
        .print-actions { margin-bottom: 20px; }
        .print-actions button { min-height: 44px; padding: 8px 14px; cursor: pointer; }
        @media print {
            @page { margin: 12mm; }
            body { margin: 10mm; }
            .print-actions { display: none; }
            tr, img { page-break-inside: avoid; }
            td { overflow-wrap: anywhere; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>
    <h1>DATA PAKET PEKERJAAN</h1>
    @if ($subKegiatan->foto_path)
        <img src="{{ Storage::disk('public')->url($subKegiatan->foto_path) }}" alt="Foto {{ $subKegiatan->nama_sub_kegiatan }}">
    @endif
    <table>
        <tbody>
            <tr><th>Nama Paket Pekerjaan</th><td>{{ $subKegiatan->nama_sub_kegiatan }}</td></tr>
            <tr><th>Kabupaten</th><td>{{ $subKegiatan->kabupaten_label }}</td></tr>
            <tr><th>Kecamatan</th><td>{{ $subKegiatan->kecamatan_label }}</td></tr>
            <tr><th>Tahun Anggaran</th><td>{{ $subKegiatan->tahun_anggaran }}</td></tr>
            <tr><th>Pagu Anggaran</th><td>Rp {{ number_format($subKegiatan->pagu_anggaran, 0, ',', '.') }}</td></tr>
            <tr><th>Nilai Kontrak</th><td>Rp {{ number_format($subKegiatan->nilai_kontrak, 0, ',', '.') }}</td></tr>
            <tr><th>Kontraktor</th><td>{{ $subKegiatan->kontraktor ?: '-' }}</td></tr>
            <tr><th>Status Pekerjaan</th><td>{{ $subKegiatan->status_pekerjaan }}</td></tr>
        </tbody>
    </table>

    <h2>Realisasi Tahunan dan Catatan</h2>
    @forelse ($subKegiatan->realisasis->groupBy('tahun') as $tahun => $realisasiTahunan)
        <h3>Tahun {{ $tahun }}</h3>
        <table>
            <thead>
                <tr>
                    <th>Realisasi Fisik</th>
                    <th>Anggaran</th>
                    <th>Realisasi Keuangan</th>
                    <th>Realisasi Keuangan (%)</th>
                    <th>Sisa Anggaran</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($realisasiTahunan as $realisasi)
                    <tr>
                        <td>{{ number_format($realisasi->realisasi_fisik_persen, 2, ',', '.') }}%</td>
                        <td>Rp {{ number_format($realisasi->anggaran_rp, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($realisasi->realisasi_keuangan_rp, 0, ',', '.') }}</td>
                        <td>{{ number_format($realisasi->realisasi_keuangan_persen, 2, ',', '.') }}%</td>
                        <td>Rp {{ number_format($realisasi->sisa_anggaran_rp, 0, ',', '.') }}</td>
                        <td>{{ $realisasi->keterangan ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <p>Belum ada data realisasi atau catatan tahunan.</p>
    @endforelse
</body>
</html>
