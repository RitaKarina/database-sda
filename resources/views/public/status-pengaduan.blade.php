@extends('layouts.public')

@section('title', 'Status Pengaduan Bencana')

@section('content')
    <main class="container py-5">
        <div class="text-center mb-4">
            <h1 class="h2 fw-bold">Status Pengaduan Bencana</h1>
            <p class="text-secondary">Pantau status tanpa menampilkan data pribadi pelapor.</p>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('public.status-pengaduan.check') }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-9">
                        <label for="nomor_tiket" class="form-label fw-semibold">Cek Status Tiket</label>
                        <input type="text" name="nomor_tiket" id="nomor_tiket" class="form-control"
                            value="{{ old('nomor_tiket') }}" placeholder="Masukkan nomor tiket" inputmode="numeric" required>
                        @error('nomor_tiket') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Cek Status</button>
                    </div>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('public.status-pengaduan') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <label for="status" class="visually-hidden">Filter status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\PengaduanBencana::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No Tiket</th>
                            <th>Tanggal Pengaduan</th>
                            <th>Kabupaten/Kecamatan/Desa</th>
                            <th>Status</th>
                            <th>Progres</th>
                            <th>Keterangan/Tindak Lanjut Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengaduans as $pengaduan)
                            @php $last = $pengaduan->tanggapans->first(); @endphp
                            <tr>
                                <td><a href="{{ route('public.status-pengaduan.show', $pengaduan) }}">#{{ $pengaduan->id }}</a></td>
                                <td>{{ $pengaduan->waktu_pengaduan->format('d/m/Y') }}</td>
                                <td>{{ $pengaduan->kabupaten }} / {{ $pengaduan->kecamatan }} / {{ $pengaduan->kelurahan }}</td>
                                <td><span class="badge text-bg-secondary">{{ ucfirst($pengaduan->status) }}</span></td>
                                <td>
                                    @if ($last?->progres_persen !== null)
                                        <div class="progress" style="height: 8px"><div class="progress-bar" style="width: {{ $last->progres_persen }}%"></div></div>
                                        <div class="small">{{ $last->progres_persen }}%</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit(trim(($last?->keterangan ?? '').' '.($last?->tindak_lanjut ?? '')), 120) ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pengaduan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($pengaduans->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $pengaduans->links() }}</div>
        @endif
    </main>
@endsection
