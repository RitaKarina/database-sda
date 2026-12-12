@extends('layouts.app')

@section('title', 'Detail Bendungan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('bendungan.index') }}">Bendungan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="admin-page-title fw-bold text-dark mb-0"><i class="fas fa-archway text-primary me-2" aria-hidden="true"></i>{{ $bendungan->nama_bendungan }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('bendungan.edit', $bendungan->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1" aria-hidden="true"></i> Edit Data</a>
            <a href="{{ route('bendungan.print', $bendungan->id) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm"><i class="fas fa-print me-1" aria-hidden="true"></i> Cetak PDF</a>
            <a href="{{ route('bendungan.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Kembali</a>
        </div>
    </div>

    <div class="row g-3">
        @if ($bendungan->foto_path)
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <img src="{{ Storage::disk('public')->url($bendungan->foto_path) }}" alt="Foto {{ $bendungan->nama_bendungan }}" class="img-fluid rounded border" style="max-height: 360px">
                    </div>
                </div>
            </div>
        @endif
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Informasi Utama</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted" style="width: 40%">Nama Bendungan</td><td>{{ $bendungan->nama_bendungan }}</td></tr>
                        <tr><td class="text-muted">Nama Sungai / DAS</td><td>{{ $bendungan->sungai ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Tahun Mulai Operasi</td><td>{{ $bendungan->tahun_mulai_operasi ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Kondisi</td><td><span class="badge {{ $bendungan->kondisi === 'Baik' ? 'bg-success' : ($bendungan->kondisi === 'Rusak Ringan' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $bendungan->kondisi }}</span></td></tr>
                        <tr><td class="text-muted">Status Fungsi</td><td><span class="badge text-bg-info">{{ $bendungan->status_fungsi }}</span></td></tr>
                        <tr><td class="text-muted">Keterangan</td><td>{{ $bendungan->keterangan ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-map-marked-alt me-2"></i>Wilayah Administrasi</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted" style="width: 40%">Kabupaten / Kota</td><td>{{ $bendungan->kabupaten?->nama_kabupaten ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Kecamatan</td><td>{{ $bendungan->kecamatan ?: '-' }}</td></tr>
                        <tr><td class="text-muted">Desa / Kelurahan</td><td>{{ $bendungan->desa ?: '-' }}</td></tr>
                        <tr><td class="text-muted">Latitude</td><td>{{ $bendungan->latitude ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Longitude</td><td>{{ $bendungan->longitude ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-tools me-2"></i>Data Teknik</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted" style="width: 40%">DTA (km²)</td><td>{{ $bendungan->luas_dta_km2 !== null ? number_format($bendungan->luas_dta_km2, 2, ',', '.') : '-' }}</td></tr>
                        <tr><td class="text-muted">Luas Genangan (Ha)</td><td>{{ $bendungan->luas_genangan_ha !== null ? number_format($bendungan->luas_genangan_ha, 2, ',', '.') : '-' }}</td></tr>
                        <tr><td class="text-muted">Volume Tampungan (m³)</td><td>{{ $bendungan->kapasitas_tampung !== null ? number_format($bendungan->kapasitas_tampung, 2, ',', '.') : '-' }}</td></tr>
                        <tr><td class="text-muted">Tinggi Bendungan (m)</td><td>{{ $bendungan->tinggi_bendungan !== null ? number_format($bendungan->tinggi_bendungan, 2, ',', '.') : '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-water me-2"></i>Fungsi Bendungan</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted" style="width: 40%">Irigasi (Ha)</td><td>{{ $bendungan->irigasi_ha !== null ? number_format($bendungan->irigasi_ha, 2, ',', '.') : '-' }}</td></tr>
                        <tr><td class="text-muted">Ternak (ekor)</td><td>{{ $bendungan->ternak_ekor ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Air Baku (kk)</td><td>{{ $bendungan->air_baku_kk ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Air Baku (l/dt)</td><td>{{ $bendungan->air_baku_debit_l_dtk !== null ? number_format($bendungan->air_baku_debit_l_dtk, 2, ',', '.') : '-' }}</td></tr>
                        <tr><td class="text-muted">PLTM (kW)</td><td>{{ $bendungan->pltm_kw !== null ? number_format($bendungan->pltm_kw, 2, ',', '.') : '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold text-primary"><i class="fas fa-calendar-check me-2"></i>Data Rehabilitasi</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted" style="width: 20%">Tahun Rehab</td><td>{{ $bendungan->tahun_rehab ?? '-' }}</td></tr>
                        <tr><td class="text-muted">Waktu Pelaksanaan Rehab</td><td>
                            @if ($bendungan->waktu_rehab_mulai || $bendungan->waktu_rehab_selesai)
                                {{ $bendungan->waktu_rehab_mulai?->format('d-m-Y') ?? '-' }} s.d. {{ $bendungan->waktu_rehab_selesai?->format('d-m-Y') ?? '-' }}
                            @else
                                -
                            @endif
                        </td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
