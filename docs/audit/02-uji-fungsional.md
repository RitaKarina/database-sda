# 02 — Uji Fungsional (audit ulang, 11 Des 2026)

## Metode dan batasan
- **Tes otomatis:** `php artisan test` → **98 lulus, 0 gagal, 1127 assertion** (SQLite memori).
- **Uji manual di browser** memakai server `php -S 127.0.0.1:8010` yang diarahkan ke **database SQLite salinan** (skema dari migrasi + `DatabaseSeeder`, 1 akun uji). Database MySQL utama tidak ditulis.
- **Crawl HTTP** semua route GET (anon vs login) dan pemeriksaan route→controller (`scratch/routecheck.php`).
- Catatan kejujuran: pada putaran pertama server uji menyajikan berkas statis sebagai HTML (kesalahan alat uji, bukan bug aplikasi), sehingga logo/foto/JS peta tampak rusak. Server diperbaiki dan temuan terkait **dibatalkan**: logo rusak, `sda-map-*.js` MIME error, kartu dashboard tanpa foto, kontras kartu dashboard. Hasil di bawah memakai data setelah perbaikan; uji CRUD sebagian berjalan sebelum perbaikan namun tidak bergantung pada aset statis.
- Peran: hanya ada satu peran internal (lihat 01) sehingga uji "peran salah" tidak berlaku. Uji otorisasi = anon vs login.

## Tabel hasil

