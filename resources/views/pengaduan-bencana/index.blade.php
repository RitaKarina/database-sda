@extends('layouts.app')

@section('title', 'Pengaduan Bencana')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pengaduan Bencana</h1>
            <p class="text-secondary mb-0">Daftar laporan yang dikirim melalui halaman publik.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pengaduan-bencana.index') }}" class="row g-2">
                <div class="col-md">
                    <label class="form-label fw-semibold" for="search">Cari pengaduan</label>
                    <input type="search" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau kontak">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" for="status">Filter status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\PengaduanBencana::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1" aria-hidden="true"></i>Filter</button>
                </div>
                <div class="col-auto">
                    <a href="{{ route('admin.pengaduan-bencana.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Pelapor</th>
                        <th>Wilayah</th>
                        <th>Waktu Kejadian</th>
                        <th>Waktu Pengaduan</th>
                        <th>Status</th>
                        <th>Pengamat</th>
                        <th>Keterangan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduanBencanas as $pengaduanBencana)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $pengaduanBencana->nama_pelapor }}</div>
                                <div class="small text-secondary">{{ $pengaduanBencana->kontak_pelapor }}</div>
                            </td>
                            <td>{{ $pengaduanBencana->kelurahan }}, {{ $pengaduanBencana->kecamatan }}</td>
                            <td>{{ $pengaduanBencana->waktu_kejadian->format('d/m/Y H:i') }}</td>
                            <td>{{ $pengaduanBencana->waktu_pengaduan->format('d/m/Y H:i') }}</td>
                            <td><span class="badge text-bg-{{ $pengaduanBencana->status === 'selesai' ? 'success' : ($pengaduanBencana->status === 'diproses' ? 'warning' : 'secondary') }}">{{ ucfirst($pengaduanBencana->status) }}</span></td>
                            <td>{{ $pengaduanBencana->nama_pengamat ?: '-' }}</td>
                            <td>
                                @php $lastTanggapan = $pengaduanBencana->tanggapans->first(); @endphp
                                {{ $lastTanggapan ? \Illuminate\Support\Str::limit($lastTanggapan->keterangan, 80) : '-' }}
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.pengaduan-bencana.show', ['pengaduanBencana' => $pengaduanBencana, ...request()->only(['search', 'status', 'page'])]) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    <form action="{{ route('admin.pengaduan-bencana.destroy', ['pengaduanBencana' => $pengaduanBencana, ...request()->only(['search', 'status', 'page'])]) }}" method="POST" class="d-inline" onsubmit="return confirm(@js('Hapus pengaduan #'.$pengaduanBencana->id.' dari '.$pengaduanBencana->nama_pelapor.'? Data dan seluruh foto aduan akan dihapus permanen.'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus pengaduan">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada pengaduan yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengaduanBencanas->hasPages())
            <div class="card-body border-top">{{ $pengaduanBencanas->links() }}</div>
        @endif
    </div>
@endsection
