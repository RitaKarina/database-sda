@extends('layouts.app')

@section('title', 'Detail Realisasi')

@section('content')
@php
    $monthlyValues = $realisasi->realisasiKeuanganBulanans
        ->where('tahun', (int) $realisasi->tahun)
        ->keyBy('bulan');
    $quarterTotals = $realisasi->quarter_totals;
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="admin-page-title mb-0">Detail Realisasi</h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('realisasi.edit', $realisasi) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('realisasi.print', $realisasi) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm"><i class="fas fa-print me-1"></i>Cetak</a>
        <a href="{{ route('realisasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th style="width: 30%">Paket Pekerjaan</th><td>{{ $realisasi->subKegiatan?->nama_sub_kegiatan ?? '-' }}</td></tr>
            <tr><th>Tahun Realisasi</th><td>{{ $realisasi->tahun }}</td></tr>
            <tr><th>Realisasi Fisik</th><td>{{ number_format($realisasi->realisasi_fisik_persen, 2, ',', '.') }}%</td></tr>
            <tr><th>Anggaran</th><td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $realisasi->anggaran_rp) }}</td></tr>
            <tr><th>Total Realisasi Keuangan</th><td>{{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) $realisasi->total_realisasi_keuangan_rp) }}</td></tr>
            <tr><th>Realisasi Keuangan (%)</th><td>{{ number_format($realisasi->realisasi_keuangan_persen, 2, ',', '.') }}%</td></tr>
            <tr><th>Sisa Anggaran</th><td>{{ $realisasi->sisa_anggaran_rp !== null ? \App\Models\RealisasiFisikKeuangan::formatRupiah($realisasi->sisa_anggaran_rp) : '' }}</td></tr>
            <tr><th>Keterangan</th><td>{{ $realisasi->keterangan ?: '-' }}</td></tr>
        </table>

        <h5 class="mt-4">Realisasi Keuangan per Triwulan</h5>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr><th>Triwulan</th><th>Realisasi per Bulan</th><th class="text-end">Total TW</th></tr>
                </thead>
                <tbody>
                    @foreach (range(1, 4) as $triwulan)
                        <tr>
                            <td>TW {{ $triwulan }}</td>
                            <td>
                                @foreach (range(($triwulan - 1) * 3 + 1, $triwulan * 3) as $month)
                                    <span class="d-inline-block me-3">
                                        {{ \App\Models\RealisasiKeuanganBulanan::NAMA_BULAN[$month] }}:
                                        {{ \App\Models\RealisasiFisikKeuangan::formatRupiah((float) ($monthlyValues->get($month)?->nilai_rp ?? 0)) }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="text-end">{{ \App\Models\RealisasiFisikKeuangan::formatRupiah($quarterTotals[$triwulan]) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
