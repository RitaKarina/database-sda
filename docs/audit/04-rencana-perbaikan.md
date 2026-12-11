# 04 — Rencana Perbaikan (audit ulang, 11 Des 2026)

Bukti rinci ada di 02 (ID `F-`) dan 03 (ID `U-`). Tidak ada kode yang diubah selama audit.

## Ringkasan

| Prioritas | Jumlah |
|---|---|
| Kritis | 0 |
| Tinggi | 5 |
| Sedang | 7 |
| Rendah | 5 |
| **Total** | **17** |

Dibanding audit sebelumnya: 500 massal, tabel/skema simpan, symlink 403, grafik dashboard tidak muncul, dan kelas route tanpa method kini **sudah teratasi** (hanya 1 route tersisa). Tes otomatis lulus 98/98.

## Tinggi

### T-1 Sidebar dan tabel tidak responsif (U-01, U-02)
- **Penyebab:** sidebar `width: 260px` tanpa mekanisme tutup; tabel tanpa `.table-responsive`.
- **Berkas:** `resources/views/layouts/app.blade.php:21-25,109`; semua `*/index.blade.php`.
- **Usulan:** topbar + offcanvas `offcanvas-lg` untuk <992px, `min-width:0` pada konten, bungkus tabel dengan `.table-responsive`, aksi baris jadi dropdown pada layar sempit.

### T-2 Tidak ada pembagian peran (01 §2)
- **Penyebab:** tabel `users` tanpa peran, tanpa Policy/Gate; semua akun login dapat menghapus apa pun.
- **Berkas:** `routes/web.php:42`, `app/Models/User.php`, migrasi users.
- **Usulan:** kolom `role` (mis. admin/operator/viewer) + Policy per modul + middleware; uji otorisasi. **Perlu keputusan pemilik** (lihat akhir dokumen).

### T-3 Route `embung/{id}/export` menghasilkan 500 (F-004)
- **Penyebab:** `EmbungController::export()` tidak ada.
- **Berkas:** `routes/web.php:93`, `app/Http/Controllers/EmbungController.php`.
- **Usulan:** implementasikan ekspor, atau hapus route (tidak ada tombol di UI yang memakainya).

### T-4 Validasi server hilang untuk panjang/rentang (F-031, F-041, F-052, F-061, F-082)
- **Penyebab:** Embung, Bendungan, Sub Kegiatan, Perencanaan, Permintaan Data menerima 305+ karakter dan tahun negatif; hanya mengandalkan atribut HTML5.
- **Berkas:** `EmbungController`, `BendunganController`, `SubKegiatanController`, `PerencanaanController`, `StorePermintaanDataRequest`.
- **Usulan:** Form Request per modul dengan `max:255`, `integer|min|max` untuk tahun; tes validasi.
- **Catatan:** validasi sebagian ada (aturan `string`) tetapi batas panjang tidak; baris kode persisnya belum dipetakan per field.

### T-5 Rute publik tiket pengaduan dapat ditebak (F-093)
- **Penyebab:** `status-pengaduan/{id}` memakai ID berurutan tanpa token; throttle hanya pada form cek.
- **Berkas:** `routes/web.php:33`, `PublicController::showTicket`.
- **Usulan:** kode tiket acak/ULID atau signed URL, throttle pada route show; tinjau data yang ditampilkan (lokasi, tanggapan).

## Sedang

### S-1 Umpan balik tidak konsisten (U-06; F-022, F-023, F-051, F-101)
- Pindahkan flash/error ke komponen `x-alert` di layout; terjemahkan pesan validasi (`lang/id`), tambahkan `.is-invalid` dan pesan pada Pengamat.
- Berkas: `layouts/app.blade.php`, view DI create/edit, sub_kegiatan edit, `PengamatPengairanController`.

### S-2 Duplikasi `paket-pekerjaan` vs `sub-kegiatan` + istilah (F-053, F-072, U-07)
- Pilih satu istilah dan satu route; hapus resource ganda atau redirect. Berkas: `routes/web.php:107-117`, `PaketPekerjaanController`, `SubKegiatanController`, view realisasi.

### S-3 Index tanpa pencarian/paginasi/filter (F-020, F-054)
- DI tanpa cari/filter UI; Sub Kegiatan, Bendungan, Realisasi memuat semua baris (`get()`). Berkas: `SubKegiatanController.php:31`, `BendunganController.php:34,51`, `RealisasiFisikKeuanganController.php:28`.

### S-4 Dua tema + token tersebar (U-03, U-14)
- Terapkan token di 03 §5; pindahkan CSS inline `layouts/*`, `pengaduan-bencana/create` (83 hex) ke berkas tema.

### S-5 Halaman login menimpa footer (U-04); tabel status-pengaduan meluap 360px (U-12); panah ganda select (U-05).

### S-6 Aksesibilitas: kontras teks sekunder (≈3.5:1 di sidebar), fokus keyboard tidak seragam, tap target <44px (U-10, U-11).

### S-7 Ketergantungan CDN untuk Bootstrap/FontAwesome/Chart.js/Leaflet (U-13)
- Risiko tidak tampil di jaringan terbatas. Pertimbangkan bundel lokal via Vite (butuh persetujuan karena menyentuh dependensi).

## Rendah

- **R-1** Berkas/kode mati: `welcome`, `home`, `auth/register|verify|passwords/*`, controller auth tanpa route, `layouts/sidebar`, `HomeController`, berkas root `count()`, `count())`, `.phpunit.result.cache` (01 §7).
- **R-2** `public/hot` menunjuk dev server mati; pastikan tidak ikut deploy. (BELUM DIVERIFIKASI dampaknya; halaman uji tetap memakai `/build`.)
- **R-3** Beberapa teks Inggris: Dashboard, Draft, real-time, Filter, Reset, Export Excel (U-07).
- **R-4** Teks konfirmasi hapus dan label tombol berbeda antarmodul (U-08).
- **R-5** Kartu placeholder "Belum tersedia" dan judul huruf kapital di beranda publik; README masih bawaan Laravel.

## Urutan pengerjaan
1. T-3 (kecil, cepat) dan T-4 (validasi + tes).
2. T-5 lalu T-2 (setelah keputusan peran).
3. T-1 (layout responsif) bersama S-5, S-6 karena menyentuh layout yang sama.
4. S-1 (komponen alert + terjemahan), S-2, S-3.
5. S-4 token desain, lalu S-7.
6. R-1…R-5 sebagai pembersihan.

## Hal yang perlu diputuskan pemilik
1. Perlu peran pengguna (admin/operator/viewer)? Siapa boleh menghapus?
2. Istilah resmi: "Paket Pekerjaan" atau "Sub Kegiatan"?
3. Satu tema (hijau publik) atau tetap dua?
4. `embung/export`: diimplementasikan atau route dihapus?
5. Aset CDN dipertahankan atau dibundel lokal?
6. Halaman tiket pengaduan: pakai kode acak/signed URL?
