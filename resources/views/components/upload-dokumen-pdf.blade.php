@props([
    'path' => null,
    'originalName' => null,
    'downloadUrl' => null,
    'previewUrl' => null,
])

@php
    $pdfDisk = Storage::disk('public');
    $pdfExists = $path && $pdfDisk->exists($path);
@endphp

<div class="mb-3" data-pdf-upload>
    <label for="dokumen_pdf" class="form-label fw-semibold">Dokumen PDF (maksimal 50 MB)</label>
    @if ($pdfExists)
        <div class="border rounded p-3 mb-2" data-current-pdf>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <i class="fas fa-file-pdf text-danger me-1"></i>
                    <strong>{{ $originalName ?: basename($path) }}</strong>
                    <span class="text-muted small">({{ number_format($pdfDisk->size($path) / 1024 / 1024, 2, ',', '.') }} MB)</span>
                </div>
                <div class="d-flex gap-2">
                    @if ($downloadUrl)
                        @if ($previewUrl)
                            <a class="btn btn-sm btn-outline-primary" href="{{ $previewUrl }}" target="_blank" rel="noopener">Lihat</a>
                        @endif
                        <a class="btn btn-sm btn-outline-secondary" href="{{ $downloadUrl }}">Unduh</a>
                    @else
                        <a class="btn btn-sm btn-outline-primary" href="{{ $pdfDisk->url($path) }}" target="_blank" rel="noopener">Lihat</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ $pdfDisk->url($path) }}" download="{{ $originalName ?: basename($path) }}">Unduh</a>
                    @endif
                </div>
            </div>
            <label class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="hapus_dokumen_pdf" value="1" data-delete-pdf>
                <span class="form-check-label">Hapus PDF saat ini</span>
            </label>
        </div>
    @endif
    <div class="small text-muted mb-2" data-selected-pdf hidden></div>
    <input type="file" name="dokumen_pdf" id="dokumen_pdf" class="form-control" accept=".pdf,application/pdf" data-pdf-input>
    <div class="form-text">Hanya PDF. Memilih file baru akan mengganti dokumen saat ini.</div>
    <div class="progress mt-3" data-pdf-progress hidden role="status" aria-live="polite">
        <div class="progress-bar progress-bar-striped progress-bar-animated w-100">Mengunggah dokumen, mohon tunggu...</div>
    </div>
</div>

@once
    <script>
        document.addEventListener('change', function (event) {
            if (event.target.matches('[data-pdf-input]')) {
                const component = event.target.closest('[data-pdf-upload]');
                const selected = component.querySelector('[data-selected-pdf]');
                selected.textContent = event.target.files.length
                    ? 'File yang dipilih: ' + event.target.files[0].name
                    : '';
                selected.hidden = !event.target.files.length;
            }

            if (event.target.matches('[data-delete-pdf]')) {
                const current = event.target.closest('[data-current-pdf]');
                current.classList.toggle('d-none', event.target.checked);
            }
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            const input = form.querySelector('[data-pdf-input]');
            if (!input || input.files.length === 0) {
                return;
            }

            const progress = form.querySelector('[data-pdf-progress]');
            if (progress) {
                progress.hidden = false;
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                }
            }
        });
    </script>
@endonce