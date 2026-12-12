<?php

use App\Http\Controllers\AdminMonitoringController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BendunganController;
use App\Http\Controllers\DaerahIrigasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmbungController;
use App\Http\Controllers\MapGeocodingController;
use App\Http\Controllers\PaketPekerjaanController;
use App\Http\Controllers\PengaduanBencanaController;
use App\Http\Controllers\PengamatPengairanController;
use App\Http\Controllers\PerencanaanController;
use App\Http\Controllers\PermintaanDataController;
use App\Http\Controllers\PublicationStatusController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RealisasiFisikKeuanganController;
use App\Http\Controllers\SubKegiatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/api/status-modul', [PublicController::class, 'moduleStatus'])->name('api.status-modul');
Route::get('/api/pengamat-pengairan', [PublicController::class, 'pengamatPengairan'])
    ->middleware('throttle:60,1')
    ->name('api.pengamat-pengairan');
Route::get('/pengaduan-bencana', [PengaduanBencanaController::class, 'create'])->name('pengaduan-bencana.create');
Route::post('/pengaduan-bencana', [PengaduanBencanaController::class, 'store'])
    ->middleware('throttle:pengaduan-bencana')
    ->name('pengaduan-bencana.store');
Route::get('/status-pengaduan', [PublicController::class, 'statusPengaduan'])->name('public.status-pengaduan');
Route::post('/status-pengaduan/cek', [PublicController::class, 'checkTicket'])
    ->middleware('throttle:cek-tiket-pengaduan')
    ->name('public.status-pengaduan.check');
Route::get('/status-pengaduan/{kodeTiket}', [PublicController::class, 'showTicket'])
    ->middleware('throttle:cek-tiket-pengaduan')
    ->name('public.status-pengaduan.show');
