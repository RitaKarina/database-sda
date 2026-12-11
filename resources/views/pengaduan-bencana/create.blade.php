@extends('layouts.public')

@section('title', 'Form Pengaduan Bencana')

@section('navigation')
    <a href="{{ route('pengaduan-bencana.create') }}" class="pengaduan-nav-link" aria-current="page">
        <i class="fa-solid fa-triangle-exclamation me-1" aria-hidden="true"></i>Pengaduan Bencana
    </a>
@endsection


@section('content')
    <div class="pengaduan-page">
        <section class="container pengaduan-shell py-4 py-lg-5">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb pengaduan-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaduan Bencana</li>
                </ol>
            </nav>

            <header class="pengaduan-hero">
                <div class="pengaduan-hero-title">
                    <span class="pengaduan-warning-icon" aria-hidden="true">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>
                    <div>
                        <h1 class="pengaduan-title">Form Pengaduan Bencana</h1>
                        <p class="pengaduan-subtitle">Laporkan kerusakan akibat bencana. Laporan Anda akan ditindaklanjuti oleh petugas.</p>
                    </div>
                </div>
                <aside class="pengaduan-emergency-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <span>Gunakan formulir ini untuk laporan non-darurat. Untuk keadaan darurat, hubungi layanan darurat setempat.</span>
                </aside>
            </header>

            @if (session('success'))
                <section class="pengaduan-success-card" aria-labelledby="pengaduan-success-title" role="status">
                    <span class="pengaduan-success-icon" aria-hidden="true">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <h2 class="pengaduan-success-title" id="pengaduan-success-title">Pengaduan Berhasil Dikirim</h2>
                    <p class="text-secondary mb-0">{{ session('success') }}</p>

                    <p class="pengaduan-ticket-label">Nomor tiket pengaduan Anda</p>
                    <div class="pengaduan-ticket-number" id="pengaduan-ticket-number">
                        @if (session('ticket'))
                            {{ session('ticket') }}
                        @else
                            —
                        @endif
                    </div>
                    <p class="pengaduan-ticket-note">Simpan nomor tiket ini sebagai bukti pengaduan Anda.</p>
                    <p class="pengaduan-ticket-note">Pantau status pengaduan Anda di halaman <a href="{{ route('public.status-pengaduan') }}">Status Pengaduan</a>.</p>
                    <button type="button" class="pengaduan-copy-button pengaduan-no-print" id="pengaduan-copy-ticket">
                        <i class="fa-regular fa-copy me-1" aria-hidden="true"></i>Salin Nomor Tiket
                    </button>
                    <div class="pengaduan-copy-status" id="pengaduan-copy-status" aria-live="polite"></div>

                    <div class="pengaduan-success-actions pengaduan-no-print">
                        <a href="{{ route('public.home') }}" class="pengaduan-cancel-button">
                            <i class="fa-solid fa-house me-2" aria-hidden="true"></i>Kembali ke Beranda
                        </a>
                        <a href="{{ route('pengaduan-bencana.create') }}" class="pengaduan-new-link">
                            <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Buat Pengaduan Baru
                        </a>
                        <a href="{{ session('print_url') }}" target="_blank" rel="noopener" class="pengaduan-submit-button pengaduan-print-button" id="pengaduan-print">
                            <i class="fa-solid fa-print me-2" aria-hidden="true"></i>Cetak Data
                        </a>
                    </div>
                </section>
            @else
                <div class="pengaduan-form-card">
                    <form method="POST" action="{{ route('pengaduan-bencana.store') }}" enctype="multipart/form-data" id="pengaduan-bencana-form">
                        @csrf
                        <div class="alert alert-light border small">Pantau status pengaduan Anda di halaman <a href="{{ route('public.status-pengaduan') }}">Status Pengaduan</a>.</div>

                        <div class="position-absolute" style="left: -10000px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        @php
                            $isPhotoUploadError = static fn (string $field): bool => $field === 'upload'
                                || $field === 'foto'
                                || str_starts_with($field, 'foto.');
                            $photoErrorMessages = collect($errors->getMessages())
                                ->filter(fn ($messages, $field) => $isPhotoUploadError($field))
                                ->flatten()
                                ->unique()
                                ->values();
                            $summaryErrors = collect($errors->getMessages())
                                ->reject(fn ($messages, $field) => $isPhotoUploadError($field))
                                ->flatten()
                                ->unique()
                                ->values();
                            $hasPhotoErrors = $photoErrorMessages->isNotEmpty()
                                || $errors->has('foto')
                                || $errors->has('upload')
                                || collect(array_keys($errors->getMessages()))
                                    ->contains(fn (string $field): bool => str_starts_with($field, 'foto.'));
                            $postMaxBytes = ini_parse_quantity(ini_get('post_max_size'));
                            $maxTotalPhotoBytes = $postMaxBytes > 0
                                ? max(0, $postMaxBytes - 1024 * 1024)
                                : 5 * 40 * 1024 * 1024;
                        @endphp

                        @if ($summaryErrors->isNotEmpty())
                            <div class="alert pengaduan-validation-summary" id="pengaduan-validation-summary" role="alert" aria-labelledby="pengaduan-error-title" tabindex="-1">
                                <h2 class="h6 fw-bold mb-2" id="pengaduan-error-title">Periksa kembali data yang dikirim</h2>
                                <ul class="mb-0 ps-3">
                                    @foreach ($summaryErrors as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <section class="pengaduan-section" aria-labelledby="pengaduan-section-reporter">
                            <div class="pengaduan-section-heading">
                                <span class="pengaduan-section-number" aria-hidden="true">1</span>
                                <h2 class="pengaduan-section-title" id="pengaduan-section-reporter">Data Pelapor</h2>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_pelapor" class="form-label pengaduan-field-label">Nama Pelapor <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <input type="text" name="nama_pelapor" id="nama_pelapor" value="{{ old('nama_pelapor') }}" class="form-control @error('nama_pelapor') is-invalid @enderror" maxlength="255" required aria-invalid="{{ $errors->has('nama_pelapor') ? 'true' : 'false' }}" @error('nama_pelapor') aria-describedby="nama_pelapor-error" @enderror>
                                    @error('nama_pelapor') <div class="pengaduan-error" id="nama_pelapor-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12" id="pengamat-kewenangan-card" hidden>
                                    <div class="alert alert-light border mb-0">
                                        <strong class="d-block mb-2"><i class="fa-solid fa-user-shield me-1"></i>Pengamat Kewenangan</strong>
                                        <div id="pengamat-kewenangan-content" class="small"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="kontak_pelapor" class="form-label pengaduan-field-label">Kontak Pelapor <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <div class="pengaduan-input-with-icon">
                                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                        <input type="tel" name="kontak_pelapor" id="kontak_pelapor" value="{{ old('kontak_pelapor') }}" class="form-control @error('kontak_pelapor') is-invalid @enderror" placeholder="081234567890" maxlength="20" required aria-describedby="kontak-pelapor-help @error('kontak_pelapor') kontak_pelapor-error @enderror" aria-invalid="{{ $errors->has('kontak_pelapor') ? 'true' : 'false' }}">
                                    </div>
                                    <div class="pengaduan-helper" id="kontak-pelapor-help">Nomor WhatsApp/telepon aktif</div>
                                    @error('kontak_pelapor') <div class="pengaduan-error" id="kontak_pelapor-error">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </section>

                        <section class="pengaduan-section" aria-labelledby="pengaduan-section-location">
                            <div class="pengaduan-section-heading">
                                <span class="pengaduan-section-number" aria-hidden="true">2</span>
                                <h2 class="pengaduan-section-title" id="pengaduan-section-location">Lokasi Kejadian</h2>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="kabupaten" class="form-label pengaduan-field-label">Kabupaten <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <select name="kabupaten" id="kabupaten" class="form-select @error('kabupaten') is-invalid @enderror" required aria-invalid="{{ $errors->has('kabupaten') ? 'true' : 'false' }}" @error('kabupaten') aria-describedby="kabupaten-error" @enderror>
                                        <option value="">Pilih Kabupaten</option>
                                        @foreach ($kabupatens as $kabupaten)
                                            <option value="{{ $kabupaten }}" @selected(old('kabupaten') === $kabupaten)>{{ $kabupaten }}</option>
                                        @endforeach
                                    </select>
                                    @error('kabupaten') <div class="pengaduan-error" id="kabupaten-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kecamatan" class="form-label pengaduan-field-label">Kecamatan <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <select name="kecamatan" id="kecamatan" class="form-select @error('kecamatan') is-invalid @enderror" data-selected="{{ old('kecamatan') }}" required aria-invalid="{{ $errors->has('kecamatan') ? 'true' : 'false' }}" @error('kecamatan') aria-describedby="kecamatan-error" @enderror>
                                        <option value="">Pilih Kecamatan</option>
                                        @foreach ($kecamatanByKabupaten[old('kabupaten')] ?? [] as $kecamatan)
                                            <option value="{{ $kecamatan }}" @selected(old('kecamatan') === $kecamatan)>{{ $kecamatan }}</option>
                                        @endforeach
                                    </select>
                                    @error('kecamatan') <div class="pengaduan-error" id="kecamatan-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kelurahan" class="form-label pengaduan-field-label">Kelurahan/Desa <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <input type="text" name="kelurahan" id="kelurahan" value="{{ old('kelurahan') }}" class="form-control @error('kelurahan') is-invalid @enderror" maxlength="255" required aria-invalid="{{ $errors->has('kelurahan') ? 'true' : 'false' }}" @error('kelurahan') aria-describedby="kelurahan-error" @enderror>
                                    @error('kelurahan') <div class="pengaduan-error" id="kelurahan-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_objek" class="form-label pengaduan-field-label">Nama Objek / Daerah Irigasi <span class="text-secondary">(jika tahu)</span></label>
                                    <input type="text" name="nama_objek" id="nama_objek" value="{{ old('nama_objek') }}" class="form-control" maxlength="255">
                                </div>
                                <div class="col-md-3">
                                    <label for="latitude" class="form-label pengaduan-field-label">Latitude</label>
                                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" class="form-control" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label for="longitude" class="form-label pengaduan-field-label">Longitude</label>
                                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" class="form-control" readonly>
                                </div>
                                <div class="col-12">
                                    <button type="button" id="gunakan-lokasi" class="btn btn-outline-primary">
                                        <i class="fa-solid fa-location-crosshairs me-1" aria-hidden="true"></i>Gunakan lokasi saya
                                    </button>
                                </div>
                            </div>
                        </section>

                        <section class="pengaduan-section" aria-labelledby="pengaduan-section-detail">
                            <div class="pengaduan-section-heading">
                                <span class="pengaduan-section-number" aria-hidden="true">3</span>
                                <h2 class="pengaduan-section-title" id="pengaduan-section-detail">Detail Kejadian</h2>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="waktu_kejadian" class="form-label pengaduan-field-label">Waktu Kejadian <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <input type="datetime-local" name="waktu_kejadian" id="waktu_kejadian" value="{{ old('waktu_kejadian') }}" max="{{ now()->format('Y-m-d\TH:i') }}" class="form-control @error('waktu_kejadian') is-invalid @enderror" required aria-invalid="{{ $errors->has('waktu_kejadian') ? 'true' : 'false' }}" @error('waktu_kejadian') aria-describedby="waktu_kejadian-error" @enderror>
                                    @error('waktu_kejadian') <div class="pengaduan-error" id="waktu_kejadian-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="waktu_pengaduan" class="form-label pengaduan-field-label">Waktu Pengaduan</label>
                                    <input type="text" id="waktu_pengaduan" value="{{ now()->format('d/m/Y H:i') }}" class="form-control" readonly aria-describedby="waktu-pengaduan-help">
                                    <div class="pengaduan-helper" id="waktu-pengaduan-help">Terisi otomatis saat laporan dikirim.</div>
                                </div>
                                <div class="col-12">
                                    <label for="laporan_kerusakan" class="form-label pengaduan-field-label">Laporan Kerusakan <span class="pengaduan-required" aria-label="wajib">*</span></label>
                                    <textarea name="laporan_kerusakan" id="laporan_kerusakan" rows="5" class="form-control @error('laporan_kerusakan') is-invalid @enderror" maxlength="10000" required aria-describedby="laporan-kerusakan-help @error('laporan_kerusakan') laporan_kerusakan-error @enderror" aria-invalid="{{ $errors->has('laporan_kerusakan') ? 'true' : 'false' }}">{{ old('laporan_kerusakan') }}</textarea>
                                    <div class="pengaduan-helper" id="laporan-kerusakan-help">Jelaskan jenis kerusakan, lokasi, dan dampaknya</div>
                                    @error('laporan_kerusakan') <div class="pengaduan-error" id="laporan_kerusakan-error">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </section>

                        <section class="pengaduan-section" aria-labelledby="pengaduan-section-photos">
                            <div class="pengaduan-section-heading">
                                <span class="pengaduan-section-number" aria-hidden="true">4</span>
                                <h2 class="pengaduan-section-title" id="pengaduan-section-photos">Foto Bukti Bencana <span class="pengaduan-required" aria-label="wajib">*</span></h2>
                            </div>
                            <label class="pengaduan-dropzone{{ $hasPhotoErrors ? ' is-invalid' : '' }}" id="pengaduan-dropzone" for="foto">
                                <span>
                                    <i class="fa-solid fa-cloud-arrow-up pengaduan-dropzone-icon" aria-hidden="true"></i>
                                    <span class="pengaduan-dropzone-title">Seret foto ke sini atau klik untuk memilih</span>
                                    <span class="pengaduan-dropzone-hint">Format JPG/PNG, maksimal 40 MB per foto, bisa lebih dari satu foto</span>
                                </span>
                                <input type="file" name="foto[]" id="foto" class="pengaduan-file-input @error('foto') is-invalid @enderror" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple aria-describedby="foto-help foto-error" aria-invalid="{{ $hasPhotoErrors ? 'true' : 'false' }}">
                            </label>
                            <div class="pengaduan-helper" id="foto-help">Wajib unggah minimal 1 foto. Format JPG/PNG, maksimal 40 MB per foto, bisa lebih dari satu foto.</div>
                            @if (session()->has('_old_input') && ! $hasPhotoErrors)
                                <div class="pengaduan-helper" role="status">Foto yang dipilih tidak dapat dipulihkan setelah halaman dimuat ulang. Silakan pilih ulang foto bukti bencana.</div>
                            @endif
                            <div id="foto-error" class="pengaduan-error" aria-live="assertive" role="alert">
                                @foreach ($photoErrorMessages as $message)
                                    <div>{{ $message }}</div>
                                @endforeach
                            </div>
                            <div id="foto-preview" class="pengaduan-photo-grid" aria-live="polite" aria-relevant="additions removals"></div>
                        </section>

                        <div class="pengaduan-actions">
                            <button type="submit" class="btn pengaduan-submit-button w-100" id="pengaduan-submit">
                                <span class="pengaduan-submit-label">
                                    <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Kirim Pengaduan
                                </span>
                                <span class="spinner-border spinner-border-sm d-none" id="pengaduan-submit-spinner" aria-hidden="true"></span>
                            </button>
                            <a href="{{ route('public.home') }}" class="pengaduan-cancel-button w-100 mt-2">
                                <i class="fa-solid fa-arrow-left me-2" aria-hidden="true"></i>Batal/Kembali ke Beranda
                            </a>
                            <p class="pengaduan-privacy">Data Anda hanya digunakan untuk keperluan penanganan pengaduan.</p>
                        </div>
                    </form>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kabupatenSelect = document.getElementById('kabupaten');
            const kecamatanSelect = document.getElementById('kecamatan');

            if (kabupatenSelect && kecamatanSelect) {
                const kecamatanByKabupaten = @json($kecamatanByKabupaten);
                const selectedKecamatan = kecamatanSelect.dataset.selected;

                function updateKecamatanOptions(selectedValue) {
                    kecamatanSelect.replaceChildren(new Option('Pilih Kecamatan', ''));

                    (kecamatanByKabupaten[kabupatenSelect.value] || []).forEach(function (kecamatan) {
                        kecamatanSelect.add(new Option(kecamatan, kecamatan, false, kecamatan === selectedValue));
                    });
                }

                kabupatenSelect.addEventListener('change', function () {
                    updateKecamatanOptions('');
                    loadPengamat();
                });

                updateKecamatanOptions(selectedKecamatan);

                const pengamatCard = document.getElementById('pengamat-kewenangan-card');
                const pengamatContent = document.getElementById('pengamat-kewenangan-content');

                async function loadPengamat() {
                    if (!pengamatCard || !pengamatContent) return;
                    pengamatCard.hidden = true;
                    pengamatContent.replaceChildren();

                    if (!kabupatenSelect.value || !kecamatanSelect.value) return;

                    try {
                        const params = new URLSearchParams({
                            kabupaten: kabupatenSelect.value,
                            kecamatan: kecamatanSelect.value,
                        });
                        const response = await fetch(`{{ route('api.pengamat-pengairan') }}?${params}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (!response.ok) throw new Error('Gagal memuat pengamat');
                        const data = await response.json();
                        if (!Array.isArray(data.pengamat) || data.pengamat.length === 0) {
                            pengamatContent.textContent = 'Pengaduan Anda akan diteruskan oleh petugas';
                        } else {
                            data.pengamat.forEach(function (item) {
                                const row = document.createElement('div');
                                row.className = 'mb-2';
                                const name = document.createElement('strong');
                                name.textContent = item.nama_pengamat || '-';
                                const details = document.createElement('div');
                                details.textContent = `Wilayah pengamatan: ${item.nama_wilayah || '-'} | Daerah Irigasi: ${item.daerah_irigasi || '-'}`;
                                if (item.no_hp) {
                                    details.textContent += ` | No. HP: ${item.no_hp}`;
                                }
                                row.appendChild(name);
                                row.appendChild(details);
                                pengamatContent.appendChild(row);
                            });
                        }
                        pengamatCard.hidden = false;
                    } catch {
                        pengamatCard.hidden = false;
                        pengamatContent.textContent = 'Pengaduan Anda akan diteruskan oleh petugas';
                    }
                }

                kecamatanSelect.addEventListener('change', loadPengamat);
                loadPengamat();
            }

            const form = document.getElementById('pengaduan-bencana-form');

            if (form) {
                const photoInput = document.getElementById('foto');
                const photoError = document.getElementById('foto-error');
                const photoDropzone = document.getElementById('pengaduan-dropzone');
                const preview = document.getElementById('foto-preview');
                const submitButton = document.getElementById('pengaduan-submit');
                const submitSpinner = document.getElementById('pengaduan-submit-spinner');
                const submitLabel = form.querySelector('.pengaduan-submit-label');
                const maxPhotoBytes = 40 * 1024 * 1024;
                const maxTotalPhotoBytes = {{ $maxTotalPhotoBytes }};
                const allowedExtensions = ['jpg', 'jpeg', 'png'];
                const allowedMimeTypes = ['image/jpeg', 'image/png'];
                const previewUrls = new Set();

                function revokePreviewUrls() {
                    previewUrls.forEach(function (url) {
                        URL.revokeObjectURL(url);
                    });
                    previewUrls.clear();
                }

                function formatFileSize(bytes) {
                    if (bytes < 1024 * 1024) {
                        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
                    }

                    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                }

                function validatePhotos(files) {
                    if (files.length > 5) {
                        return 'Maksimal 5 foto dapat dipilih.';
                    }

                    let totalBytes = 0;

                    for (const file of files) {
                        const extension = file.name.split('.').pop().toLowerCase();

                        if (!allowedExtensions.includes(extension) || !allowedMimeTypes.includes(file.type)) {
                            return 'Setiap file harus berupa gambar JPG, JPEG, atau PNG.';
                        }

                        if (file.size > maxPhotoBytes) {
                            return 'Ukuran setiap foto maksimal 40 MB.';
                        }

                        totalBytes += file.size;
                    }

                    if (totalBytes > maxTotalPhotoBytes) {
                        return 'Total ukuran foto melebihi batas server. Kurangi jumlah atau ukuran foto.';
                    }

                    return '';
                }

                function renderPhotos(files) {
                    revokePreviewUrls();
                    preview.replaceChildren();

                    files.forEach(function (file, index) {
                        const card = document.createElement('article');
                        card.className = 'pengaduan-photo-card';

                        const thumbnail = document.createElement('div');
                        thumbnail.className = 'pengaduan-photo-thumb';
                        const extension = file.name.split('.').pop().toLowerCase();

                        if (allowedExtensions.includes(extension) && allowedMimeTypes.includes(file.type)) {
                            const image = document.createElement('img');
                            const objectUrl = URL.createObjectURL(file);
                            previewUrls.add(objectUrl);
                            image.src = objectUrl;
                            image.alt = 'Pratinjau ' + file.name;
                            thumbnail.append(image);
                        } else {
                            const icon = document.createElement('i');
                            icon.className = 'fa-regular fa-file-image';
                            icon.setAttribute('aria-hidden', 'true');
                            thumbnail.append(icon);
                        }

                        const details = document.createElement('div');
                        details.className = 'd-flex align-items-center justify-content-between gap-2';

                        const meta = document.createElement('div');
                        meta.className = 'pengaduan-photo-meta flex-grow-1';

                        const name = document.createElement('div');
                        name.className = 'pengaduan-photo-name';
                        name.textContent = file.name;
                        name.title = file.name;

                        const size = document.createElement('div');
                        size.className = 'pengaduan-photo-size';
                        size.textContent = formatFileSize(file.size);
                        meta.append(name, size);

                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.className = 'pengaduan-photo-remove';
                        removeButton.setAttribute('aria-label', 'Hapus foto ' + file.name);
                        removeButton.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
                        removeButton.addEventListener('click', function () {
                            const remainingFiles = Array.from(photoInput.files).filter(function (_, fileIndex) {
                                return fileIndex !== index;
                            });
                            setPhotoFiles(remainingFiles);
                        });

                        details.append(meta, removeButton);
                        card.append(thumbnail, details);
                        preview.append(card);
                    });
                }

                function setPhotoFiles(files) {
                    const transfer = new DataTransfer();
                    files.forEach(function (file) {
                        transfer.items.add(file);
                    });
                    photoInput.files = transfer.files;
                    updatePhotoState(Array.from(photoInput.files));
                }

                function updatePhotoState(files) {
                    const errorMessage = validatePhotos(files);
                    photoError.textContent = errorMessage;
                    photoInput.setCustomValidity(errorMessage);
                    photoInput.setAttribute('aria-invalid', errorMessage ? 'true' : 'false');
                    photoDropzone.classList.toggle('is-invalid', Boolean(errorMessage));
                    renderPhotos(files);
                }

                function showRequiredPhotoError() {
                    const errorMessage = 'Foto bukti bencana wajib diunggah';
                    photoError.textContent = errorMessage;
                    photoInput.setCustomValidity(errorMessage);
                    photoInput.setAttribute('aria-invalid', 'true');
                    photoDropzone.classList.add('is-invalid');
                    photoDropzone.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    photoInput.focus({ preventScroll: true });
                }

                photoInput.addEventListener('change', function () {
                    updatePhotoState(Array.from(photoInput.files));
                });

                ['dragenter', 'dragover'].forEach(function (eventName) {
                    photoDropzone.addEventListener(eventName, function (event) {
                        event.preventDefault();
                        photoDropzone.classList.add('is-dragging');
                    });
                });

                ['dragleave', 'dragend'].forEach(function (eventName) {
                    photoDropzone.addEventListener(eventName, function () {
                        photoDropzone.classList.remove('is-dragging');
                    });
                });

                photoDropzone.addEventListener('drop', function (event) {
                    event.preventDefault();
                    photoDropzone.classList.remove('is-dragging');
                    const droppedFiles = Array.from(event.dataTransfer.files);
                    setPhotoFiles(Array.from(photoInput.files).concat(droppedFiles));
                });

                submitButton.addEventListener('click', function (event) {
                    if (photoInput.files.length === 0) {
                        event.preventDefault();
                        showRequiredPhotoError();
                    }
                });

                form.addEventListener('submit', function (event) {
                    if (photoInput.files.length === 0) {
                        event.preventDefault();
                        showRequiredPhotoError();
                        return;
                    }

                    if (!photoInput.checkValidity()) {
                        event.preventDefault();
                        photoInput.reportValidity();
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-busy', 'true');
                    submitSpinner.classList.remove('d-none');
                    submitLabel.innerHTML = '<i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Mengirim...';
                });

                window.addEventListener('beforeunload', revokePreviewUrls, { once: true });
            }

            const copyButton = document.getElementById('pengaduan-copy-ticket');
            const printButton = document.getElementById('pengaduan-print');

            if (copyButton) {
                copyButton.addEventListener('click', async function () {
                    const ticket = document.getElementById('pengaduan-ticket-number').textContent.trim();
                    const status = document.getElementById('pengaduan-copy-status');

                    try {
                        await navigator.clipboard.writeText(ticket);
                        status.textContent = 'Nomor tiket berhasil disalin.';
                    } catch {
                        status.textContent = 'Nomor tiket tidak dapat disalin. Silakan salin secara manual.';
                    }
                });
            }

            if (printButton) {
                printButton.setAttribute('aria-label', 'Cetak laporan pengaduan');
            }

            const locationButton = document.getElementById('gunakan-lokasi');
            if (locationButton) {
                locationButton.addEventListener('click', function () {
                    if (!navigator.geolocation) {
                        alert('Browser tidak mendukung geolocation.');
                        return;
                    }

                    locationButton.disabled = true;
                    navigator.geolocation.getCurrentPosition(function (position) {
                        document.getElementById('latitude').value = position.coords.latitude.toFixed(7);
                        document.getElementById('longitude').value = position.coords.longitude.toFixed(7);
                        locationButton.disabled = false;
                    }, function () {
                        alert('Lokasi tidak dapat diambil. Silakan izinkan akses lokasi pada browser.');
                        locationButton.disabled = false;
                    }, { enableHighAccuracy: true, timeout: 10000 });
                });
            }
        });
    </script>
@endpush
