# 01 — Inventaris Sistem (audit ulang, 11 Des 2026)

Menggantikan versi audit sebelumnya. Seluruh isi diverifikasi ulang terhadap kode dan HEAD `cf0ac1a` (+ perubahan belum di-commit: `.gitignore`, `AGENTS.md`, `composer.lock`, migrasi `create_pengaduan_bencana_tanggapans_table`).

## 1. Konteks dan lingkungan

| Item | Nilai | Sumber |
|---|---|---|
| PHP / Laravel | 8.4.27 / 13.33.0 | `php -v`, `php artisan --version` |
| Database aplikasi | MySQL `database-sda` (hanya dibaca; 1 user, 40 migrasi, tidak ada migrasi pending) | `.env`, `migrate:status` |
| Database pengujian | SQLite terpisah (salinan skema + seeder) di folder scratch, dipakai server uji `127.0.0.1:8010` | lihat 02 |
| Frontend | Bootstrap 5.3.0 + Font Awesome 6.4 + Bootstrap Icons via **CDN** di layout; Vite 8 + Tailwind 4 hanya untuk `sda-map` (Leaflet) dan `welcome` | `layouts/app.blade.php:10-13,115`, `package.json` |
| Library lain | Chart.js 4.4.8 (CDN, dimuat dinamis di dashboard), Leaflet 1.9.4 (unpkg), PhpSpreadsheet 5.11 (ekspor xlsx), laravel/ui | `dashboard.blade.php:191`, `sda-map.blade.php:14-18` |
| Test | PHPUnit 12, 98 tes, SQLite `:memory:` | `phpunit.xml` |
| Instruksi agent | `AGENTS.md`, `CLAUDE.md`, `boost.json`, `.mcp.json`; `.ai/rules` tidak ada | root |
| README | README bawaan Laravel (tanpa dokumentasi proyek) | `README.md` |

### Skill terpasang
- `.agents/skills/`: banner-design, brand, deploying-to-cloud, design, design-system, infer-conventions, laravel-best-practices, slides, tailwindcss-development, testing-best-practices, ui-styling, ui-ux-pro-max (+ plugin `laravel-boost`).
- `.claude/skills/` dan `.cursor/skills/`: salinan subset (laravel-best-practices, testing-best-practices, tailwindcss-development, infer-conventions, deploying-to-cloud di `.claude`).
- Dipakai audit ini: `laravel-best-practices` (pola controller/keamanan), `testing-best-practices` (tinjauan tes), `ui-ux-pro-max` (kriteria UI).

## 2. Peran pengguna dan hak akses

- Tabel `users` **tidak punya kolom peran** (`select role from users` → *Unknown column*). Hanya ada satu level: pengguna login.
- Semua route internal berada dalam satu grup `middleware('auth')` (`routes/web.php:42`). Tidak ada Gate, Policy, atau `authorize()` di `app/`.
- Konsekuensi: setiap akun yang login dapat membuat/ubah/hapus semua modul, menghapus pengaduan, dan mengunduh lampiran.

| Peran | Hak akses |
|---|---|
| Publik (tanpa login) | Beranda, API status modul & pengamat, form pengaduan, cek status pengaduan, cetak bukti (signed URL), login |
| Pengguna login (satu-satunya peran internal) | Seluruh modul internal (CRUD, cetak, ekspor, publikasi, tanggapan) |

Akun dibuat lewat `php artisan` command `CreateStaffUser` (tidak ada registrasi/reset password; view `auth/register`, `passwords/*`, `verify` tanpa route).

## 3. Route (105 route non-vendor; 11 tanpa `auth`)

**Tanpa auth (publik):** `GET /`, `GET api/status-modul`, `GET api/pengamat-pengairan` (throttle 60/mnt), `GET|POST pengaduan-bencana` (POST throttle), `GET status-pengaduan`, `POST status-pengaduan/cek` (throttle), `GET status-pengaduan/{pengaduanBencana}`, `GET pengaduan-bencana/cetak-bukti` (signed), `GET|POST login`. `POST logout` butuh auth.

**Dengan auth** (ringkas per modul; semua resource memakai `Route::resource` penuh):

| Modul | URI dasar | Route tambahan | Controller |
|---|---|---|---|
| Dashboard | `dashboard`, `dashboard/chart-data` | — | DashboardController |
| Daerah Irigasi | `daerah-irigasi` (resource) | print-all, export-all, `{id}/print`, `{id}/export` | DaerahIrigasiController |
| Embung | `embung` (resource) | print-all, `{id}/print`, **`{id}/export` (method tidak ada)** | EmbungController |
| Bendungan | `bendungan` (resource) | print-all, `{id}/print`, `{id}/export` | BendunganController |
| Sub Kegiatan | `sub-kegiatan` (resource) | `{id}/print`, `{id}/export` | SubKegiatanController |
| Paket Pekerjaan | `paket-pekerjaan` (resource, **controller berbeda** dari sidebar) | `{id}/print`, `{id}/export` | PaketPekerjaanController |
| Perencanaan | `perencanaan` (resource) | print, export, `download/{ded\|rc}` | PerencanaanController |
| Realisasi | `realisasi` (resource) | print, export | RealisasiFisikKeuanganController |
| Permintaan Data | `permintaan-data` | export (xlsx), download surat/data, update-status, CRUD manual | PermintaanDataController |
| Pengaduan (admin) | `pengelola/pengaduan-bencana` | show, cetak, status, tanggapan, destroy | PengaduanBencanaController |
| Pengamat Kewenangan | `pengelola/pengamat-kewenangan` | store/update/destroy | PengamatPengairanController |
| Lain | `maps/geocode` (throttle 30/mnt), `pengelola/{module}/{record}/publication-status` | — | MapGeocodingController, PublicationStatusController |

