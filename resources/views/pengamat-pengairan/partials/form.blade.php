<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Wilayah</label>
        <input type="text" name="nama_wilayah" class="form-control" value="{{ old('nama_wilayah', $pengamat?->nama_wilayah) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Pengamat</label>
        <input type="text" name="nama_pengamat" class="form-control" value="{{ old('nama_pengamat', $pengamat?->nama_pengamat) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">No. HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pengamat?->no_hp) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Daerah Irigasi</label>
        <input type="text" name="daerah_irigasi" class="form-control" value="{{ old('daerah_irigasi', $pengamat?->daerah_irigasi) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Kecamatan yang Ditangani</label>
        <div class="border rounded p-3" style="max-height: 220px; overflow-y: auto">
            @foreach ($kecamatanChoices as $kabupaten => $kecamatans)
                <div class="fw-semibold small text-secondary mt-2">{{ $kabupaten }}</div>
                <div class="row g-2">
                    @foreach ($kecamatans as $kecamatan)
                        @php $value = $kabupaten.'|'.$kecamatan->nama_kecamatan; @endphp
                        <div class="col-md-4">
                            <label class="form-check">
                                <input type="checkbox" name="kecamatans[]" value="{{ $value }}" class="form-check-input"
                                    @checked(in_array($value, old('kecamatans', $pengamat ? $pengamat->kecamatans->map(fn ($item) => $item->kabupaten.'|'.$item->kecamatan)->all() : []), true))>
                                <span class="form-check-label">{{ $kecamatan->nama_kecamatan }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-12">
        <label class="form-check">
            <input type="checkbox" name="aktif" value="1" class="form-check-input"
                @checked(old('aktif', $pengamat ? $pengamat->aktif : true))>
            <span class="form-check-label">Aktif</span>
        </label>
    </div>
</div>
