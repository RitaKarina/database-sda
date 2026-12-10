<div class="row g-3">
    <div class="col-12">
        <label for="pemohon_data" class="form-label fw-semibold">Pemohon Data <span class="text-danger">*</span></label>
        <input
            type="text"
            name="pemohon_data"
            id="pemohon_data"
            value="{{ old('pemohon_data', $permintaanData?->pemohon_data) }}"
            class="form-control @error('pemohon_data') is-invalid @enderror"
            maxlength="255"
            required
        >
        @error('pemohon_data') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="permintaan_data" class="form-label fw-semibold">Permintaan Data <span class="text-danger">*</span></label>
        <textarea
            name="permintaan_data"
            id="permintaan_data"
            rows="4"
            class="form-control @error('permintaan_data') is-invalid @enderror"
            maxlength="10000"
            required
        >{{ old('permintaan_data', $permintaanData?->permintaan_data) }}</textarea>
        <div class="form-text">Jelaskan jenis data atau informasi yang diminta oleh pemohon.</div>
        @error('permintaan_data') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="data_diberikan" class="form-label fw-semibold">Data yang Diberikan <span class="text-secondary fw-normal">(opsional)</span></label>
        <textarea
            name="data_diberikan"
            id="data_diberikan"
            rows="4"
            class="form-control @error('data_diberikan') is-invalid @enderror"
            maxlength="10000"
        >{{ old('data_diberikan', $permintaanData?->data_diberikan) }}</textarea>
        <div class="form-text">Isi data yang telah diserahkan. Boleh kosong selama status masih baru atau diproses.</div>
        @error('data_diberikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="keterangan" class="form-label fw-semibold">Keterangan <span class="text-secondary fw-normal">(opsional)</span></label>
        <textarea name="keterangan" id="keterangan" rows="3" maxlength="10000"
            class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $permintaanData?->keterangan) }}</textarea>
        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="pengelola_data" class="form-label fw-semibold">Pengelola Data <span class="text-danger">*</span></label>
        <select
            name="pengelola_data"
            id="pengelola_data"
            class="form-select @error('pengelola_data') is-invalid @enderror"
            required
        >
            <option value="">Pilih pengelola data</option>
            @foreach ($users as $user)
                <option
                    value="{{ $user->name }}"
                    @selected(old('pengelola_data', $permintaanData?->pengelola_data ?? auth()->user()->name) === $user->name)
                >{{ $user->name }}</option>
            @endforeach
        </select>
        @error('pengelola_data') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input
            type="date"
            name="tanggal"
            id="tanggal"
            value="{{ old('tanggal', $permintaanData?->tanggal?->toDateString() ?? now()->toDateString()) }}"
            class="form-control @error('tanggal') is-invalid @enderror"
            required
        >
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="lampiran" class="form-label fw-semibold">Lampiran Surat Permohonan <span class="text-secondary fw-normal">(opsional)</span></label>
        @if ($permintaanData?->lampiran_path)
            <div class="small mb-2">
                Lampiran saat ini:
                <a href="{{ route('permintaan-data.download', $permintaanData) }}">{{ $permintaanData->lampiran_nama_asli }}</a>
                <span class="text-secondary">({{ number_format($permintaanData->lampiran_ukuran / 1024 / 1024, 2) }} MB)</span>
            </div>
        @endif
        <input
            type="file"
            name="lampiran"
            id="lampiran"
            class="form-control @error('lampiran') is-invalid @enderror"
            accept=".pdf,.xls,.xlsx,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
        >
        <div class="form-text">PDF, XLS, atau XLSX; ukuran maksimal 50 MB. Lampiran lama dipertahankan jika tidak memilih file baru.</div>
        <div id="lampiran-info" class="small mt-1" aria-live="polite"></div>
        <div id="lampiran-error" class="invalid-feedback d-block" aria-live="polite"></div>
        @error('lampiran') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="lampiran_data_diberikan" class="form-label fw-semibold">Data yang Diberikan <span class="text-secondary fw-normal">(file opsional)</span></label>
        @if ($permintaanData?->lampiran_data_diberikan_path)
            <div class="small mb-2">
                File saat ini:
                <a href="{{ route('permintaan-data.download', ['permintaanData' => $permintaanData, 'type' => 'data']) }}">{{ $permintaanData->lampiran_data_diberikan_nama_asli }}</a>
            </div>
        @endif
        <input type="file" name="lampiran_data_diberikan" id="lampiran_data_diberikan"
            class="form-control @error('lampiran_data_diberikan') is-invalid @enderror"
            accept=".pdf,.xls,.xlsx,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
        <div class="form-text">PDF, XLS, atau XLSX; ukuran maksimal 50 MB.</div>
        @error('lampiran_data_diberikan') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('permintaan-data-form');
        const lampiranInput = document.getElementById('lampiran');
        const lampiranInfo = document.getElementById('lampiran-info');
        const lampiranError = document.getElementById('lampiran-error');
        const maxFileSize = 50 * 1024 * 1024;
        const allowedExtensions = ['pdf', 'xls', 'xlsx'];
        const allowedMimeTypes = [
            'application/pdf',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ];

        lampiranInput.addEventListener('change', function () {
            lampiranInfo.textContent = '';
            lampiranError.textContent = '';
            lampiranInput.setCustomValidity('');

            const file = lampiranInput.files[0];
            if (!file) {
                return;
            }

            lampiranInfo.textContent = file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)';
            const extension = file.name.split('.').pop().toLowerCase();
            let errorMessage = '';

            if (file.size > maxFileSize) {
                errorMessage = 'Ukuran lampiran maksimal 50 MB.';
            } else if (!allowedExtensions.includes(extension) || !allowedMimeTypes.includes(file.type)) {
                errorMessage = 'Lampiran harus berupa file PDF, XLS, atau XLSX dengan format yang valid.';
            }

            if (errorMessage) {
                lampiranError.textContent = errorMessage;
                lampiranInput.setCustomValidity(errorMessage);
            }
        });

        form.addEventListener('submit', function (event) {
            if (!lampiranInput.checkValidity()) {
                event.preventDefault();
                lampiranInput.reportValidity();
            }
        });
    })();
</script>
