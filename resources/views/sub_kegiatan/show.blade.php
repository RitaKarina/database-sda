@extends('layouts.app')

@section('title', 'Detail Paket Pekerjaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="admin-page-title mb-0">{{ $subKegiatan->nama_sub_kegiatan }}</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('paket-pekerjaan.edit', $subKegiatan) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('paket-pekerjaan.print', $subKegiatan) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm"><i class="fas fa-print me-1"></i>Cetak PDF</a>
        <a href="{{ route('paket-pekerjaan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if ($subKegiatan->foto_path)
            <img src="{{ Storage::disk('public')->url($subKegiatan->foto_path) }}" alt="Foto {{ $subKegiatan->nama_sub_kegiatan }}" class="img-fluid rounded border mb-4" style="max-height: 360px">
        @endif
        <div class="table-responsive">
        <table class="table table-borderless">
            <tr><th style="width: 30%">Nama Paket Pekerjaan</th><td>{{ $subKegiatan->nama_sub_kegiatan }}</td></tr>
            <tr><th>Kabupaten</th><td>{{ $subKegiatan->kabupaten_label }}</td></tr>
            <tr><th>Kecamatan</th><td>{{ $subKegiatan->kecamatan_label }}</td></tr>
            <tr><th>Tahun Anggaran</th><td>{{ $subKegiatan->tahun_anggaran }}</td></tr>
            <tr><th>Pagu Anggaran</th><td>Rp {{ number_format($subKegiatan->pagu_anggaran, 0, ',', '.') }}</td></tr>
            <tr><th>Nilai Kontrak</th><td>Rp {{ number_format($subKegiatan->nilai_kontrak, 0, ',', '.') }}</td></tr>
            <tr><th>Kontraktor</th><td>{{ $subKegiatan->kontraktor ?: '-' }}</td></tr>
            <tr><th>Status Pekerjaan</th><td>{{ $subKegiatan->status_pekerjaan }}</td></tr>
        </table>
        </div>
    </div>
</div>
@endsection
