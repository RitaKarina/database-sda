@extends('layouts.app')

@section('title', 'Data Embung & Tampungan Air')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Embung</li>
@endsection

@section('content')
<div class="container-fluid py-4 embung-page">
    <x-admin.page-header
        title="Data Embung & Tampungan Air"
        description="Daftar embung dan tampungan air beserta lokasi, fungsi, dan status publikasi."
        :print-url="route('embung.print-all', request()->only(['search', 'kabupaten_id']))"
        :add-url="route('embung.create')"
        add-label="Tambah Data"
    >
        <a href="{{ route('embung.export-all', request()->only(['search', 'kabupaten_id', 'status_fungsi'])) }}" class="btn btn-outline-success px-3 rounded-3">
            <i class="fas fa-file-excel me-1" aria-hidden="true"></i> Ekspor Excel
        </a>
    </x-admin.page-header>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-3 border-bottom d-print-none">
            <form action="{{ route('embung.index') }}" method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <label for="embung-search" class="form-label fw-semibold">Cari nama embung</label>
                    <input type="text" id="embung-search" name="search" class="form-control" placeholder="Cari nama embung..." value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="embung-kabupaten" class="form-label fw-semibold">Filter kabupaten</label>
                    <select id="embung-kabupaten" name="kabupaten_id" class="form-select">
                        <option value="">-- Semua Kabupaten --</option>
                        @foreach ($kabupatens as $kabupaten)
                            <option value="{{ $kabupaten }}" {{ request('kabupaten_id') === $kabupaten ? 'selected' : '' }}>{{ $kabupaten }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="embung-status-fungsi" class="form-label fw-semibold">Filter status fungsi</label>
                    <select id="embung-status-fungsi" name="status_fungsi" class="form-select">
                        <option value="">-- Semua Status Fungsi --</option>
                        @foreach (['Aktif', 'Tidak Aktif'] as $statusFungsi)
                            <option value="{{ $statusFungsi }}" @selected(request('status_fungsi') === $statusFungsi)>{{ $statusFungsi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 rounded-3 flex-grow-1">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('embung.index') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fas fa-undo me-1" aria-hidden="true"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <x-admin.table-card>
        <table class="table table-hover align-middle text-center mb-0 embung-table">
                <thead class="bg-light align-middle">
                    <tr>
                        <th class="py-3">No</th>
                        <th class="py-3">Nama Embung</th>
                        <th class="py-3">Nama D.I</th>
                        <th class="py-3">Kabupaten / Kecamatan</th>
                        <th class="py-3">Volume Tampungan (m³)</th>
                        <th class="py-3">Luas Layanan (Ha)</th>
                        <th class="py-3">Panjang Saluran (m)</th>
                        <th class="py-3">Kondisi</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Publikasi</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($embungs as $item)
                        <tr>
                            <td class="text-center">{{ $embungs->firstItem() + $loop->index }}</td>
                            <td>
                                <a href="{{ route('embung.show', $item) }}" class="text-primary text-decoration-none fw-semibold">
                                    {{ $item->nama_embung }}
                                </a>
                            </td>
                            <td>{{ $item->daerahIrigasi?->nama_di ?? '-' }}</td>
                            <td>
                                <div class="fw-normal">{{ $item->kabupaten ?: '-' }}</div>
                                <div class="text-muted small">{{ $item->kecamatan ?: '-' }}{{ $item->desa ? ' / '.$item->desa : '' }}</div>
                            </td>
                            <td>{{ $item->volume_tampungan !== null ? number_format($item->volume_tampungan, 2, '.', ',') : '-' }}</td>
                            <td>{{ $item->luas_layanan !== null ? number_format($item->luas_layanan, 2, '.', ',') : '-' }}</td>
                            <td>{{ $item->panjang_saluran_m !== null ? number_format($item->panjang_saluran_m, 2, '.', ',') : '-' }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->kondisi === 'Baik' ? 'bg-success' : ($item->kondisi === 'Rusak Ringan' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $item->kondisi ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->status_fungsi === 'Aktif' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                    {{ $item->status_fungsi ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $item->status_publikasi === 'publik' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($item->status_publikasi) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('admin.publication-status.update', ['module' => 'embung', 'record' => $item->id]) }}" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_publikasi" value="{{ $item->status_publikasi === 'publik' ? 'draft' : 'publik' }}">
                                    <button type="submit" class="btn btn-sm {{ $item->status_publikasi === 'publik' ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $item->status_publikasi === 'publik' ? 'Sembunyikan' : 'Publikasikan' }}
                                    </button>
                                </form>
                                <x-admin.action-group
                                    :view-url="route('embung.show', $item)"
                                    :edit-url="route('embung.edit', $item)"
                                    :print-url="route('embung.print', $item)"
                                    :export-url="route('embung.export', $item->id)"
                                    :delete-url="route('embung.destroy', $item)"
                                    delete-confirm="Apakah Anda yakin ingin menghapus data ini?"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">Belum ada data embung.</td>
                        </tr>
                    @endforelse
                </tbody>
        </table>
    </x-admin.table-card>

    <div class="d-flex justify-content-end mt-3">
        {{ $embungs->links() }}
    </div>
</div>
@endsection
