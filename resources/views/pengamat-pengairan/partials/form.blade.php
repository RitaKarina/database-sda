@php
    $pengamatFieldId = $pengamat?->id ? 'edit-'.$pengamat->id : 'baru';
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="nama_wilayah_{{ $pengamatFieldId }}">Nama Wilayah</label>
        <input type="text" name="nama_wilayah" id="nama_wilayah_{{ $pengamatFieldId }}" class="form-control @error('nama_wilayah') is-invalid @enderror" value="{{ old('nama_wilayah', $pengamat?->nama_wilayah) }}" maxlength="255" required>
        @error('nama_wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="nama_pengamat_{{ $pengamatFieldId }}">Nama Pengamat</label>
        <input type="text" name="nama_pengamat" id="nama_pengamat_{{ $pengamatFieldId }}" class="form-control @error('nama_pengamat') is-invalid @enderror" value="{{ old('nama_pengamat', $pengamat?->nama_pengamat) }}" maxlength="255" required>
        @error('nama_pengamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="no_hp_{{ $pengamatFieldId }}">No. HP</label>
        <input type="text" name="no_hp" id="no_hp_{{ $pengamatFieldId }}" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $pengamat?->no_hp) }}" maxlength="30">
        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="daerah_irigasi_{{ $pengamatFieldId }}">Daerah Irigasi</label>
        <input type="text" name="daerah_irigasi" id="daerah_irigasi_{{ $pengamatFieldId }}" class="form-control" value="{{ old('daerah_irigasi', $pengamat?->daerah_irigasi) }}">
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
