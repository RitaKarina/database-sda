@extends('layouts.app')

@section('title', 'Data Bendungan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Bendungan</li>
@endsection

@section('content')
<div class="container-fluid py-4 bendungan-page">
    <x-admin.page-header
        title="Data Bendungan"
        description="Daftar bendungan beserta kabupaten, kondisi, dan status publikasi."
        :print-url="route('bendungan.print-all', request()->only(['search', 'kabupaten_id']))"
        :add-url="route('bendungan.create')"
    />

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <x-admin.table-card>
        <x-slot:header>
            <form action="{{ route('bendungan.index') }}" method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <label for="bendungan-search" class="form-label fw-semibold">Cari nama bendungan</label>
                    <input type="text" id="bendungan-search" name="search" class="form-control" placeholder="Cari nama bendungan..." value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="bendungan-kabupaten" class="form-label fw-semibold">Filter kabupaten</label>
                    <select id="bendungan-kabupaten" name="kabupaten_id" class="form-select">
                        <option value="">-- Semua Kabupaten --</option>
                        @foreach($kabupatens as $kabupaten)
                            <option value="{{ $kabupaten->id }}" {{ request('kabupaten_id') == $kabupaten->id ? 'selected' : '' }}>
                                {{ $kabupaten->nama_kabupaten }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 rounded-3 flex-grow-1">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('bendungan.index') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fas fa-undo me-1" aria-hidden="true"></i> Reset
                    </a>
                </div>
            </form>
        </x-slot:header>
            <table class="table table-hover align-middle text-center mb-0 bendungan-table">
                <thead class="bg-light text-center align-middle">
                    <tr>
                        <th width="50" class="py-3">No</th>
                        <th class="py-3">Nama Bendungan</th>
                        <th class="py-3">Kabupaten &amp; Kecamatan</th>
                        <th class="py-3">DTA<br>(km²)</th>
                        <th class="py-3">Luas Genangan<br>(Ha)</th>
                        <th class="py-3">Volume Tampungan<br>(m³)</th>
                        <th class="py-3">Kondisi</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Publikasi</th>
                        <th width="140" class="py-3">Kelengkapan Data</th>
                        <th width="140" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bendungans as $key => $item)
                        <tr>
                            <td class="text-center">{{ $bendungans->firstItem() + $key }}</td>
                            <td>
                                <a href="{{ route('bendungan.show', $item->id) }}" class="text-primary text-decoration-none fw-semibold">
                                    {{ $item->nama_bendungan }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-normal">{{ $item->kabupaten->nama_kabupaten ?? '-' }}</div>
                                <div class="text-muted small">
                                    {{ $item->kecamatan ?? '-' }}{{ $item->desa ? ' / '.$item->desa : '' }}
                                    @if ($item->sungai)
                                        <span class="d-block">Sungai: {{ $item->sungai }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $item->luas_dta_km2 !== null ? number_format($item->luas_dta_km2, 2, '.', ',') : '-' }}</td>
                            <td>{{ $item->luas_genangan_ha !== null ? number_format($item->luas_genangan_ha, 2, '.', ',') : '-' }}</td>
                            <td>{{ $item->kapasitas_tampung !== null ? number_format($item->kapasitas_tampung, 2, '.', ',') : '-' }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->kondisi === 'Baik' ? 'bg-success' : ($item->kondisi === 'Rusak Ringan' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $item->kondisi ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->status_fungsi === 'Berfungsi' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                    {{ $item->status_fungsi ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->status_publikasi === 'publik' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($item->status_publikasi) }}
                                </span>
                            </td>
                            <td>
                                <x-admin.completeness :value="$item->kelengkapan_data" />
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('admin.publication-status.update', ['module' => 'bendungan', 'record' => $item->id]) }}" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_publikasi" value="{{ $item->status_publikasi === 'publik' ? 'draft' : 'publik' }}">
                                    <button type="submit" class="btn btn-sm {{ $item->status_publikasi === 'publik' ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $item->status_publikasi === 'publik' ? 'Sembunyikan' : 'Publikasikan' }}
                                    </button>
                                </form>
                                <x-admin.action-group
                                    :view-url="route('bendungan.show', $item->id)"
                                    :edit-url="route('bendungan.edit', $item->id)"
                                    :print-url="route('bendungan.print', $item->id)"
                                    :delete-url="route('bendungan.destroy', $item->id)"
                                    delete-confirm="Apakah Anda yakin ingin menghapus data ini?"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">Belum ada data bendungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
    </x-admin.table-card>

    @if ($bendungans->hasPages())
        <div class="d-flex justify-content-end mt-3">
            {{ $bendungans->links() }}
        </div>
    @endif
</div>
@endsection