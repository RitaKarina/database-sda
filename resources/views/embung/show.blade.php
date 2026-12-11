@extends('layouts.app')

@section('title', 'Detail Embung')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('embung.index') }}">Embung</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="admin-page-title fw-bold text-dark mb-0"><i class="fas fa-water text-primary me-2" aria-hidden="true"></i>{{ $embung->nama_embung }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('embung.export', $embung->id) }}" class="btn btn-success btn-sm"><i class="fas fa-file-excel me-1"></i> Ekspor Excel</a>
            <a href="{{ route('embung.print', $embung->id) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm"><i class="fas fa-print me-1"></i> Cetak</a>
            <a href="{{ route('embung.edit', $embung) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i> Edit Data</a>
            <a href="{{ route('embung.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Informasi Detail Embung</div>
        <div class="card-body">
            @if ($embung->foto_path)
                <div class="mb-4">
                    <img src="{{ Storage::disk('public')->url($embung->foto_path) }}" alt="Foto {{ $embung->nama_embung }}" class="img-fluid rounded border" style="max-height: 360px">
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tr><td class="text-muted" style="width: 30%">Nama D.I</td><td>{{ $embung->daerahIrigasi?->nama_di ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Kabupaten / Kota</td><td>{{ $embung->kabupaten ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Kecamatan</td><td>{{ $embung->kecamatan ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Desa / Kelurahan</td><td>{{ $embung->desa ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Volume Tampungan</td><td>{{ $embung->volume_tampungan !== null ? number_format($embung->volume_tampungan, 2, ',', '.') . ' m³' : '-' }}</td></tr>
                    <tr><td class="text-muted">Luas Layanan (Ha)</td><td>{{ $embung->luas_layanan !== null ? number_format($embung->luas_layanan, 2, ',', '.') : '-' }}</td></tr>
                    <tr><td class="text-muted">Panjang Saluran (m)</td><td>{{ $embung->panjang_saluran_m !== null ? number_format($embung->panjang_saluran_m, 2, ',', '.') : '-' }}</td></tr>
                    <tr><td class="text-muted">Tipe Konstruksi</td><td>{{ $embung->tipe_konstruksi ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Riwayat Perencanaan (Tahun)</td><td>{{ $embung->tahun_perencanaan ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Sumber Air</td><td>{{ $embung->sumber_air ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tahun Pembangunan</td><td>{{ $embung->tahun_pembangunan ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tahun OP Terakhir</td><td>{{ $embung->tahun_op_terakhir ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Kondisi</td><td><span class="badge {{ $embung->kondisi === 'Baik' ? 'bg-success' : ($embung->kondisi === 'Rusak Ringan' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $embung->kondisi ?? '-' }}</span></td></tr>
                    <tr><td class="text-muted">Status Fungsi</td><td><span class="badge text-bg-info">{{ $embung->status_fungsi ?? '-' }}</span></td></tr>
                    <tr><td class="text-muted">Latitude</td><td>{{ $embung->latitude ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Longitude</td><td>{{ $embung->longitude ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Keterangan</td><td>{{ $embung->keterangan ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
