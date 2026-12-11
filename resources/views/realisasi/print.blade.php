<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Realisasi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { width: 30%; background: #f2f2f2; }
        @media print {
            @page { margin: 12mm; }
            body { margin: 10mm; }
            tr { page-break-inside: avoid; }
            td { overflow-wrap: anywhere; }
        }
    </style>
</head>
<body>
    <h1>REALISASI FISIK & KEUANGAN</h1>
    @php
        $monthlyValues = $realisasi->realisasiKeuanganBulanans
            ->where('tahun', (int) $realisasi->tahun)
            ->keyBy('bulan');
        $quarterTotals = $realisasi->quarter_totals;
    @endphp
    <table>
        <tbody>
            <tr><th>Paket Pekerjaan</th><td>{{ $realisasi->subKegiatan?->nama_sub_kegiatan ?? '-' }}</td></tr>
            <tr><th>Tahun</th><td>{{ $realisasi->tahun }}</td></tr>
            <tr><th>Realisasi Fisik</th><td>{{ number_format($realisasi->realisasi_fisik_persen, 2, ',', '.') }}%</td></tr>
            <tr><th>Anggaran</th><td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $realisasi->anggaran_rp) }}</td></tr>
            <tr><th>Total Realisasi Keuangan</th><td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $realisasi->total_realisasi_keuangan_rp) }}</td></tr>
            <tr><th>Realisasi Keuangan (%)</th><td>{{ number_format($realisasi->realisasi_keuangan_persen, 2, ',', '.') }}%</td></tr>
            <tr><th>Sisa Anggaran</th><td>{{ $realisasi->sisa_anggaran_rp !== null ? \App\Models\RealisasiFisikKeuangan::formatRupiah($realisasi->sisa_anggaran_rp) : '' }}</td></tr>
            <tr><th>Keterangan</th><td>{{ $realisasi->keterangan ?: '-' }}</td></tr>
            @foreach (range(1, 4) as $triwulan)
                <tr>
                    <th>TW {{ $triwulan }} - Total TW</th>
                    <td>
                        @foreach (range(($triwulan - 1) * 3 + 1, $triwulan * 3) as $month)
                            {{ \App\Models\RealisasiKeuanganBulanan::NAMA_BULAN[$month] }}:
                            {{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) ($monthlyValues->get($month)?->nilai_rp ?? 0)) }}<br>
                        @endforeach
                        <strong>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($quarterTotals[$triwulan]) }}</strong>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
