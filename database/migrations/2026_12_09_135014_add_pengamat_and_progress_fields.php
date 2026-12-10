<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengaduan_bencanas')) {
            Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
                if (! Schema::hasColumn('pengaduan_bencanas', 'pengamat_pengairan_id')) {
                    $table->unsignedBigInteger('pengamat_pengairan_id')->nullable()->after('status');
                }
                if (! Schema::hasColumn('pengaduan_bencanas', 'nama_pengamat')) {
                    $table->string('nama_pengamat')->nullable()->after('pengamat_pengairan_id');
                }
                if (! Schema::hasColumn('pengaduan_bencanas', 'no_hp_pengamat')) {
                    $table->string('no_hp_pengamat', 30)->nullable()->after('nama_pengamat');
                }
            });
        }

        if (Schema::hasTable('pengaduan_bencana_tanggapans')) {
            Schema::table('pengaduan_bencana_tanggapans', function (Blueprint $table): void {
                if (! Schema::hasColumn('pengaduan_bencana_tanggapans', 'progres_persen')) {
                    $table->unsignedTinyInteger('progres_persen')->nullable()->after('tindak_lanjut');
                }
                if (! Schema::hasColumn('pengaduan_bencana_tanggapans', 'penjelasan_progres')) {
                    $table->text('penjelasan_progres')->nullable()->after('progres_persen');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduan_bencana_tanggapans')) {
            Schema::table('pengaduan_bencana_tanggapans', function (Blueprint $table): void {
                if (Schema::hasColumn('pengaduan_bencana_tanggapans', 'penjelasan_progres')) {
                    $table->dropColumn('penjelasan_progres');
                }
                if (Schema::hasColumn('pengaduan_bencana_tanggapans', 'progres_persen')) {
                    $table->dropColumn('progres_persen');
                }
            });
        }

        if (Schema::hasTable('pengaduan_bencanas')) {
            Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
                $columns = array_values(array_filter([
                    Schema::hasColumn('pengaduan_bencanas', 'no_hp_pengamat') ? 'no_hp_pengamat' : null,
                    Schema::hasColumn('pengaduan_bencanas', 'nama_pengamat') ? 'nama_pengamat' : null,
                    Schema::hasColumn('pengaduan_bencanas', 'pengamat_pengairan_id') ? 'pengamat_pengairan_id' : null,
                ]));
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
