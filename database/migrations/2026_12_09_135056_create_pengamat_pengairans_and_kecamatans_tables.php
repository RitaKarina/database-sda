<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengamat_pengairans')) {
            Schema::create('pengamat_pengairans', function (Blueprint $table): void {
                $table->id();
                $table->string('nama_wilayah');
                $table->string('nama_pengamat');
                $table->string('no_hp', 30)->nullable();
                $table->text('daerah_irigasi')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengamat_pengairan_kecamatans')) {
            Schema::create('pengamat_pengairan_kecamatans', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('pengamat_pengairan_id')
                    ->constrained('pengamat_pengairans')
                    ->cascadeOnDelete();
                $table->string('kecamatan');
                $table->string('kabupaten');
                $table->timestamps();
                $table->unique(
                    ['pengamat_pengairan_id', 'kecamatan', 'kabupaten'],
                    'pengamat_kecamatan_unique',
                );
            });
        }

        if (Schema::hasTable('pengaduan_bencanas')
            && Schema::hasColumn('pengaduan_bencanas', 'pengamat_pengairan_id')) {
            Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
                $table->foreign('pengamat_pengairan_id')
                    ->references('id')
                    ->on('pengamat_pengairans')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduan_bencanas') && Schema::hasColumn('pengaduan_bencanas', 'pengamat_pengairan_id')) {
            Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
                $table->dropForeign(['pengamat_pengairan_id']);
            });
        }
        Schema::dropIfExists('pengamat_pengairan_kecamatans');
        Schema::dropIfExists('pengamat_pengairans');
    }
};
