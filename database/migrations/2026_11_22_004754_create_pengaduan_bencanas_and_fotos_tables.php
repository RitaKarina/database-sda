<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan_bencanas', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_pelapor');
            $table->string('kontak_pelapor', 20);
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->text('laporan_kerusakan');
            $table->dateTime('waktu_kejadian');
            $table->dateTime('waktu_pengaduan');
            $table->string('status')->default('baru')->index();
            $table->timestamps();
        });

        Schema::create('pengaduan_bencana_fotos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengaduan_bencana_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('nama_asli');
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan_bencana_fotos');
        Schema::dropIfExists('pengaduan_bencanas');
    }
};
