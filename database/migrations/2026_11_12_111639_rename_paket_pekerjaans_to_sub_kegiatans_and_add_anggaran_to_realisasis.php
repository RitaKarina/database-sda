<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('paket_pekerjaans', 'sub_kegiatans');

        Schema::table('sub_kegiatans', function (Blueprint $table): void {
            $table->renameColumn('nama_paket', 'nama_sub_kegiatan');
        });

        Schema::table('realisasi_fisik_keuangans', function (Blueprint $table): void {
            $table->renameColumn('paket_pekerjaan_id', 'sub_kegiatan_id');
            $table->decimal('anggaran_rp', 15, 2)->default(0);
        });

        DB::table('realisasi_fisik_keuangans')
            ->select(['id', 'sub_kegiatan_id', 'realisasi_keuangan_rp'])
            ->orderBy('id')
            ->chunkById(200, function ($realisasis): void {
                $anggaranBySubKegiatan = DB::table('sub_kegiatans')
                    ->whereIn('id', $realisasis->pluck('sub_kegiatan_id')->unique())
                    ->pluck('pagu_anggaran', 'id');

                foreach ($realisasis as $realisasi) {
                    DB::table('realisasi_fisik_keuangans')
                        ->where('id', $realisasi->id)
                        ->update([
                            'anggaran_rp' => $anggaranBySubKegiatan->get(
                                $realisasi->sub_kegiatan_id,
                                $realisasi->realisasi_keuangan_rp,
                            ),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('realisasi_fisik_keuangans', function (Blueprint $table): void {
            $table->dropColumn('anggaran_rp');
            $table->renameColumn('sub_kegiatan_id', 'paket_pekerjaan_id');
        });

        Schema::table('sub_kegiatans', function (Blueprint $table): void {
            $table->renameColumn('nama_sub_kegiatan', 'nama_paket');
        });

        Schema::rename('sub_kegiatans', 'paket_pekerjaans');
    }
};
