<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Perencanaan - {{ $perencanaan->usulan_kegiatan }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { width: 30%; background: #f2f2f2; }
        img { max-width: 100%; max-height: 180px; object-fit: contain; margin-bottom: 16px; }
        @media print {
            @page { margin: 12mm; }
            body { margin: 10mm; }
            tr, img { page-break-inside: avoid; }
            td { overflow-wrap: anywhere; }
        }
    </style>
</head>
<body>
    <h1>DATA PERENCANAAN</h1>
    <table>
        <tbody>
            <tr><th>Usulan Kegiatan</th><td>{{ $perencanaan->usulan_kegiatan }}</td></tr>
            <tr><th>Sumber Dana</th><td>{{ $perencanaan->sumber_dana ?: '-' }}</td></tr>
            <tr><th>Tahun</th><td>{{ $perencanaan->tahun_perencanaan }}</td></tr>
            <tr><th>Status DED</th><td>{{ $perencanaan->status_ded }}</td></tr>
            <tr><th>Status RC</th><td>{{ $perencanaan->status_rc }}</td></tr>
            @if ($perencanaan->dokumen_pdf_path)
                <tr><th>Dokumen PDF</th><td>{{ $perencanaan->dokumen_pdf_nama_asli }}</td></tr>
            @endif
            @if ($perencanaan->dokumen_ded_path)
                <tr><th>Dokumen DED</th><td>{{ $perencanaan->dokumen_ded_nama }}</td></tr>
            @endif
            @if ($perencanaan->dokumen_rc_path)
                <tr><th>Dokumen RC</th><td>{{ $perencanaan->dokumen_rc_nama }}</td></tr>
            @endif
        </tbody>
    </table>
</body>
</html>