Pemeriksaan otomatis route → controller (`scratch/routecheck.php`): **104 dari 105 route punya method**; hanya `GET embung/{id}/export` → `EmbungController@export` tidak ada (F-01).

## 4. Halaman, layout, komponen

- **Layout:** `layouts/app` (39 view, admin, sidebar tetap 260px, tema gelap `#212529` + aksen `#0d6efd`) dan `layouts/public` (5 view, tema hijau `#0b3d32`). Dua tema terpisah.
- **Halaman internal:** dashboard; DI (index/create/edit/show/print/export_pdf); embung (index/create/edit/show/print-detail/print-list); bendungan (idem); sub_kegiatan (index/create/edit/show/print); perencanaan (index/create/edit/show/print); realisasi (index/create/edit/show/print); permintaan-data (index/create/edit/show); pengaduan-bencana admin (index/show/print); pengamat-pengairan (index).
- **Halaman publik:** `public/home`, `pengaduan-bencana/create` (1216 baris, 83 nilai hex inline), `public/status-pengaduan`, `public/status-pengaduan-show`, `auth/login`.
- **Komponen Blade:** `x-logo`, `x-sda-map`, `x-upload-foto`, `x-upload-dokumen-pdf`, `x-admin.page-header|table-card|action-group|completeness|form-section`.
- **Tidak ada pengelompokan breadcrumb** di layout.

## 5. Elemen interaktif (hasil uji browser)

| Halaman | Elemen |
|---|---|
| Dashboard | 3 kartu statistik, 1 chart (Chart.js, fetch `dashboard/chart-data`), tautan sidebar (12) |
| DI index | Cetak Semua, Tambah Data, Publikasikan/Sembunyikan, Lihat/Ubah/Cetak/Hapus. **Tidak ada pencarian, filter, atau ekspor** meski route `export-all` ada |
| Embung index | Pencarian, filter kabupaten & status fungsi, Cari, Reset Filter, Cetak Semua, Tambah Data, aksi baris, paginasi 10 |
| Bendungan index | Idem Embung, tanpa paginasi (`get()`) |
| Sub Kegiatan / Paket Pekerjaan | Tambah, Lihat/Ubah/Cetak/Hapus. Tanpa pencarian/filter/paginasi |
| Perencanaan | Cari, filter tahun & sumber dana, Reset, paginasi 10, unduh DED/RC |
| Realisasi | Filter tahun, pencarian paket (JS), Input Realisasi, aksi baris |
| Permintaan Data | Cari, filter status, Export Excel, Detail/Edit, ubah status, unduh lampiran |
| Pengaduan admin | Cari, filter status, paginasi 15, detail, cetak, ubah status, tanggapan, hapus |
| Pengamat | Form tambah inline, edit inline, filter "belum terpetakan", paginasi 15 |

## 6. Model, relasi, job, event, integrasi

- 22 model: Bendungan, DaerahIrigasi (+Kelembagaan, IksiRiwayat, JaringanIrigasi, RiwayatIndeksPertanaman), Embung, Kabupaten, Kecamatan, PaketPekerjaan, PengaduanBencana (+Foto, +Tanggapan), PengamatPengairan (+Kecamatan), Perencanaan, PermintaanData, RealisasiFisikKeuangan, RealisasiKeuanganBulanan, SubKegiatan, User.
- **Job/Event/Listener/Notification/Mail: tidak ada** (tidak ada folder terkait di `app/`). `QUEUE_CONNECTION=database` tidak dipakai kode.
- **Integrasi eksternal:** geocoding (`MapGeocodingService`, via `maps/geocode`), tile peta ArcGIS (browser), CDN Bootstrap/FontAwesome/Chart.js/Leaflet. Tidak ada email/notifikasi.
- Command: `CreateStaffUser`.

## 7. Kode tidak terpakai / tanpa pasangan

| Jenis | Berkas | Bukti |
|---|---|---|
| View tanpa route | `welcome.blade.php` (223 baris, 126 hex Tailwind bawaan), `home.blade.php`, `auth/register`, `auth/verify`, `auth/passwords/*` | tidak ada route; `grep` route nihil |
| Controller tanpa route | `HomeController`, `Auth/{Register,ForgotPassword,ResetPassword,Confirm,Verification}Controller` | route auth hanya login/logout |
| Partial tak dipakai | `layouts/sidebar.blade.php` (menu `href="#"`, "Administrator" hard-code) | tidak di-`@include` |
| View yatim | `sub_kegiatan` ↔ `realisasi/realisasi.blade.php`, `realisasi/partials/paket-pekerjaan.blade.php` (perlu konfirmasi pemakaian) | tidak ditemukan `@include`/`view()` (BELUM DIVERIFIKASI penuh) |
| Duplikasi fitur | `paket-pekerjaan` dan `sub-kegiatan` melayani halaman sama dengan 2 controller; sidebar hanya menaut ke `sub-kegiatan` | `routes/web.php:107-117`; uji browser |
| Berkas sampah di root | `count()`, `count())`, `.phpunit.result.cache` | `ls` root |
| Asset | `public/hot` menunjuk `http://[::1]:5173` (dev server mati) | isi berkas |
