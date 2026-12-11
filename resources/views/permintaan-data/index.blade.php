@extends('layouts.app')

@section('title', 'Permintaan Data')

@section('content')
<div class="container-fluid py-4">
    <x-admin.page-header
        title="Permintaan Data"
        description="Daftar permintaan data beserta pemohon, kebutuhan, dan status tindak lanjut."
        :add-url="route('permintaan-data.create')"
        add-label="Tambah Data"
    />

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <x-admin.table-card class="mb-4">
        <x-slot:header>
            <form method="GET" action="{{ route('permintaan-data.index') }}" class="row g-2 align-items-center">
                <div class="col-md">
                    <label class="form-label fw-semibold" for="search">Cari permintaan data</label>
                    <input type="search" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Cari pemohon, permintaan, kebutuhan, atau pengelola data">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="status">Filter status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\PermintaanData::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" for="tahun">Filter tahun</label>
                    <input type="number" name="tahun" id="tahun" value="{{ request('tahun') }}" class="form-control" placeholder="Tahun">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1" aria-hidden="true"></i>Filter
                    </button>
                </div>
                <div class="col-auto">
                    <a href="{{ route('permintaan-data.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
                <div class="col-auto">
                    <a href="{{ route('permintaan-data.export', request()->only(['tahun', 'status', 'search'])) }}" class="btn btn-outline-success">
                        Export Excel
                    </a>
                </div>
            </form>
        </x-slot:header>

        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No/Tiket</th>
                    <th>Pemohon</th>
                    <th>Permintaan Data</th>
                    <th>Kebutuhan Data</th>
                    <th>Pengelola Data</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($permintaanDatas as $permintaanData)
                    <tr>
                        <td class="ps-3 fw-semibold">#{{ $permintaanData->id }}</td>
                        <td>{{ $permintaanData->pemohon_data }}</td>
                        <td>{{ $permintaanData->permintaan_data ? \Illuminate\Support\Str::limit($permintaanData->permintaan_data, 70) : '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($permintaanData->kebutuhan_data, 90) }}</td>
                        <td>{{ $permintaanData->pengelola_data ?: '-' }}</td>
                        <td>{{ $permintaanData->tanggal->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $permintaanData->status === 'selesai' ? 'success' : ($permintaanData->status === 'diproses' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($permintaanData->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('permintaan-data.show', ['permintaanData' => $permintaanData, ...request()->only(['search', 'status', 'page'])]) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                <a href="{{ route('permintaan-data.edit', $permintaanData) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form
                                    action="{{ route('permintaan-data.destroy', ['permintaanData' => $permintaanData, ...request()->only(['search', 'status', 'page'])]) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm(@js('Hapus permintaan data #'.$permintaanData->id.' dari '.$permintaanData->pemohon_data.'? Data dan lampiran akan dihapus permanen.'))"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus permintaan data">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-5">Belum ada permintaan data yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.table-card>

    @if ($permintaanDatas->hasPages())
        <div class="d-flex justify-content-center">{{ $permintaanDatas->links() }}</div>
    @endif
</div>
@endsection
