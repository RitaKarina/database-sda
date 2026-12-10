@props([
    'photoPath' => null,
    'id' => 'foto',
    'maxSizeMb' => 5,
])

<div class="mb-3" data-photo-upload>
    <label for="{{ $id }}" class="form-label fw-semibold">Foto (JPG/JPEG, maksimal {{ $maxSizeMb }} MB)</label>
    @if ($photoPath)
        <div class="mb-2" data-current-photo>
            <img src="{{ Storage::disk('public')->url($photoPath) }}" alt="Foto tersimpan" class="img-thumbnail d-block mb-2" style="max-height: 180px">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" data-delete-photo>
                <span class="form-check-label">Hapus foto saat ini</span>
            </label>
        </div>
    @endif
    <img alt="Pratinjau foto yang dipilih" class="img-thumbnail d-none mb-2" style="max-height: 180px" data-photo-preview>
    <input type="file" name="foto" id="{{ $id }}" class="form-control" accept=".jpg,.jpeg,image/jpeg" data-photo-input data-max-size-mb="{{ $maxSizeMb }}">
    <div class="form-text">Pilih satu file JPG atau JPEG. Foto baru akan mengganti foto saat ini.</div>
    <div class="form-text text-danger d-none" data-photo-error aria-live="polite"></div>
</div>

@once
    <script>
        document.addEventListener('change', function (event) {
            if (event.target.matches('[data-photo-input]')) {
                const component = event.target.closest('[data-photo-upload]');
                const preview = component.querySelector('[data-photo-preview]');
                const current = component.querySelector('[data-current-photo]');
                const error = component.querySelector('[data-photo-error]');
                let file = event.target.files[0];

                if (file && file.size > Number(event.target.dataset.maxSizeMb) * 1024 * 1024) {
                    error.textContent = `Ukuran foto maksimal ${event.target.dataset.maxSizeMb} MB.`;
                    error.classList.remove('d-none');
                    event.target.value = '';
                    file = null;
                } else {
                    error.textContent = '';
                    error.classList.add('d-none');
                }

                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('d-none');
                    if (current) {
                        current.classList.add('d-none');
                    }
                } else {
                    preview.removeAttribute('src');
                    preview.classList.add('d-none');
                    if (current) {
                        current.classList.remove('d-none');
                    }
                }
            }

            if (event.target.matches('[data-delete-photo]')) {
                const current = event.target.closest('[data-current-photo]');
                current.classList.toggle('d-none', event.target.checked);
            }
        });
    </script>
@endonce