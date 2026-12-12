@extends('layouts.app')

@section('title', 'Detail Permintaan Data')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('permintaan-data.index', request()->only(['search', 'status', 'page'])) }}" class="text-decoration-none small">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar
            </a>
            <h1 class="h3 fw-bold mt-2 mb-0">Permintaan Data #{{ $permintaanData->id }}</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('permintaan-data.edit', $permintaanData) }}" class="btn btn-outline-primary btn-sm">Edit</a>
            <span class="badge fs-6 text-bg-{{ $permintaanData->status === 'selesai' ? 'success' : ($permintaanData->status === 'diproses' ? 'warning' : 'secondary') }}">
                {{ ucfirst($permintaanData->status) }}
            </span>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold py-3">Informasi Permintaan</div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <tbody>
                            <tr><th class="ps-3" scope="row">No/Tiket</th><td>#{{ $permintaanData->id }}</td></tr>
                            <tr><th class="ps-3" scope="row">Pemohon Data</th><td>{{ $permintaanData->pemohon_data }}</td></tr>
                            <tr><th class="ps-3" scope="row">Tanggal</th><td>{{ $permintaanData->tanggal->format('d/m/Y') }}</td></tr>
                            <tr><th class="ps-3" scope="row">Permintaan Data</th><td class="text-break">{{ $permintaanData->permintaan_data ?: '-' }}</td></tr>
                            <tr><th class="ps-3" scope="row">Kebutuhan Data</th><td class="text-break">{{ $permintaanData->kebutuhan_data ?: '-' }}</td></tr>
                            <tr><th class="ps-3" scope="row">Data yang Diberikan</th><td class="text-break">{{ $permintaanData->data_diberikan ?: '-' }}</td></tr>
                            <tr><th class="ps-3" scope="row">Pengelola Data</th><td>{{ $permintaanData->pengelola_data ?: '-' }}</td></tr>
                            <tr>
                                <th class="ps-3" scope="row">Lampiran</th>
                                <td>
                                    @if ($permintaanData->lampiran_path)
                                        <div>{{ $permintaanData->lampiran_nama_asli }}</div>
                                        <div class="small text-secondary mb-2">{{ number_format($permintaanData->lampiran_ukuran / 1024 / 1024, 2) }} MB</div>
                                        <a href="{{ route('permintaan-data.download', $permintaanData) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-1" aria-hidden="true"></i>Unduh Lampiran
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold py-3">Perbarui Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan-data.update-status', $permintaanData) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="data_diberikan" value="{{ $permintaanData->data_diberikan }}">
                        <label for="status" class="form-label">Status permintaan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\PermintaanData::STATUSES as $status)
                                <option value="{{ $status }}" @selected(old('status', $permintaanData->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <button type="submit" class="btn btn-primary w-100 mt-3">Simpan Status</button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('permintaan-data.destroy', ['permintaanData' => $permintaanData, ...request()->only(['search', 'status', 'page'])]) }}"
                        class="mt-3"
                        onsubmit="return confirm(@js('Hapus permintaan data #'.$permintaanData->id.' dari '.$permintaanData->pemohon_data.'? Data dan lampiran akan dihapus permanen.'))"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus permintaan data">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
