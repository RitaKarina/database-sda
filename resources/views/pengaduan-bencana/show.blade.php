@extends('layouts.app')

@section('title', 'Detail Pengaduan Bencana')

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', (string) $pengaduanBencana->kontak_pelapor);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        } elseif (str_starts_with($waNumber, '8')) {
            $waNumber = '62'.$waNumber;
        }
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.pengaduan-bencana.index') }}" class="text-decoration-none small">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar
            </a>
            <h1 class="h3 fw-bold mt-2 mb-0">Detail Pengaduan #{{ $pengaduanBencana->id }}</h1>
        </div>
        <span class="badge fs-6 text-bg-{{ $pengaduanBencana->status === 'selesai' ? 'success' : ($pengaduanBencana->status === 'diproses' ? 'warning' : 'secondary') }}">{{ ucfirst($pengaduanBencana->status) }}</span>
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
                <div class="card-header bg-white fw-semibold py-3">Informasi Pengaduan</div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <tbody>
                            <tr><th class="ps-3" scope="row">Nama Pelapor</th><td>{{ $pengaduanBencana->nama_pelapor }}</td></tr>
                            <tr><th class="ps-3" scope="row">Kontak Pelapor</th><td>{{ $pengaduanBencana->kontak_pelapor }}</td></tr>
                            <tr><th class="ps-3" scope="row">Kabupaten</th><td>{{ $pengaduanBencana->kabupaten }}</td></tr>
                            <tr><th class="ps-3" scope="row">Kecamatan</th><td>{{ $pengaduanBencana->kecamatan }}</td></tr>
                            <tr><th class="ps-3" scope="row">Kelurahan/Desa</th><td>{{ $pengaduanBencana->kelurahan }}</td></tr>
                            <tr><th class="ps-3" scope="row">Nama Objek / Daerah Irigasi</th><td>{{ $pengaduanBencana->nama_objek ?: '-' }}</td></tr>
                            <tr><th class="ps-3" scope="row">Koordinat Lokasi</th><td>
                                @if ($pengaduanBencana->latitude !== null && $pengaduanBencana->longitude !== null)
                                    <a href="https://www.google.com/maps?q={{ $pengaduanBencana->latitude }},{{ $pengaduanBencana->longitude }}" target="_blank" rel="noopener noreferrer">
                                        {{ $pengaduanBencana->latitude }}, {{ $pengaduanBencana->longitude }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td></tr>
                            <tr><th class="ps-3" scope="row">Waktu Kejadian</th><td>{{ $pengaduanBencana->waktu_kejadian->format('d/m/Y H:i') }}</td></tr>
                            <tr><th class="ps-3" scope="row">Waktu Pengaduan</th><td>{{ $pengaduanBencana->waktu_pengaduan->format('d/m/Y H:i') }}</td></tr>
                            <tr><th class="ps-3" scope="row">Laporan Kerusakan</th><td class="text-break">{{ $pengaduanBencana->laporan_kerusakan }}</td></tr>
                            <tr><th class="ps-3" scope="row">Pengamat Kewenangan</th><td>
                                {{ $pengaduanBencana->nama_pengamat ?: '-' }}
                                @if ($pengaduanBencana->no_hp_pengamat)
                                    <div class="small">{{ $pengaduanBencana->no_hp_pengamat }}</div>
                                    @php
                                        $pengamatWa = preg_replace('/[^0-9]/', '', (string) $pengaduanBencana->no_hp_pengamat);
                                        if (str_starts_with($pengamatWa, '0')) {
                                            $pengamatWa = '62'.substr($pengamatWa, 1);
                                        } elseif (str_starts_with($pengamatWa, '8')) {
                                            $pengamatWa = '62'.$pengamatWa;
                                        }
                                    @endphp
                                @endif
                            </td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold py-3">Foto Aduan</div>
                <div class="card-body">
                    @if ($pengaduanBencana->fotos->isEmpty())
                        <p class="text-secondary mb-0">Tidak ada foto yang dilampirkan.</p>
                    @else
                        <div class="row g-3">
                            @foreach ($pengaduanBencana->fotos as $foto)
                                <div class="col-sm-6 col-md-4">
                                    <a href="{{ asset('storage/'.$foto->path) }}" target="_blank" rel="noopener noreferrer" class="d-block text-decoration-none">
                                        <img src="{{ asset('storage/'.$foto->path) }}" alt="Foto aduan {{ $foto->nama_asli }}" class="img-fluid rounded border w-100" style="height: 180px; object-fit: cover;">
                                        <span class="d-block small text-truncate mt-2">{{ $foto->nama_asli }}</span>
                                        <span class="d-block small text-secondary">{{ number_format($foto->ukuran / 1024 / 1024, 2) }} MB</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold py-3">Riwayat Tanggapan</div>
                <div class="card-body">
                    @forelse ($pengaduanBencana->tanggapans as $tanggapan)
                        <div class="border-start border-3 border-primary ps-3 mb-3">
                            <div class="d-flex justify-content-between gap-2">
                                <strong>{{ ucfirst($tanggapan->status) }}</strong>
                                <small class="text-secondary">{{ $tanggapan->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="mt-1">{{ $tanggapan->keterangan }}</div>
                            @if ($tanggapan->tindak_lanjut)
                                <div class="small mt-1"><strong>Tindak lanjut:</strong> {{ $tanggapan->tindak_lanjut }}</div>
                            @endif
                            @if ($tanggapan->penjelasan_progres)
                                <div class="small mt-1"><strong>Penjelasan progres:</strong> {{ $tanggapan->penjelasan_progres }}</div>
                            @endif
                            @if ($tanggapan->progres_persen !== null)
                                <div class="progress mt-2" style="height: 8px" role="progressbar" aria-label="Progres {{ $tanggapan->progres_persen }} persen" aria-valuenow="{{ $tanggapan->progres_persen }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: {{ $tanggapan->progres_persen }}%"></div>
                                </div>
                                <div class="small text-secondary">{{ $tanggapan->progres_persen }}%</div>
                            @endif
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Belum ada tanggapan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold py-3">Tambah Tanggapan</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pengaduan-bencana.tanggapan', $pengaduanBencana) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggapan_status" class="form-label">Status</label>
                            <select name="status" id="tanggapan_status" class="form-select" required onchange="if (this.value === 'selesai') { const p = document.getElementById('progres_persen'); p.value = 100; p.nextElementSibling.value = '100%'; }">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $pengaduanBencana->status) === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="4" class="form-control" required>{{ old('keterangan') }}</textarea>
                            <div class="form-text">Keterangan akan terlihat oleh publik, jangan menulis data pribadi.</div>
                        </div>
                        <div class="mb-3">
                            <label for="penjelasan_progres" class="form-label">Penjelasan Progres</label>
                            <textarea name="penjelasan_progres" id="penjelasan_progres" rows="3" class="form-control">{{ old('penjelasan_progres') }}</textarea>
                            <div class="form-text">Respons dan penjelasan progres akan terlihat oleh publik, jangan menulis data pribadi.</div>
                        </div>
                        <div class="mb-3">
                            <label for="progres_persen" class="form-label">Progres (%)</label>
                            <input type="range" name="progres_persen" id="progres_persen" min="0" max="100" value="{{ old('progres_persen', $pengaduanBencana->tanggapans->first()?->progres_persen ?? 0) }}" class="form-range" oninput="this.nextElementSibling.value=this.value">
                            <output class="small text-secondary" for="progres_persen">{{ old('progres_persen', $pengaduanBencana->tanggapans->first()?->progres_persen ?? 0) }}%</output>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="konfirmasi_undur_progress" value="1" id="konfirmasi_undur_progress" class="form-check-input">
                            <label for="konfirmasi_undur_progress" class="form-check-label">Konfirmasi jika progres diturunkan</label>
                        </div>
                        <div class="mb-3">
                            <label for="tindak_lanjut" class="form-label">Tindak lanjut</label>
                            <textarea name="tindak_lanjut" id="tindak_lanjut" rows="3" class="form-control">{{ old('tindak_lanjut') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Tanggapan</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold py-3">Perbarui Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pengaduan-bencana.update-status', $pengaduanBencana) }}">
                        @csrf
                        @method('PATCH')
                        <label for="status" class="form-label">Status pengaduan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $pengaduanBencana->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <button type="submit" class="btn btn-primary w-100 mt-3">Simpan Status</button>
                    </form>
                    @if ($waNumber !== '')
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 mt-3">
                            <i class="fab fa-whatsapp me-1" aria-hidden="true"></i>Hubungi via WhatsApp
                        </a>
                    @endif
                    @if (! empty($pengamatWa))
                        <a href="https://wa.me/{{ $pengamatWa }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 mt-2">
                            <i class="fab fa-whatsapp me-1" aria-hidden="true"></i>Hubungi Pengamat via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('admin.pengaduan-bencana.print', $pengaduanBencana) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fas fa-print me-1" aria-hidden="true"></i>Cetak Data
                    </a>
                    <form
                        method="POST"
                        action="{{ route('admin.pengaduan-bencana.destroy', ['pengaduanBencana' => $pengaduanBencana, ...request()->only(['search', 'status', 'page'])]) }}"
                        class="mt-3"
                        onsubmit="return confirm(@js('Hapus pengaduan #'.$pengaduanBencana->id.' dari '.$pengaduanBencana->nama_pelapor.'? Data dan seluruh foto aduan akan dihapus permanen.'))"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus pengaduan">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
