@extends('layouts.app')

@section('title', 'Pengamat Kewenangan')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pengamat Kewenangan</h1>
            <p class="text-secondary mb-0">Daftar pengamat pengairan dan penetapan kecamatan yang ditangani.</p>
        </div>
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#pengamat-form">
            <i class="fas fa-plus me-1"></i>Tambah Pengamat
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="collapse mb-4" id="pengamat-form">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pengamat-pengairan.store') }}">
                    @csrf
                    @include('pengamat-pengairan.partials.form', ['pengamat' => null, 'kecamatanChoices' => $kecamatanChoices])
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" class="row g-2">
                        <div class="col-md">
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama wilayah atau pengamat">
                        </div>
                        <div class="col-md-4">
                            <select name="filter" class="form-select">
                                <option value="">Semua pengamat</option>
                                <option value="belum-terpetakan" @selected(request('filter') === 'belum-terpetakan')>Belum terpetakan</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-outline-primary">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <strong>Kecamatan belum punya pengamat</strong>
                    <div class="small mt-2">
                        {{ $kecamatansWithoutPengamat->take(10)->map(fn ($item) => $item->nama_kecamatan.', '.$item->kabupaten)->implode('; ') ?: 'Semua kecamatan sudah terpetakan.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Wilayah</th>
                        <th>Nama Pengamat</th>
                        <th>No. HP</th>
                        <th>Daerah Irigasi</th>
                        <th>Kecamatan Ditangani</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengamatPengairans as $pengamat)
                        <tr>
                            <td>
                                {{ $pengamat->nama_wilayah }}
                                @if ($pengamat->kecamatans->isEmpty())
                                    <span class="badge text-bg-warning text-dark ms-1">Belum terpetakan</span>
                                @endif
                            </td>
                            <td>{{ $pengamat->nama_pengamat }}</td>
                            <td>{{ $pengamat->no_hp ?: '-' }}</td>
                            <td>{{ $pengamat->daerah_irigasi ?: '-' }}</td>
                            <td>{{ $pengamat->kecamatans->map(fn ($item) => $item->kecamatan.', '.$item->kabupaten)->implode('; ') ?: '-' }}</td>
                            <td>
                                <span class="badge text-bg-{{ $pengamat->aktif ? 'success' : 'secondary' }}">{{ $pengamat->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#edit-pengamat-{{ $pengamat->id }}">Edit</button>
                                <form method="POST" action="{{ route('admin.pengamat-pengairan.destroy', $pengamat) }}" class="d-inline" onsubmit="return confirm('Hapus pengamat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="7" class="p-0 border-0">
                                <div class="collapse" id="edit-pengamat-{{ $pengamat->id }}">
                                    <div class="p-3 bg-light">
                                        <form method="POST" action="{{ route('admin.pengamat-pengairan.update', $pengamat) }}">
                                            @csrf
                                            @method('PUT')
                                            @include('pengamat-pengairan.partials.form', ['pengamat' => $pengamat, 'kecamatanChoices' => $kecamatanChoices])
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data pengamat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengamatPengairans->hasPages())
            <div class="card-body border-top">{{ $pengamatPengairans->links() }}</div>
        @endif
    </div>
</div>
@endsection
