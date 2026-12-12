@extends('layouts.app')

@section('title', 'Data Perencanaan')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header
        title="Data Perencanaan"
        description="Daftar usulan perencanaan beserta tahun, sumber dana, dan dokumen pendukung."
        :add-url="route('perencanaan.create')"
        add-label="Tambah Data"
    />

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form action="{{ route('perencanaan.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <label for="perencanaan-search" class="form-label fw-semibold">Cari usulan kegiatan</label>
                <input type="text" name="search" id="perencanaan-search" class="form-control" placeholder="Cari usulan kegiatan / sumber dana..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label for="perencanaan-tahun" class="form-label fw-semibold">Filter Tahun</label>
                <input type="number" name="tahun" id="perencanaan-tahun" class="form-control" placeholder="Filter Tahun" value="{{ request('tahun') }}">
            </div>
            <div class="col-md-3">
                <label for="perencanaan-sumber-dana" class="form-label fw-semibold">Filter sumber dana</label>
                <select name="sumber_dana" id="perencanaan-sumber-dana" class="form-select" aria-label="Filter sumber dana">
                    <option value="">Semua Sumber Dana</option>
                    @foreach (\App\Models\Perencanaan::SUMBER_DANA_OPTIONS as $sumberDana)
                        <option value="{{ $sumberDana }}" @selected(request('sumber_dana') === $sumberDana)>{{ $sumberDana }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1" aria-hidden="true"></i> Cari</button>
                <a href="{{ route('perencanaan.index') }}" class="btn btn-outline-secondary" title="Reset" aria-label="Reset"><i class="fas fa-undo" aria-hidden="true"></i><span class="ms-1">Reset</span></a>
            </div>
        </form>
    </div>
</div>

<x-admin.table-card>
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="bg-light align-middle">
                    <tr>
                        <th>No</th>
                        <th>Usulan Kegiatan</th>
                        <th>Sumber Dana</th>
                        <th>Tahun</th>
                        <th>Status DED</th>
                        <th>Status RC</th>
                        <th>Dokumen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perencanaans as $index => $item)
                    <tr>
                        <td>{{ $perencanaans->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('perencanaan.show', $item) }}" class="text-primary text-decoration-none fw-semibold">
                                {{ $item->usulan_kegiatan }}
                            </a>
                        </td>
                        <td><span class="badge bg-secondary">{{ $item->sumber_dana ?: '-' }}</span></td>
                        <td>{{ $item->tahun_perencanaan ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $item->status_ded == 'Ada' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $item->status_ded ?: '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $item->status_rc == 'Ada' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $item->status_rc ?: '-' }}
                            </span>
                        </td>
                        <td>
                            @if ($item->dokumen_pdf_path || $item->dokumen_ded_path || $item->dokumen_rc_path)
                                <div class="d-inline-flex flex-wrap justify-content-center gap-1">
                                    @if ($item->dokumen_pdf_path)
                                        <a href="{{ route('perencanaan.download', ['perencanaan' => $item, 'type' => 'pdf']) }}" class="btn btn-sm btn-outline-secondary" title="{{ $item->dokumen_pdf_nama_asli }}">PDF</a>
                                    @endif
                                    @if ($item->dokumen_ded_path)
                                        <a href="{{ route('perencanaan.download', ['perencanaan' => $item, 'type' => 'ded']) }}" class="btn btn-sm btn-outline-primary" title="{{ $item->dokumen_ded_nama }}">DED</a>
                                    @endif
                                    @if ($item->dokumen_rc_path)
                                        <a href="{{ route('perencanaan.download', ['perencanaan' => $item, 'type' => 'rc']) }}" class="btn btn-sm btn-outline-primary" title="{{ $item->dokumen_rc_nama }}">RC</a>
                                    @endif
                                </div>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <x-admin.action-group
                                :view-url="route('perencanaan.show', $item)"
                                :edit-url="route('perencanaan.edit', $item)"
                                :print-url="route('perencanaan.print', $item)"
                                :delete-url="route('perencanaan.destroy', $item)"
                            />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data perencanaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
</x-admin.table-card>

<div class="d-flex justify-content-end mt-3">
    {{ $perencanaans->withQueryString()->links() }}
</div>
</div>
@endsection