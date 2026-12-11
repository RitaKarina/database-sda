<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan Bencana</title>
    <style>
        @page { size: A4; margin: 14mm; }
        body { margin: 0; color: #1f2925; font-family: Arial, sans-serif; font-size: 11pt; }
        .print-page { max-width: 210mm; margin: 0 auto; }
        h1 { margin: 0 0 14px; text-align: center; font-size: 17pt; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #9aa49f; padding: 7px; vertical-align: top; }
        th { width: 28%; background: #f2f5f3; text-align: left; }
        .photos { margin-top: 14px; }
        .photo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .photo-grid img { width: 100%; height: 90px; object-fit: cover; border: 1px solid #ccd4d0; page-break-inside: avoid; }
        td { overflow-wrap: anywhere; }
        .photo-empty { color: #66736e; }
        @media print {
            .public-header, .public-footer, nav, button, .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<main class="print-page">
    <h1>Laporan Pengaduan Bencana</h1>
    @php $last = $pengaduanBencana->tanggapans->sortByDesc('created_at')->first(); @endphp
    <table>
        <tbody>
            <tr><th>Kode Tiket</th><td>{{ $pengaduanBencana->kode_tiket }}</td></tr>
            <tr><th>Nama Pelapor</th><td>{{ $pengaduanBencana->nama_pelapor }}</td></tr>
            <tr><th>Kontak Pelapor</th><td>{{ $pengaduanBencana->kontak_pelapor }}</td></tr>
            <tr><th>Kabupaten</th><td>{{ $pengaduanBencana->kabupaten }}</td></tr>
            <tr><th>Kecamatan</th><td>{{ $pengaduanBencana->kecamatan }}</td></tr>
            <tr><th>Kelurahan/Desa</th><td>{{ $pengaduanBencana->kelurahan }}</td></tr>
            <tr><th>Waktu Kejadian</th><td>{{ $pengaduanBencana->waktu_kejadian->format('d/m/Y H:i') }}</td></tr>
            <tr><th>Waktu Pengaduan</th><td>{{ $pengaduanBencana->waktu_pengaduan->format('d/m/Y H:i') }}</td></tr>
            <tr><th>Laporan Kerusakan</th><td>{{ $pengaduanBencana->laporan_kerusakan }}</td></tr>
            <tr><th>Pengamat Kewenangan</th><td>
                {{ $pengaduanBencana->nama_pengamat ?: '-' }}
                @if ($pengaduanBencana->no_hp_pengamat)
                    <br>{{ $pengaduanBencana->no_hp_pengamat }}
                @endif
            </td></tr>
            <tr><th>Status</th><td>{{ ucfirst($pengaduanBencana->status) }}</td></tr>
            <tr><th>Penjelasan Progres Terakhir</th><td>
                {{ $last?->penjelasan_progres ?: ($last?->keterangan ?: '-') }}
                @if ($last?->progres_persen !== null)
                    <br>Progres: {{ $last->progres_persen }}%
                @endif
            </td></tr>
        </tbody>
    </table>
    <section class="photos">
        <strong>Jumlah Foto: {{ $pengaduanBencana->fotos->count() }}</strong>
        @if ($pengaduanBencana->fotos->isEmpty())
            <p class="photo-empty">Tidak ada foto bukti.</p>
        @else
            <div class="photo-grid">
                @foreach ($pengaduanBencana->fotos as $foto)
                    <img src="{{ asset('storage/'.$foto->path) }}" alt="Foto bukti">
                @endforeach
            </div>
        @endif
    </section>
</main>
<script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>