| ID | Halaman | Peran | Aksi | Hasil diharapkan | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|---|---|
| F-001 | Seluruh suite | — | `php artisan test` | Semua lulus | 98/98 lulus | LULUS | output tes |
| F-002 | Semua route internal (≈60 GET) | Anon | Buka tanpa login | Redirect ke `/login` | Semua dialihkan (302) | LULUS | crawl `scratch/crawl.ps1` |
| F-003 | Semua route GET | Login | Buka dengan ID 1 | 200 (atau 404 bila data tidak ada) | Tidak ada 500 kecuali F-004; 404 hanya untuk data kosong | LULUS | crawl |
| F-004 | `GET /embung/{id}/export` | Login | Buka URL | Unduhan / pesan error | **HTTP 500** `Call to undefined method EmbungController::export()` | GAGAL | `routes/web.php:93`, `storage/logs/laravel.log` 12:04:44 |
| F-005 | Login | Publik | Login valid | Ke `/dashboard` | Ke `/dashboard` | LULUS | browser |
| F-006 | Keluar | Login | Klik Keluar lalu buka `/dashboard` | Sesi berakhir | Ke `/`, `/dashboard` → `/login` | LULUS | browser |
| F-007 | Login | Publik | Kredensial salah / kosong | Pesan error | BELUM DIUJI (sebagian tercakup tes otomatis, tidak diulang di browser) | BELUM DIUJI | — |
| F-010 | Dashboard | Login | Buka, ambil data chart | Chart tampil | `chart-data` 200, kanvas ada; tampil "Belum ada data" pada DB uji kosong; render dengan data BELUM DIUJI | BELUM DIUJI | browser |
| F-020 | DI index | Login | Cari/filter/ekspor | Ada kontrol sesuai route | Tidak ada pencarian, filter, ataupun tombol ekspor meski route `export-all` ada | GAGAL | `daerah-irigasi/index.blade.php`; browser |
| F-021 | DI create | Login | Submit kosong | Pesan validasi | Dicegah HTML5 `required` | LULUS | browser |
| F-022 | DI create | Login | `nama_di` 304 karakter | Pesan Indonesia + sorotan field | Pesan **berbahasa Inggris** ("The nama di field must not be greater than 255 characters.") di bawah judul Indonesia; tanpa `.is-invalid` | GAGAL | browser |
| F-023 | DI create/edit | Login | Simpan valid | Pesan sukses | Data tersimpan tapi **tanpa flash** | GAGAL | browser |
| F-024 | DI create | Login | Klik ganda Simpan | 1 record | 1 record | LULUS | browser |
| F-025 | DI show/print/print-all | Login | Buka | 200 | 200 | LULUS | browser |
| F-026 | DI | Login | Publikasikan | Status berubah + flash | Draft→Publik, flash tampil | LULUS | browser |
| F-027 | DI | Login | Hapus | Konfirmasi, hapus, flash | Sesuai | LULUS | browser |
| F-030 | Embung index | Login | Cari, filter, reset | Berfungsi | Berfungsi, empty state tampil | LULUS | browser |
| F-031 | Embung create | Login | Nama 308 karakter | Ditolak | **Diterima** dan tersimpan, tata letak melebar | GAGAL | browser (`/embung/2`) |
| F-032 | Embung create/edit/hapus/dobel-klik | Login | Valid, ubah, hapus, klik ganda | Flash, 1 record | Sesuai | LULUS | browser |
| F-033 | Embung show/print/print-all | Login | Buka | 200 | 200 | LULUS | browser |
| F-040 | Bendungan index/CRUD | Login | Alur normal, filter, klik ganda, hapus | Berfungsi | Berfungsi | LULUS | browser |
| F-041 | Bendungan create | Login | Nama 305 karakter | Ditolak | **Diterima** | GAGAL | browser |
| F-050 | Sub Kegiatan | Login | Alur normal + klik ganda + hapus | Berfungsi | Berfungsi | LULUS | browser |
| F-051 | Sub Kegiatan edit | Login | Ubah lalu simpan | Flash sukses | Tersimpan **tanpa flash** | GAGAL | browser |
| F-052 | Sub Kegiatan create | Login | Nama 305 karakter | Ditolak | **Diterima** | GAGAL | browser |
| F-053 | `/paket-pekerjaan` vs `/sub-kegiatan` | Login | Buka keduanya | Satu halaman jelas | Dua URL dengan tampilan identik; tautan baris `/paket-pekerjaan` menuju `/sub-kegiatan/*` | GAGAL | browser, `routes/web.php:107-117` |
| F-054 | Sub Kegiatan/Paket index | Login | Pencarian/filter/paginasi | Tersedia | Tidak ada (`get()` tanpa paginasi) | GAGAL | `SubKegiatanController.php:31` |
| F-060 | Perencanaan | Login | Alur normal, filter, klik ganda, hapus | Berfungsi | Berfungsi | LULUS | browser |
| F-061 | Perencanaan create | Login | Usulan 305 karakter dan tahun −2026 | Ditolak | **Diterima** | GAGAL | browser (`/perencanaan/1`) |
| F-062 | Perencanaan | Login | Unggah & unduh DED/RC | Berfungsi | Tidak diuji di browser (tercakup `SdaFileUploadsTest` otomatis) | BELUM DIUJI | — |
| F-070 | Realisasi | Login | Alur normal, filter, klik ganda, hapus | Berfungsi | Berfungsi | LULUS | browser |
| F-071 | Realisasi create | Login | Tahun negatif | Ditolak | BELUM DIUJI tuntas: koneksi server uji terputus sesaat (akibat restart alat uji) | BELUM DIUJI | — |
| F-072 | Realisasi | Login | Label | Istilah seragam | Label masih "Sub Kegiatan" sedangkan menu "Paket Pekerjaan" | GAGAL | browser |
| F-080 | Permintaan Data | Login | Alur normal, filter, klik ganda, hapus | Berfungsi | Berfungsi | LULUS | browser |
| F-081 | Permintaan Data | Login | Export Excel | `.xlsx` terunduh | `rekap-permintaan-data-semua-tahun.xlsx` (6346 B) | LULUS | browser |
| F-082 | Permintaan Data create | Login | Pemohon 305 karakter | Ditolak | **Diterima** | GAGAL | browser |
| F-083 | Permintaan Data | Login | Unggah/unduh lampiran | Berfungsi | BELUM DIUJI di browser (diuji `PermintaanDataTest`) | BELUM DIUJI | — |
| F-090 | Pengaduan admin index | Login | Cari/filter/reset | Berfungsi | Berfungsi, empty state tampil | LULUS | browser |
| F-091 | Pengaduan admin show/status/tanggapan/hapus/cetak | Login | Alur lengkap | Berfungsi | BELUM DIUJI: tidak ada data pengaduan dan pengiriman publik tidak dipicu | BELUM DIUJI | — |
| F-092 | Form pengaduan publik + unggah foto + cek tiket | Publik | Kirim laporan | Tiket dibuat | BELUM DIUJI di browser (tercakup `PengaduanBencanaTest`) | BELUM DIUJI | — |
| F-093 | `GET /status-pengaduan/{id}` | Publik | Tebak ID berurutan | Hanya pemilik tiket | Siapa pun dapat membuka ID berurutan tanpa token (hanya halaman daftar yang di-throttle) | GAGAL | `routes/web.php:33`, `PublicController::showTicket` |
| F-100 | Pengamat Kewenangan | Login | Tambah/edit/hapus/klik ganda/filter | Berfungsi | Berfungsi | LULUS | browser |
| F-101 | Pengamat | Login | Nama wilayah 305 karakter | Pesan error | Ditolak server tetapi **tanpa pesan apa pun** (kegagalan senyap) | GAGAL | browser |
| F-110 | Form create Embung/Bendungan | Login | Pilih lokasi di peta | Peta + geocode | Tile ArcGIS tertunda/abort (eksternal, diabaikan). Geocode eksternal BELUM DIUJI | BELUM DIUJI | — |
| F-120 | Seluruh app | — | Console browser | Tanpa error | Tidak ada error JS pada halaman yang diuji | LULUS | HUD browser |
| F-121 | Log Laravel | — | Baca `laravel.log` | Tanpa error baru | Error baru hanya F-004. Log lama memuat 3 error migrasi (nama indeks >64 karakter, tabel sudah ada) pada 11:53–11:54, terkait migrasi yang kini dimodifikasi | LULUS (catatan) | `laravel.log` |
| F-122 | Query N+1 | — | Profil query | Tidak ada N+1 | BELUM DIUJI: tidak ada profiler query; hanya tinjau kode (DI memakai `with(...)` untuk cetak) | BELUM DIUJI | — |
| F-123 | Email/notifikasi | — | — | — | Tidak ada fitur; `MAIL_MAILER=log`. Tidak ada yang dipicu | BELUM DIUJI | — |
| F-124 | Izin per peran | — | Peran salah | 403 | Tidak ada peran selain "login" | BELUM DIUJI | 01 §2 |

## Ringkasan
- Total baris: 49 · LULUS 23 · GAGAL 15 · BELUM DIUJI 11 (F-121 dihitung LULUS dengan catatan).
- Pola kegagalan utama: validasi panjang/rentang di server hilang, umpan balik (flash) tidak konsisten, route/URL ganda, dan satu 500.
