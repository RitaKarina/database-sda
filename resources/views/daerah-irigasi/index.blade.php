@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header
        title="Data Daerah Irigasi"
        description="Daftar daerah irigasi beserta luas, nilai IKSI, dan status publikasi."
        :print-url="route('daerah-irigasi.print-all')"
        :add-url="route('daerah-irigasi.create')"
    />

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <x-admin.table-card>
        <x-slot:header>
            <form action="{{ route('daerah-irigasi.index') }}" method="GET" class="row g-2">
                <div class="col-12 col-md-5">
                    <label for="di-search" class="form-label fw-semibold">Cari nama daerah irigasi</label>
                    <input type="text" id="di-search" name="search" class="form-control" placeholder="Cari nama daerah irigasi..." value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label for="di-status-publikasi" class="form-label fw-semibold">Filter status publikasi</label>
                    <select id="di-status-publikasi" name="status_publikasi" class="form-select">
                        <option value="">Semua Status Publikasi</option>
                        <option value="publik" @selected(request('status_publikasi') === 'publik')>Publik</option>
                        <option value="draft" @selected(request('status_publikasi') === 'draft')>Draft</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 rounded-3 flex-grow-1">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('daerah-irigasi.index') }}" class="btn btn-outline-secondary px-3 rounded-3" title="Reset Filter" aria-label="Reset Filter">
                        <i class="fas fa-undo me-1" aria-hidden="true"></i> Reset
                    </a>
                </div>
            </form>
        </x-slot:header>
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-center align-middle">
                        <tr>
                            <th width="50" class="py-3">No</th>
                            <th class="py-3">Nama Daerah Irigasi</th>
                            <th class="py-3">Kabupaten & Kecamatan</th>
                            <th class="py-3">Luas Baku Permen 14 (Ha)</th>
                            <th class="py-3">Luas Fungsional Irigasi Teknis (Ha)</th>
                            <th class="py-3">Luas Fungsional Irigasi Non Teknis (Ha)</th>
                            <th class="py-3">IP (%)</th>
                            <th class="py-3">Nilai IKSI</th>
                            <th class="py-3">Thn Dok. Perencanaan</th>
                            <th width="140" class="py-3">Kelengkapan Data</th>
                            <th class="py-3">Publikasi</th>
                            <th width="140" class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daerahIrigasi as $index => $item)
                            <tr>
                                <!-- No -->
                                <td class="text-center">{{ $daerahIrigasi->firstItem() + $index }}</td>

                                <!-- Nama Daerah Irigasi -->
                                <td>
                                    <a href="{{ route('daerah-irigasi.show', $item->id) }}" class="text-primary text-decoration-none fw-semibold">
                                        {{ $item->nama_di }}
                                    </a>
                                </td>

                                <!-- Kabupaten & Kecamatan -->
                                <td>
                                    <div class="fw-normal">
                                        @if(is_array($item->kabupaten))
                                            {{ implode(', ', $item->kabupaten) }}
                                        @else
                                            {{ $item->kabupaten ?? '-' }}
                                        @endif
                                    </div>
                                    <div class="text-muted small">
                                        @if(is_array($item->kecamatan))
                                            {{ implode(', ', $item->kecamatan) }}
                                        @else
                                            {{ $item->kecamatan ?? '-' }}
                                        @endif
                                    </div>
                                </td>

                                <!-- Luas area -->
                                <td class="text-center">
                                    {{ $item->luas_baku_permen_14 !== null ? number_format($item->luas_baku_permen_14, 2, '.', ',') : '-' }}
                                </td>
                                <td class="text-center">
                                    {{ $item->luas_fungsional_irigasi_teknis !== null ? number_format($item->luas_fungsional_irigasi_teknis, 2, '.', ',') : '-' }}
                                </td>
                                <td class="text-center">
                                    {{ $item->luas_fungsional_irigasi_non_teknis !== null ? number_format($item->luas_fungsional_irigasi_non_teknis, 2, '.', ',') : '-' }}
                                </td>

                                <!-- IP (%) -->
                                <td class="text-center">
                                    {{ $item->ip ?? '-' }}
                                </td>

                                <!-- Nilai IKSI -->
                                <td class="text-center">
                                    {{ $item->iksi_terbaru !== null ? number_format($item->iksi_terbaru, 2, '.', ',') : '-' }}
                                </td>

                                <!-- Thn Dok. Perencanaan -->
                                <td class="text-center">
                                    {{ $item->tahun_dokumen_perencanaan ?? '-' }}
                                </td>

                                <!-- Kelengkapan Data + Progress Bar -->
                                <td>
                                    <x-admin.completeness :value="$item->kelengkapan_data" />
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $item->status_publikasi === 'publik' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($item->status_publikasi) }}
                                    </span>
                                </td>

                                <!-- Fitur Aksi (Lihat, Edit, Print, Sampah) -->
                                <td class="text-center">
                                    <form method="POST" action="{{ route('admin.publication-status.update', ['module' => 'daerah-irigasi', 'record' => $item->id]) }}" class="mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_publikasi" value="{{ $item->status_publikasi === 'publik' ? 'draft' : 'publik' }}">
                                        <button type="submit" class="btn btn-sm {{ $item->status_publikasi === 'publik' ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                            {{ $item->status_publikasi === 'publik' ? 'Sembunyikan' : 'Publikasikan' }}
                                        </button>
                                    </form>
                                    <x-admin.action-group
                                        :view-url="route('daerah-irigasi.show', $item->id)"
                                        :edit-url="route('daerah-irigasi.edit', $item->id)"
                                        :print-url="route('daerah-irigasi.print', $item->id)"
                                        :delete-url="route('daerah-irigasi.destroy', $item->id)"
                                        delete-confirm="Apakah Anda yakin ingin menghapus data ini?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-4 text-muted">Belum ada data daerah irigasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
    </x-admin.table-card>

    <div class="d-flex justify-content-end mt-3">
        {{ $daerahIrigasi->links() }}
    </div>
</div>
@endsection