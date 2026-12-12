# 03 — Audit UI/UX (audit ulang, 11 Des 2026)

Metode: uji browser pada 360/768/1440 px (20 halaman), pemindaian kode view (`scratch/static.out.txt`). **BELUM DIUJI:** nilai CSS terhitung (`getComputedStyle`) dan rasio kontras WCAG hasil ukur, karena browser uji tidak mengizinkan `evaluate`. Kontras di bawah dihitung dari nilai hex di kode.

> Koreksi: pada putaran pertama logo/foto/JS peta tampak rusak karena kesalahan server uji. Temuan itu dibatalkan; ukuran di bawah berasal dari uji ulang setelah perbaikan.

## 1. Temuan lintas halaman

| ID | Temuan | Bukti |
|---|---|---|
| U-01 | **Sidebar admin tidak responsif.** Lebar 260px tetap, tanpa tombol buka/tutup atau offcanvas. Pada 360/768px sidebar tersisa ±154px dan konten ±206px. | `layouts/app.blade.php:21,25,109`; screenshot `dashboard-360.png`, `daerah-irigasi-360.png` |
| U-02 | **Tabel meluap horizontal tanpa pembungkus `.table-responsive`.** Lebar maks: DI 1217px, Embung 1117px, Realisasi 1239px melebihi viewport 360px (+857/+757/+879) dan 768px (+449/+349/+471). Tombol "Aksi" keluar layar bahkan di 1280px. | uji browser; `daerah-irigasi-768.png`, `embung-360.png`, `realisasi-360.png` |
| U-03 | **Dua tema terpisah:** publik hijau `#0b3d32` / `--sda-green`, admin Bootstrap gelap `#212529` + biru `#0d6efd`. Halaman login mengikuti tema publik, sehingga transisi ke admin terasa berganti produk. | `layouts/public.blade.php`, `layouts/app.blade.php:20-24` |
| U-04 | **Kartu login menimpa footer pada 1440, 768, dan 360px.** | `login-1440.png`, `login-360.png`, `auth/login.blade.php` |
| U-05 | **Panah ganda pada `<select>`** (ikon bawaan + panah kustom) di Permintaan Data, Pengaduan admin, Pengamat, Embung, Bendungan create, Sub Kegiatan create. | uji browser |
| U-06 | **Umpan balik tidak seragam.** Flash ada di sebagian besar modul, tetapi DI create/edit dan Sub Kegiatan edit sukses tanpa pesan; Pengamat gagal validasi tanpa pesan; DI menampilkan error berbahasa Inggris dan tanpa `.is-invalid`. Layout tidak punya slot alert bersama. | 02: F-022, F-023, F-051, F-101 |
| U-07 | **Istilah tidak konsisten.** Menu "Paket Pekerjaan" → URL `/sub-kegiatan`, judul "Data Paket Pekerjaan", kolom Realisasi "Sub Kegiatan"; menu "Data Perencanaan", "Data Bendungan" vs "Daerah Irigasi", "Embung & Tampungan Air". Campuran bahasa: Dashboard, Draft, real-time, Filter, Reset, Export Excel. | `layouts/app.blade.php:36-77` |
| U-08 | **Label aksi baris berbeda:** `Lihat/Ubah/Cetak/Hapus` (DI, Embung, Bendungan, Sub Kegiatan) · `Detail/Edit` (Permintaan Data) · ikon saja (Perencanaan, Realisasi, Pengamat). Submit: "Simpan" vs "Simpan Perubahan". Teks konfirmasi hapus berbeda di tujuh modul. | uji browser |
| U-09 | **Tanpa breadcrumb**, tanpa indikator pemuatan (loading/disabled saat submit), tidak ada status "sukses/disabled" standar. | kode layout; klik ganda tidak merusak data tetapi tombol tidak dikunci secara visual (BELUM DIUJI visual) |
| U-10 | **Tap target kecil:** tautan "Beranda"/"Status Pengaduan" 19px, "Jelajahi" 24px, tombol bawah sidebar 30px, tautan sidebar 40px (<44px). | uji browser (bounding box) |
| U-11 | **Fokus keyboard:** Login memakai ring biru Bootstrap; tautan tabel/sidebar memakai outline bawaan browser (oranye). Tidak ada gaya fokus yang disatukan. | uji browser |
| U-12 | **Tabel status-pengaduan meluap pada 360px** (kanan 693px). | uji browser |
| U-13 | **Ikon dan CDN:** dua pustaka ikon (Font Awesome + Bootstrap Icons) dimuat bersamaan di admin; semua CSS/JS inti dari CDN (tidak jalan offline/intranet). Chart.js dimuat dinamis dari CDN. | `layouts/app.blade.php:10-13,115`, `dashboard.blade.php:191` |
| U-14 | **Warna tersebar:** 128 nilai hex berbeda di view; terbesar `welcome.blade.php` (126, bawaan Laravel, tak terpakai), `pengaduan-bencana/create` (83), `layouts/public` (52), print/ekspor (≈8-10 per berkas). Admin hanya ±4 nilai di CSS sendiri + utilitas Bootstrap. | `static.out.txt` |
| U-15 | **Tipografi:** layout memakai font bawaan Bootstrap (stack sistem); berkas cetak memakai `Arial`; `welcome` memakai "Instrument Sans". Tidak ada skala tipografi terdokumentasi. | grep `font-family` |

