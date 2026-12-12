@php
    $selectedKabupatenId = old('kabupaten_id', $bendungan?->kabupaten_id);
    $selectedKecamatan = old('kecamatan', $bendungan?->kecamatan);
    $selectedKabupaten = $kabupatens->firstWhere('id', $selectedKabupatenId);
    $legacyKecamatan = $bendungan && (int) $selectedKabupatenId === (int) $bendungan->kabupaten_id
        ? $bendungan->kecamatan
        : null;
    $legacyKabupatenName = $legacyKecamatan ? $bendungan->kabupaten?->nama_kabupaten : null;
    $rehabStart = old('waktu_rehab_mulai', optional($bendungan?->waktu_rehab_mulai)->format('Y-m-d'));
    $rehabEnd = old('waktu_rehab_selesai', optional($bendungan?->waktu_rehab_selesai)->format('Y-m-d'));
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-circle-info me-2"></i>Informasi Utama</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama_bendungan" class="form-label fw-semibold">Nama Bendungan <span class="text-danger">*</span></label>
                <input type="text" name="nama_bendungan" id="nama_bendungan" class="form-control" value="{{ old('nama_bendungan', $bendungan?->nama_bendungan) }}" maxlength="255" required>
                @error('nama_bendungan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="sungai" class="form-label fw-semibold">Nama Sungai / DAS</label>
                <input type="text" name="sungai" id="sungai" class="form-control" value="{{ old('sungai', $bendungan?->sungai) }}" maxlength="255">
                @error('sungai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="tahun_mulai_operasi" class="form-label fw-semibold">Tahun Mulai Operasi</label>
                <input type="number" name="tahun_mulai_operasi" id="tahun_mulai_operasi" class="form-control" min="1800" max="2035" value="{{ old('tahun_mulai_operasi', $bendungan?->tahun_mulai_operasi) }}">
                @error('tahun_mulai_operasi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                <select name="kondisi" id="kondisi" class="form-select" required>
                    @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $condition)
                        <option value="{{ $condition }}" {{ old('kondisi', $bendungan?->kondisi ?? 'Baik') === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                    @endforeach
                </select>
                @error('kondisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="status_fungsi" class="form-label fw-semibold">Status Fungsi <span class="text-danger">*</span></label>
                <select name="status_fungsi" id="status_fungsi" class="form-select" required>
                    @foreach (['Berfungsi', 'Tidak Berfungsi'] as $functionStatus)
                        <option value="{{ $functionStatus }}" {{ old('status_fungsi', $bendungan?->status_fungsi ?? 'Berfungsi') === $functionStatus ? 'selected' : '' }}>{{ $functionStatus }}</option>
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
        <div class="row g-3">
            <div class="col-md-4">
                <label for="kabupaten_id" class="form-label fw-semibold">Kabupaten / Kota <span class="text-danger">*</span></label>
                <select name="kabupaten_id" id="kabupaten_id" class="form-select" required>
                    <option value="">-- Pilih Kabupaten --</option>
                    @foreach ($kabupatens as $kabupaten)
                        <option value="{{ $kabupaten->id }}" data-kabupaten="{{ $kabupaten->nama_kabupaten }}" {{ (string) $selectedKabupatenId === (string) $kabupaten->id ? 'selected' : '' }}>
                            {{ $kabupaten->nama_kabupaten }}
                        </option>
                    @endforeach
                </select>
                @error('kabupaten_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="kecamatan" class="form-label fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                <select name="kecamatan" id="kecamatan" class="form-select" required data-selected="{{ $selectedKecamatan }}">
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
                @error('kecamatan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="desa" class="form-label fw-semibold">Desa / Kelurahan</label>
                <input type="text" name="desa" id="desa" class="form-control" value="{{ old('desa', $bendungan?->desa) }}" maxlength="255">
                @error('desa')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-screwdriver-wrench me-2"></i>Data Teknik</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="luas_dta_km2" class="form-label fw-semibold">DTA (km²)</label>
                <input type="number" step="0.01" min="0" name="luas_dta_km2" id="luas_dta_km2" class="form-control" value="{{ old('luas_dta_km2', $bendungan?->luas_dta_km2) }}">
                @error('luas_dta_km2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="luas_genangan_ha" class="form-label fw-semibold">Luas Genangan (Ha)</label>
                <input type="number" step="0.01" min="0" name="luas_genangan_ha" id="luas_genangan_ha" class="form-control" value="{{ old('luas_genangan_ha', $bendungan?->luas_genangan_ha) }}">
                @error('luas_genangan_ha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="kapasitas_tampung" class="form-label fw-semibold">Volume Tampungan (m³)</label>
                <input type="number" step="0.01" min="0" name="kapasitas_tampung" id="kapasitas_tampung" class="form-control" value="{{ old('kapasitas_tampung', $bendungan?->kapasitas_tampung) }}">
                @error('kapasitas_tampung')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="tinggi_bendungan" class="form-label fw-semibold">Tinggi Bendungan (m)</label>
                <input type="number" step="0.01" min="0" name="tinggi_bendungan" id="tinggi_bendungan" class="form-control" value="{{ old('tinggi_bendungan', $bendungan?->tinggi_bendungan) }}">
                @error('tinggi_bendungan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-bolt me-2"></i>Fungsi Bendungan</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="irigasi_ha" class="form-label fw-semibold">Irigasi (Ha)</label>
                <input type="number" step="0.01" min="0" name="irigasi_ha" id="irigasi_ha" class="form-control" value="{{ old('irigasi_ha', $bendungan?->irigasi_ha) }}">
                @error('irigasi_ha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="ternak_ekor" class="form-label fw-semibold">Ternak (ekor)</label>
                <input type="number" min="0" step="1" name="ternak_ekor" id="ternak_ekor" class="form-control" value="{{ old('ternak_ekor', $bendungan?->ternak_ekor) }}">
                @error('ternak_ekor')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="air_baku_kk" class="form-label fw-semibold">Air Baku (kk)</label>
                <input type="number" min="0" step="1" name="air_baku_kk" id="air_baku_kk" class="form-control" value="{{ old('air_baku_kk', $bendungan?->air_baku_kk) }}">
                @error('air_baku_kk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="air_baku_debit_l_dtk" class="form-label fw-semibold">Air Baku (l/dt)</label>
                <input type="number" step="0.01" min="0" name="air_baku_debit_l_dtk" id="air_baku_debit_l_dtk" class="form-control" value="{{ old('air_baku_debit_l_dtk', $bendungan?->air_baku_debit_l_dtk) }}">
                @error('air_baku_debit_l_dtk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="pltm_kw" class="form-label fw-semibold">PLTM (kW)</label>
                <input type="number" step="0.01" min="0" name="pltm_kw" id="pltm_kw" class="form-control" value="{{ old('pltm_kw', $bendungan?->pltm_kw) }}">
                @error('pltm_kw')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-calendar-check me-2"></i>Data Rehabilitasi</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="tahun_rehab" class="form-label fw-semibold">Tahun Rehab</label>
                <input type="number" min="1900" max="2035" name="tahun_rehab" id="tahun_rehab" class="form-control" value="{{ old('tahun_rehab', $bendungan?->tahun_rehab) }}">
                @error('tahun_rehab')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="waktu_rehab_mulai" class="form-label fw-semibold">Waktu Pelaksanaan Rehab - Mulai</label>
                <input type="date" name="waktu_rehab_mulai" id="waktu_rehab_mulai" class="form-control" value="{{ $rehabStart }}">
                @error('waktu_rehab_mulai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="waktu_rehab_selesai" class="form-label fw-semibold">Waktu Pelaksanaan Rehab - Selesai</label>
                <input type="date" name="waktu_rehab_selesai" id="waktu_rehab_selesai" class="form-control" value="{{ $rehabEnd }}">
                @error('waktu_rehab_selesai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-map-location-dot me-2"></i>Peta Lokasi Bendungan</h5>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="latitude" class="form-label fw-semibold">Latitude</label>
                <input type="text" name="latitude" id="latitude" class="form-control bg-light" value="{{ old('latitude', $bendungan?->latitude) }}" readonly>
                @error('latitude')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="longitude" class="form-label fw-semibold">Longitude</label>
                <input type="text" name="longitude" id="longitude" class="form-control bg-light" value="{{ old('longitude', $bendungan?->longitude) }}" readonly>
                @error('longitude')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
        <x-sda-map
            id="bendungan-map"
            lat="latitude"
            lng="longitude"
            county="#kabupaten_id"
            district="#kecamatan"
            village="#desa"
            category="bendungan"
        />
        <small class="text-muted">Klik peta untuk memilih atau memperbarui titik koordinat.</small>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-file-lines me-2"></i>Keterangan</h5>
        <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan</label>
        <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $bendungan?->keterangan) }}</textarea>
                @error('keterangan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-camera me-2"></i>Dokumentasi Foto</h5>
        <x-upload-foto :photo-path="$bendungan?->foto_path" id="foto-bendungan" />
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kabupatenSelect = document.getElementById('kabupaten_id');
        const kecamatanSelect = document.getElementById('kecamatan');
        const kecamatanByKabupaten = @json($kecamatanByKabupaten);
        const legacyKecamatan = @json($legacyKecamatan);
        const legacyKabupaten = @json($legacyKabupatenName);

        const updateKecamatanOptions = function (selectedKecamatan) {
            const selectedKabupaten = kabupatenSelect.selectedOptions[0]?.dataset.kabupaten || '';
            const kecamatanList = kecamatanByKabupaten[selectedKabupaten] || [];
            kecamatanSelect.replaceChildren(new Option('-- Pilih Kecamatan --', ''));

            kecamatanList.forEach(function (kecamatan) {
                kecamatanSelect.add(new Option(kecamatan, kecamatan, false, kecamatan === selectedKecamatan));
            });

            if (legacyKecamatan && legacyKabupaten === selectedKabupaten && !kecamatanList.includes(legacyKecamatan)) {
                kecamatanSelect.add(new Option(legacyKecamatan + ' (data lama)', legacyKecamatan, false, legacyKecamatan === selectedKecamatan));
            }
        };

        updateKecamatanOptions(kecamatanSelect.dataset.selected);
        kabupatenSelect.addEventListener('change', function () {
            updateKecamatanOptions('');
        });

    });
</script>
