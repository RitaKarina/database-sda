@php
    $storedKabupaten = $subKegiatan?->kabupaten_names ?? [];
    if ($storedKabupaten === []) {
        $legacyKabupaten = $subKegiatan?->kabupaten?->nama_kabupaten;
        $storedKabupaten = filled($legacyKabupaten) ? [$legacyKabupaten] : [];
    }
    $selectedKabupaten = old('kabupaten', $storedKabupaten);
    $selectedKecamatan = old('kecamatan', $subKegiatan?->kecamatan_names ?? []);
    if (! is_array($selectedKabupaten)) {
        $selectedKabupaten = [];
    }
    if (! is_array($selectedKecamatan)) {
        $selectedKecamatan = [];
    }
@endphp

<x-admin.form-section title="Informasi Utama" icon="info-circle-fill">
        <div class="row g-3">
            <div class="col-md-8">
                <label for="nama_sub_kegiatan" class="form-label fw-semibold">Nama Paket Pekerjaan <span class="text-danger">*</span></label>
                <input type="text" name="nama_sub_kegiatan" id="nama_sub_kegiatan" class="form-control" value="{{ old('nama_sub_kegiatan', $subKegiatan?->nama_sub_kegiatan) }}" maxlength="255" required>
            </div>
            <div class="col-md-4">
                <label for="tahun_anggaran" class="form-label fw-semibold">Tahun Anggaran <span class="text-danger">*</span></label>
                <input type="number" name="tahun_anggaran" id="tahun_anggaran" class="form-control" value="{{ old('tahun_anggaran', $subKegiatan?->tahun_anggaran ?? date('Y')) }}" required>
            </div>
        </div>
</x-admin.form-section>

<x-admin.form-section title="Wilayah Administrasi" icon="geo-alt-fill">
        <label class="form-label fw-bold d-block">Kabupaten / Kota</label>
        <div class="row g-2 border rounded p-3 bg-light mb-3">
            @foreach ($wilayahNtb as $namaKabupaten => $kecamatanList)
                @php $slugKabupaten = \Illuminate\Support\Str::slug($namaKabupaten); @endphp
                <div class="col-md-3 col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="kabupaten[]" value="{{ $namaKabupaten }}" id="kab_{{ $slugKabupaten }}" data-kabupaten-checkbox data-target="group_{{ $slugKabupaten }}" {{ in_array($namaKabupaten, $selectedKabupaten, true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="kab_{{ $slugKabupaten }}">{{ $namaKabupaten }}</label>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="container-kecamatan">
            @foreach ($wilayahNtb as $namaKabupaten => $kecamatanList)
                @php $slugKabupaten = \Illuminate\Support\Str::slug($namaKabupaten); @endphp
                <div class="border rounded p-3 mb-3 bg-white {{ in_array($namaKabupaten, $selectedKabupaten, true) ? '' : 'd-none' }}" id="group_{{ $slugKabupaten }}">
                    <h6 class="fw-bold text-secondary border-bottom pb-2 mb-2"><i class="bi bi-map me-1"></i>Pilih Kecamatan di {{ $namaKabupaten }}</h6>
                    <div class="row g-2">
                        @foreach ($kecamatanList as $namaKecamatan)
                            @php $slugKecamatan = \Illuminate\Support\Str::slug($namaKecamatan); @endphp
                            <div class="col-md-3 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="kecamatan[]" value="{{ $namaKecamatan }}" id="kec_{{ $slugKabupaten }}_{{ $slugKecamatan }}" {{ in_array($namaKecamatan, $selectedKecamatan, true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="kec_{{ $slugKabupaten }}_{{ $slugKecamatan }}">{{ $namaKecamatan }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
</x-admin.form-section>

<x-admin.form-section title="Informasi Anggaran dan Pelaksanaan" icon="cash-stack">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="pagu_anggaran" class="form-label fw-semibold">Pagu Anggaran (Rp) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="pagu_anggaran" id="pagu_anggaran" class="form-control" value="{{ old('pagu_anggaran', $subKegiatan?->pagu_anggaran) }}" required>
            </div>
            <div class="col-md-6">
                <label for="nilai_kontrak" class="form-label fw-semibold">Nilai Kontrak (Rp) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="nilai_kontrak" id="nilai_kontrak" class="form-control" value="{{ old('nilai_kontrak', $subKegiatan?->nilai_kontrak) }}" required>
            </div>
            <div class="col-md-6">
                <label for="status_pekerjaan" class="form-label fw-semibold">Status Pekerjaan <span class="text-danger">*</span></label>
                <select name="status_pekerjaan" id="status_pekerjaan" class="form-select" required>
                    @foreach (['Selesai', 'Sedang Berjalan', 'Terkontrak'] as $status)
                        <option value="{{ $status }}" {{ old('status_pekerjaan', $subKegiatan?->status_pekerjaan ?? 'Selesai') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="kontraktor" class="form-label fw-semibold">Kontraktor / Pelaksana</label>
                <input type="text" name="kontraktor" id="kontraktor" class="form-control" value="{{ old('kontraktor', $subKegiatan?->kontraktor) }}" maxlength="255">
            </div>
        </div>
</x-admin.form-section>

<x-admin.form-section title="Dokumentasi" icon="image">
        <x-upload-foto :photo-path="$subKegiatan?->foto_path" id="foto-sub-kegiatan" :max-size-mb="10" />
</x-admin.form-section>

<script>
    document.addEventListener('change', function (event) {
        if (!event.target.matches('[data-kabupaten-checkbox]')) {
            return;
        }

        const group = document.getElementById(event.target.dataset.target);
        group.classList.toggle('d-none', !event.target.checked);
        if (!event.target.checked) {
            group.querySelectorAll('input[name="kecamatan[]"]').forEach((checkbox) => {
                checkbox.checked = false;
            });
        }
    });
</script>
