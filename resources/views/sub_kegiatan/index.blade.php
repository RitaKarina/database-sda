@extends('layouts.app')

@section('title', 'Data Paket Pekerjaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header
        title="Data Paket Pekerjaan"
        description="Daftar paket pekerjaan beserta tahun anggaran, pagu, dan status pekerjaan."
        :add-url="route('paket-pekerjaan.create')"
        add-label="Tambah Data"
    />

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<x-admin.table-card>
    <x-slot:header>
        <form action="{{ route('paket-pekerjaan.index') }}" method="GET" class="row g-2">
            <div class="col-12 col-md-6">
                <label for="paket-search" class="form-label fw-semibold">Cari nama paket pekerjaan</label>
                <input type="text" id="paket-search" name="search" class="form-control" placeholder="Cari nama paket pekerjaan..." value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-3">
                <label for="paket-tahun" class="form-label fw-semibold">Filter tahun anggaran</label>
                <input type="number" id="paket-tahun" name="tahun_anggaran" class="form-control" placeholder="Tahun anggaran" min="1900" max="2100" value="{{ request('tahun_anggaran') }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 rounded-3 flex-grow-1">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                <a href="{{ route('paket-pekerjaan.index') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filter" aria-label="Reset Filter">
                    <i class="fas fa-undo me-1" aria-hidden="true"></i> Reset
                </a>
            </div>
        </form>
    </x-slot:header>
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="bg-light align-middle">
                    <tr>
                        <th>No</th>
                        <th>Nama Paket Pekerjaan</th>
                        <th>Kabupaten</th>
                        <th>Tahun</th>
                        <th>Pagu (Rp)</th>
                        <th>Kontrak (Rp)</th>
                        <th>Kontraktor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subKegiatans as $item)
                    <tr>
                        <td>{{ $subKegiatans->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('paket-pekerjaan.show', $item) }}" class="text-primary text-decoration-none fw-semibold">
                                {{ $item->nama_sub_kegiatan }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-normal">{{ $item->kabupaten_label }}</div>
                            <div class="text-muted small">{{ $item->kecamatan_label }}</div>
                        </td>
                        <td>{{ $item->tahun_anggaran }}</td>
                        <td>Rp {{ number_format($item->pagu_anggaran, 2, '.', ',') }}</td>
                        <td>Rp {{ number_format($item->nilai_kontrak, 2, '.', ',') }}</td>
                        <td>{{ $item->kontraktor ?: '-' }}</td>
                        <td>{{ $item->status_pekerjaan ?: '-' }}</td>
                        <td class="text-nowrap">
                            <x-admin.action-group
                                :view-url="route('paket-pekerjaan.show', $item)"
                                :edit-url="route('paket-pekerjaan.edit', $item)"
                                :print-url="route('paket-pekerjaan.print', $item)"
                                :delete-url="route('paket-pekerjaan.destroy', $item)"
                                delete-confirm="Yakin ingin menghapus Paket Pekerjaan ini?"
                            />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data Paket Pekerjaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
</x-admin.table-card>
@if ($subKegiatans->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $subKegiatans->links() }}
    </div>
@endif
</div>
@endsection