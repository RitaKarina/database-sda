@extends('layouts.public')

@section('title', 'Status Tiket Pengaduan')

@section('content')
    <div class="container py-5" style="max-width: 900px">
        <a href="{{ route('public.status-pengaduan') }}" class="text-decoration-none">&laquo; Kembali</a>
        <h1 class="h3 fw-bold mt-3">Riwayat Status Pengaduan {{ $pengaduanBencana->kode_tiket }}</h1>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <p class="mb-1"><strong>Lokasi:</strong> {{ $pengaduanBencana->kabupaten }} / {{ $pengaduanBencana->kecamatan }} / {{ $pengaduanBencana->kelurahan }}</p>
                <p class="mb-0"><strong>Status saat ini:</strong> {{ ucfirst($pengaduanBencana->status) }}</p>
            </div>
        </div>

        <div class="mt-4">
            @forelse ($pengaduanBencana->tanggapans as $tanggapan)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <strong>{{ ucfirst($tanggapan->status) }}</strong>
                            <small class="text-secondary">{{ $tanggapan->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mt-2 mb-1">{{ $tanggapan->keterangan }}</p>
                        @if ($tanggapan->tindak_lanjut)
                            <p class="mb-0"><strong>Tindak lanjut:</strong> {{ $tanggapan->tindak_lanjut }}</p>
                        @endif
                        @if ($tanggapan->penjelasan_progres)
                            <p class="mb-1"><strong>Penjelasan progres:</strong> {{ $tanggapan->penjelasan_progres }}</p>
                        @endif
                        @if ($tanggapan->progres_persen !== null)
                            <div class="progress" style="height: 8px" role="progressbar" aria-label="Progres {{ $tanggapan->progres_persen }} persen" aria-valuenow="{{ $tanggapan->progres_persen }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $tanggapan->progres_persen }}%"></div></div>
                            <small class="text-secondary">{{ $tanggapan->progres_persen }}%</small>
                        @endif
                    </div>
                </div>
            @empty
                <div class="alert alert-secondary">Belum ada tanggapan.</div>
            @endforelse
        </div>
    </div>
@endsection