## 2. Ciri "AI slop"
- Emoji sebagai ikon: **tidak ditemukan.**
- Statistik palsu: **tidak ditemukan.** Angka beranda diambil dari `api/status-modul` (data nyata; "0" karena tidak ada data berstatus publik).
- Gradasi: hanya overlay gelap fungsional pada foto kartu dashboard dan latar hero publik (dekoratif ringan, 3 kartu).
- Label huruf kapital berlebihan: judul sidebar "DATABASE SUMBER DAYA AIR" dan "SUMBER DAYA AIR" (h1 beranda) kapital semua; sub-judul sidebar kapital. Ringan.
- Placeholder/slogan kosong: tidak ada lorem. Tiga kartu "Belum tersedia / Data sedang disiapkan" di beranda adalah placeholder yang terlihat publik.
- Semua konten dibungkus kartu seragam di halaman admin (`card shadow-sm`): kecenderungan, bukan pelanggaran berat.

## 3. Temuan per halaman

| Halaman | 1440 | 768 | 360 | Catatan |
|---|---|---|---|---|
| `/` | OK | OK, tanpa overflow | OK, header tidak terpotong | 3 kartu "Belum tersedia"; tap target 24–43px |
| `/pengaduan-bencana` | OK | OK | OK | Form 1216 baris dengan 83 hex inline |
| `/status-pengaduan` | OK | OK | Tabel meluap (693px) | panah ganda select |
| `/login` | Kartu menimpa footer | idem | idem | U-04 |
| `/dashboard` | Foto kartu tampil | Sidebar 154px | Konten ±206px | Chart "Belum ada data" pada DB uji kosong; render dengan data BELUM DIUJI |
| `/daerah-irigasi` | Aksi di luar layar pada 1280 | meluap +449px | +857px | tanpa cari/filter/paginasi UI (ada paginasi server 10) |
| `/daerah-irigasi/1` | OK | OK | Kartu & tabel meluap (428px) | |
| `/daerah-irigasi/create` | OK | OK | 15 elemen meluap | panah ganda; tabel IKSI/IP lebar |
| `/embung` | Aksi tersembunyi | +349px | +757px | |
| `/embung/1`, `/create` | OK | OK | Meluap (463px / 391px) | |
| `/bendungan` | OK | tabel 1421px | meluap | tanpa paginasi |
| `/sub-kegiatan`, `/paket-pekerjaan` | OK | tabel 1104px | meluap 464px | halaman ganda |
| `/perencanaan` | OK | OK | tabel 740px | |
| `/realisasi` | OK | +471px | +879px | akordeon + 2 tabel lebar |
| `/permintaan-data` (+create) | OK | tabel 884px | meluap | panah ganda; label Inggris |
| `/pengelola/pengaduan-bencana` | OK | tabel 860px | meluap | panah ganda |
| `/pengelola/pengamat-kewenangan` | OK | OK | meluap (711px) | panah ganda |

Screenshot tersimpan di `docs/audit/screenshots/` (`login-1440`, `login-360`, `dashboard-1440-v2`, `dashboard-360`, `daerah-irigasi-768`, `daerah-irigasi-360`, `embung-360`, `realisasi-360`, `public-home-360`). Berkas `dashboard-1440.png` dari audit lama dibiarkan sebagai arsip (sebelum perbaikan server uji, tidak relevan).

## 4. Kontras (hitung dari hex, WCAG AA 4.5:1 teks normal)
| Pasangan | Rasio perkiraan | Hasil |
|---|---|---|
| `#6c757d` di `#f8f9fa` (teks sekunder admin, `.text-muted`) | ≈ 4.4 | **Gagal tipis** |
| `text-secondary` (`#6c757d`) pada sidebar `#212529` (judul kelompok menu) | ≈ 3.5 | **Gagal** |
| Putih di `#0d6efd` (tautan aktif) | ≈ 4.5 | Batas lulus |
| Putih di `#0b3d32` (tombol publik) | ≈ 11 | Lulus |
| `#706f6c` di `#fdfdfc` | ≈ 4.9 | Lulus |
Rasio berasal dari perhitungan manual formula luminans, bukan ukuran di browser.

## 5. Usulan token desain (berdasarkan tema yang sudah ada)

Satukan dua tema dengan CSS variables di satu berkas (mis. `resources/css/tokens.css`) yang dipakai layout publik dan admin.

| Token | Nilai usulan | Asal |
|---|---|---|
| `--color-primary` | `#0b3d32` | tema publik |
| `--color-primary-dark` | `#082d27` | `--sda-green-dark` |
| `--color-primary-mid` | `#1e7c66` | `--sda-green-mid` |
| `--color-primary-soft` | `#eaf6f2` | `--sda-green-light` |
| `--color-ink` | `#19312c` | `--sda-ink` |
| `--color-surface` | `#f4f8f7` | `--sda-surface` |
| `--color-nav-bg` | `#19312c` (atau tetap `#212529` bila tema admin gelap dipertahankan) | keputusan pemilik |
| `--color-danger` / `warning` / `success` / `info` | bawaan Bootstrap 5.3 (`#dc3545`/`#ffc107`/`#198754`/`#0dcaf0`) | dipakai nyata |
| `--color-text-muted` | `#5c636a` (≥ 4.5:1) | memperbaiki kontras |
| Font | stack sistem Bootstrap; skala 12/14/16/20/24/32 px | selaras bawaan |
| Spasi | skala 4/8/12/16/24/32/48 px | bawaan Bootstrap 0.25rem |
| Radius | `6px` kontrol, `12px` kartu, pill hanya untuk badge/CTA hero | gabungan pemakaian kini (`rounded-3`, `rounded-pill`) |
| Bayangan | satu: `0 1px 3px rgba(0,0,0,.1)` (`shadow-sm`) | dominan di admin |
| Fokus | `outline: 2px solid var(--color-primary-mid); outline-offset: 2px` untuk semua kontrol | menyatukan U-11 |
