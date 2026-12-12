@php
    $storedKabupaten = $embung && filled($embung->kabupaten)
        ? array_map('trim', explode(',', $embung->kabupaten))
        : [];
    $storedKecamatan = $embung && filled($embung->kecamatan)
        ? array_map('trim', explode(',', $embung->kecamatan))
        : [];
    $selectedKabupaten = old('kabupaten', $storedKabupaten);
    $selectedKecamatan = old('kecamatan', $storedKecamatan);
    if (! is_array($selectedKabupaten)) {
        $selectedKabupaten = [];
    }
    if (! is_array($selectedKecamatan)) {
        $selectedKecamatan = [];
    }
    $conditionOptions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    $functionOptions = ['Aktif', 'Tidak Aktif'];
    $selectedCondition = old('kondisi', $embung?->kondisi);
    $selectedFunction = old('status_fungsi', $embung?->status_fungsi);
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-circle-info me-2"></i>Informasi Utama</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama_embung" class="form-label fw-semibold">Nama Embung <span class="text-danger">*</span></label>
                <input type="text" name="nama_embung" id="nama_embung" class="form-control" value="{{ old('nama_embung', $embung?->nama_embung) }}" maxlength="255" required>
                @error('nama_embung')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="daerah_irigasi_id" class="form-label fw-semibold">Nama D.I</label>
                <select name="daerah_irigasi_id" id="daerah_irigasi_id" class="form-select">
                    <option value="">-- Pilih Daerah Irigasi --</option>
                    @foreach ($daerahIrigasis as $daerahIrigasi)
                        <option value="{{ $daerahIrigasi->id }}" {{ (string) old('daerah_irigasi_id', $embung?->daerah_irigasi_id) === (string) $daerahIrigasi->id ? 'selected' : '' }}>
                            {{ $daerahIrigasi->nama_di }}
                        </option>
                    @endforeach
                </select>
                @error('daerah_irigasi_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="tahun_perencanaan" class="form-label fw-semibold">Riwayat Perencanaan (Tahun)</label>
                <select name="tahun_perencanaan" id="tahun_perencanaan" class="form-select">
                    <option value="">-- Pilih Tahun --</option>
                    @for ($year = 2019; $year <= 2035; $year++)
                        <option value="{{ $year }}" {{ (string) old('tahun_perencanaan', $embung?->tahun_perencanaan) === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
                @error('tahun_perencanaan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="tipe_konstruksi" class="form-label fw-semibold">Tipe Konstruksi</label>
                <input type="text" name="tipe_konstruksi" id="tipe_konstruksi" class="form-control" value="{{ old('tipe_konstruksi', $embung?->tipe_konstruksi) }}" maxlength="255">
                @error('tipe_konstruksi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="sumber_air" class="form-label fw-semibold">Sumber Air</label>
                <input type="text" name="sumber_air" id="sumber_air" class="form-control" value="{{ old('sumber_air', $embung?->sumber_air) }}" maxlength="255">
                @error('sumber_air')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-ruler-combined me-2"></i>Data Teknis Embung</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="volume_tampungan" class="form-label fw-semibold">Volume Tampungan (m³)</label>
                <input type="number" step="0.01" min="0" name="volume_tampungan" id="volume_tampungan" class="form-control" value="{{ old('volume_tampungan', $embung?->volume_tampungan) }}">
                @error('volume_tampungan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="luas_layanan" class="form-label fw-semibold">Luas Layanan (Ha)</label>
                <input type="number" step="0.01" min="0" name="luas_layanan" id="luas_layanan" class="form-control" value="{{ old('luas_layanan', $embung?->luas_layanan) }}">
                @error('luas_layanan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="panjang_saluran_m" class="form-label fw-semibold">Panjang Saluran (m)</label>
                <input type="number" step="0.01" min="0" name="panjang_saluran_m" id="panjang_saluran_m" class="form-control" value="{{ old('panjang_saluran_m', $embung?->panjang_saluran_m) }}">
                @error('panjang_saluran_m')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="tahun_pembangunan" class="form-label fw-semibold">Tahun Pembangunan</label>
                <input type="number" min="0" name="tahun_pembangunan" id="tahun_pembangunan" class="form-control" value="{{ old('tahun_pembangunan', $embung?->tahun_pembangunan) }}">
                @error('tahun_pembangunan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="tahun_op_terakhir" class="form-label fw-semibold">Tahun OP Terakhir</label>
                <input type="number" min="0" name="tahun_op_terakhir" id="tahun_op_terakhir" class="form-control" value="{{ old('tahun_op_terakhir', $embung?->tahun_op_terakhir) }}">
                @error('tahun_op_terakhir')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="kondisi" class="form-label fw-semibold">Kondisi</label>
                <select name="kondisi" id="kondisi" class="form-select">
                    <option value="">-- Pilih Kondisi --</option>
                    @if ($selectedCondition && ! in_array($selectedCondition, $conditionOptions, true))
                        <option value="{{ $selectedCondition }}" selected>{{ $selectedCondition }}</option>
                    @endif
                    @foreach ($conditionOptions as $condition)
                        <option value="{{ $condition }}" {{ $selectedCondition === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                    @endforeach
                </select>
                @error('kondisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="status_fungsi" class="form-label fw-semibold">Status Fungsi</label>
                <select name="status_fungsi" id="status_fungsi" class="form-select">
                    <option value="">-- Pilih Status --</option>
                    @if ($selectedFunction && ! in_array($selectedFunction, $functionOptions, true))
                        <option value="{{ $selectedFunction }}" selected>{{ $selectedFunction }}</option>
                    @endif
                    @foreach ($functionOptions as $function)
                        <option value="{{ $function }}" {{ $selectedFunction === $function ? 'selected' : '' }}>{{ $function }}</option>
                    @endforeach
                </select>
                @error('status_fungsi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-location-dot me-2"></i>Wilayah Administrasi</h5>
        <label class="form-label fw-bold d-block">Kabupaten / Kota</label>
        <div class="row g-2 border rounded p-3 bg-light mb-3">
            @foreach ($wilayahNtb as $kabupatenName => $kecamatanList)
                @php $slugKabupaten = \Illuminate\Support\Str::slug($kabupatenName); @endphp
                <div class="col-md-3 col-6">
                    <div class="form-check">
                        <input class="form-check-input embung-kabupaten" type="checkbox" name="kabupaten[]" value="{{ $kabupatenName }}" id="kab_{{ $slugKabupaten }}" data-target="group_{{ $slugKabupaten }}" {{ in_array($kabupatenName, $selectedKabupaten, true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="kab_{{ $slugKabupaten }}">{{ $kabupatenName }}</label>
                    </div>
                </div>
            @endforeach
        </div>
        @foreach ($wilayahNtb as $kabupatenName => $kecamatanList)
            @php $slugKabupaten = \Illuminate\Support\Str::slug($kabupatenName); @endphp
            <div class="embung-kecamatan-group border rounded p-3 mb-3 bg-white {{ in_array($kabupatenName, $selectedKabupaten, true) ? '' : 'd-none' }}" id="group_{{ $slugKabupaten }}">
                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-2">Pilih Kecamatan di {{ $kabupatenName }}</h6>
                <div class="row g-2">
                    @foreach ($kecamatanList as $kecamatan)
                        @php $slugKecamatan = \Illuminate\Support\Str::slug($kecamatan); @endphp
                        <div class="col-md-3 col-6">
                            <div class="form-check">
                                <input class="form-check-input embung-kecamatan" type="checkbox" name="kecamatan[]" value="{{ $kecamatan }}" id="kec_{{ $slugKabupaten }}_{{ $slugKecamatan }}" data-kabupaten="{{ $kabupatenName }}" {{ in_array($kecamatan, $selectedKecamatan, true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="kec_{{ $slugKabupaten }}_{{ $slugKecamatan }}">{{ $kecamatan }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        <div class="row g-3">
            <div class="col-md-6">
                <label for="desa" class="form-label fw-semibold">Desa / Kelurahan</label>
                <input type="text" name="desa" id="desa" class="form-control" value="{{ old('desa', $embung?->desa) }}" maxlength="255">
                @error('desa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-map-location-dot me-2"></i>Peta Lokasi Embung</h5>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="latitude" class="form-label fw-semibold">Latitude</label>
                <input type="text" name="latitude" id="latitude" class="form-control bg-light" value="{{ old('latitude', $embung?->latitude) }}" readonly>
                @error('latitude')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="longitude" class="form-label fw-semibold">Longitude</label>
                <input type="text" name="longitude" id="longitude" class="form-control bg-light" value="{{ old('longitude', $embung?->longitude) }}" readonly>
                @error('longitude')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
        <x-sda-map
            id="embung-map"
            lat="latitude"
            lng="longitude"
            county=".embung-kabupaten"
            district=".embung-kecamatan"
            village="#desa"
            category="embung"
        />
        <small class="text-muted">Klik peta untuk memilih atau memperbarui koordinat lokasi.</small>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-file-lines me-2"></i>Keterangan</h5>
        <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan</label>
        <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $embung?->keterangan) }}</textarea>
                @error('keterangan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-camera me-2"></i>Dokumentasi Foto</h5>
        <x-upload-foto :photo-path="$embung?->foto_path" id="foto-embung" />
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.embung-kabupaten').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const group = document.getElementById(checkbox.dataset.target);
                if (!group) {
                    return;
                }

                group.classList.toggle('d-none', !checkbox.checked);
                if (!checkbox.checked) {
                    group.querySelectorAll('.embung-kecamatan').forEach(function (kecamatan) {
                        kecamatan.checked = false;
                    });
                }
            });
        });

    });
</script>
