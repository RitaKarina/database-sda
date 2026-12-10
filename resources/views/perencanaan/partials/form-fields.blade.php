<x-admin.form-section title="Informasi Utama" icon="info-circle-fill">
<div class="row g-3">
    <div class="col-md-8">
        <label for="usulan_kegiatan" class="form-label fw-semibold">Usulan Kegiatan</label>
        <input type="text" name="usulan_kegiatan" id="usulan_kegiatan" class="form-control" value="{{ old('usulan_kegiatan', $perencanaan?->usulan_kegiatan) }}" maxlength="255" required>
    </div>
    <div class="col-md-4">
        <label for="sumber_dana" class="form-label fw-semibold">Sumber Dana</label>
        <select name="sumber_dana" id="sumber_dana" class="form-select">
            <option value="">-- Belum ditentukan --</option>
            @foreach (\App\Models\Perencanaan::SUMBER_DANA_OPTIONS as $sumberDana)
                <option value="{{ $sumberDana }}" @selected(old('sumber_dana', $perencanaan?->sumber_dana) === $sumberDana)>{{ $sumberDana }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="tahun_perencanaan" class="form-label fw-semibold">Tahun Perencanaan</label>
        <input type="number" name="tahun_perencanaan" id="tahun_perencanaan" class="form-control" value="{{ old('tahun_perencanaan', $perencanaan?->tahun_perencanaan ?? date('Y')) }}" required>
    </div>
    <div class="col-md-4">
        <label for="status_ded" class="form-label fw-semibold">Status DED</label>
        <select name="status_ded" id="status_ded" class="form-select" required>
            @foreach (['Ada', 'Belum Ada', 'Proses Penyusunan'] as $status)
                <option value="{{ $status }}" {{ old('status_ded', $perencanaan?->status_ded ?? 'Belum Ada') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="status_rc" class="form-label fw-semibold">Status RC (Readiness Criteria)</label>
        <select name="status_rc" id="status_rc" class="form-select" required>
            @foreach (['Ada', 'Belum Ada'] as $status)
                <option value="{{ $status }}" {{ old('status_rc', $perencanaan?->status_rc ?? 'Belum Ada') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
</div>
</x-admin.form-section>

<x-admin.form-section title="Dokumen" icon="file-earmark-pdf">
    <div class="row g-3">
        @foreach ([
            'ded' => ['path' => 'dokumen_ded_path', 'name' => 'dokumen_ded_nama', 'label' => 'Dokumen DED'],
            'rc' => ['path' => 'dokumen_rc_path', 'name' => 'dokumen_rc_nama', 'label' => 'Dokumen RC'],
        ] as $type => $document)
            <div class="col-md-6">
                <label for="dokumen_{{ $type }}" class="form-label fw-semibold">{{ $document['label'] }} <span class="text-secondary fw-normal">(opsional)</span></label>
                @if ($perencanaan?->{$document['path']})
                    <div class="small mb-2">
                        File saat ini: {{ $perencanaan->{$document['name']} ?: basename($perencanaan->{$document['path']}) }}
                        @if (Storage::disk('public')->exists($perencanaan->{$document['path']}))
                            <a href="{{ route('perencanaan.download', ['perencanaan' => $perencanaan, 'type' => $type]) }}" class="ms-1">Unduh</a>
                        @endif
                    </div>
                @endif
                <input
                    type="file"
                    name="dokumen_{{ $type }}"
                    id="dokumen_{{ $type }}"
                    class="form-control @error('dokumen_'.$type) is-invalid @enderror"
                    accept=".pdf,application/pdf"
                >
                <div class="form-text">PDF, maksimal 50 MB. Memilih file baru akan mengganti dokumen ini.</div>
                @error('dokumen_'.$type) <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endforeach
    </div>
</x-admin.form-section>
