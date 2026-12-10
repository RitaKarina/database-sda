@extends('layouts.app')

@section('title', 'Data Paket Pekerjaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header
        title="Data Paket Pekerjaan"
        :add-url="route('sub-kegiatan.create')"
        add-label="Tambah Data"
    />

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<x-admin.table-card>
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
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('sub-kegiatan.show', $item) }}" class="text-primary text-decoration-none fw-semibold">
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
                                :view-url="route('sub-kegiatan.show', $item)"
                                :edit-url="route('sub-kegiatan.edit', $item)"
                                :print-url="route('sub-kegiatan.print', $item)"
                                :delete-url="route('sub-kegiatan.destroy', $item)"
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
</div>
@endsection