Route::get('/pengaduan-bencana/cetak-bukti', [PengaduanBencanaController::class, 'printPublic'])
    ->middleware('signed')
    ->name('public.pengaduan-bencana.print');
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/maps/geocode', MapGeocodingController::class)
        ->middleware('throttle:30,1')
        ->name('maps.geocode');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'conditionSummary'])->name('dashboard.chart-data');
    Route::get('/pengelola/pemantauan', [AdminMonitoringController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.monitoring.index');
    Route::patch('/pengelola/{module}/{record}/publication-status', [PublicationStatusController::class, 'update'])
        ->name('admin.publication-status.update');
    Route::get('/permintaan-data', [PermintaanDataController::class, 'index'])->name('permintaan-data.index');
    Route::get('/permintaan-data/export', [PermintaanDataController::class, 'export'])->name('permintaan-data.export');
    Route::get('/permintaan-data/create', [PermintaanDataController::class, 'create'])->name('permintaan-data.create');
    Route::post('/permintaan-data', [PermintaanDataController::class, 'store'])->name('permintaan-data.store');
    Route::get('/permintaan-data/{permintaanData}/edit', [PermintaanDataController::class, 'edit'])->name('permintaan-data.edit');
    Route::put('/permintaan-data/{permintaanData}', [PermintaanDataController::class, 'update'])->name('permintaan-data.update');
    Route::patch('/permintaan-data/{permintaanData}', [PermintaanDataController::class, 'update']);
    Route::get('/permintaan-data/{permintaanData}/download/{type?}', [PermintaanDataController::class, 'download'])
        ->whereIn('type', ['surat', 'data'])
        ->name('permintaan-data.download');
    Route::get('/permintaan-data/{permintaanData}', [PermintaanDataController::class, 'show'])->name('permintaan-data.show');
    Route::patch('/permintaan-data/{permintaanData}/status', [PermintaanDataController::class, 'updateStatus'])
        ->name('permintaan-data.update-status');
    Route::delete('/permintaan-data/{permintaanData}', [PermintaanDataController::class, 'destroy'])
        ->name('permintaan-data.destroy');
    Route::get('/pengelola/pengaduan-bencana', [PengaduanBencanaController::class, 'index'])
        ->name('admin.pengaduan-bencana.index');
    Route::delete('/pengelola/pengaduan-bencana/{pengaduanBencana}', [PengaduanBencanaController::class, 'destroy'])
        ->name('admin.pengaduan-bencana.destroy');
    Route::get('/pengelola/pengaduan-bencana/{pengaduanBencana}', [PengaduanBencanaController::class, 'show'])
        ->name('admin.pengaduan-bencana.show');
    Route::get('/pengelola/pengaduan-bencana/{pengaduanBencana}/cetak', [PengaduanBencanaController::class, 'print'])
        ->name('admin.pengaduan-bencana.print');
    Route::patch('/pengelola/pengaduan-bencana/{pengaduanBencana}/status', [PengaduanBencanaController::class, 'updateStatus'])
        ->name('admin.pengaduan-bencana.update-status');
    Route::post('/pengelola/pengaduan-bencana/{pengaduanBencana}/tanggapan', [PengaduanBencanaController::class, 'addTanggapan'])
        ->name('admin.pengaduan-bencana.tanggapan');
    Route::get('/pengelola/pengamat-kewenangan', [PengamatPengairanController::class, 'index'])
        ->name('admin.pengamat-pengairan.index');
    Route::post('/pengelola/pengamat-kewenangan', [PengamatPengairanController::class, 'store'])
        ->name('admin.pengamat-pengairan.store');
    Route::put('/pengelola/pengamat-kewenangan/{pengamatPengairan}', [PengamatPengairanController::class, 'update'])
        ->name('admin.pengamat-pengairan.update');
    Route::delete('/pengelola/pengamat-kewenangan/{pengamatPengairan}', [PengamatPengairanController::class, 'destroy'])
        ->name('admin.pengamat-pengairan.destroy');

    Route::get('daerah-irigasi/print-all', [DaerahIrigasiController::class, 'printAll'])->name('daerah-irigasi.print-all');
    Route::get('daerah-irigasi/export-all', [DaerahIrigasiController::class, 'exportAll'])->name('daerah-irigasi.export-all');
    Route::get('daerah-irigasi/{id}/print', [DaerahIrigasiController::class, 'print'])->name('daerah-irigasi.print');
    Route::get('daerah-irigasi/{id}/export', [DaerahIrigasiController::class, 'export'])->name('daerah-irigasi.export');

    Route::get('embung/print-all', [EmbungController::class, 'printAll'])->name('embung.print-all');
    Route::get('embung/export-all', [EmbungController::class, 'exportAll'])->name('embung.export-all');
    Route::get('embung/{id}/print', [EmbungController::class, 'print'])->name('embung.print');
    Route::get('embung/{id}/export', [EmbungController::class, 'export'])->name('embung.export');

    Route::get('bendungan/print-all', [BendunganController::class, 'printAll'])->name('bendungan.print-all');
    Route::get('bendungan/{id}/print', [BendunganController::class, 'print'])->name('bendungan.print');
    Route::get('bendungan/{id}/export', [BendunganController::class, 'export'])->name('bendungan.export');

    Route::get('sub-kegiatan/{sub_kegiatan}/print', [SubKegiatanController::class, 'print'])->name('sub-kegiatan.print');
    Route::get('sub-kegiatan/{sub_kegiatan}/export', [SubKegiatanController::class, 'export'])->name('sub-kegiatan.export');
    Route::get('paket-pekerjaan/{sub_kegiatan}/print', [PaketPekerjaanController::class, 'print'])->name('paket-pekerjaan.print');
    Route::get('paket-pekerjaan/{sub_kegiatan}/export', [PaketPekerjaanController::class, 'export'])->name('paket-pekerjaan.export');

    Route::get('perencanaan/{perencanaan}/print', [PerencanaanController::class, 'print'])->name('perencanaan.print');
    Route::get('perencanaan/{perencanaan}/export', [PerencanaanController::class, 'export'])->name('perencanaan.export');
    Route::get('perencanaan/{perencanaan}/download/{type}', [PerencanaanController::class, 'download'])
        ->whereIn('type', ['ded', 'rc'])
        ->name('perencanaan.download');

    Route::get('realisasi/{realisasi}/print', [RealisasiFisikKeuanganController::class, 'print'])->name('realisasi.print');
    Route::get('realisasi/{realisasi}/export', [RealisasiFisikKeuanganController::class, 'export'])->name('realisasi.export');

    Route::resource('daerah-irigasi', DaerahIrigasiController::class);
    Route::resource('embung', EmbungController::class);
    Route::resource('bendungan', BendunganController::class);
    Route::resource('sub-kegiatan', SubKegiatanController::class)->parameters(['sub-kegiatan' => 'sub_kegiatan']);
    Route::resource('paket-pekerjaan', PaketPekerjaanController::class)->parameters(['paket-pekerjaan' => 'sub_kegiatan']);
    Route::resource('perencanaan', PerencanaanController::class);
    Route::resource('realisasi', RealisasiFisikKeuanganController::class);
});
