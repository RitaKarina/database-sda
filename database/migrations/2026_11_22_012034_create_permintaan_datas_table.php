<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_datas', function (Blueprint $table): void {
            $table->id();
            $table->string('pemohon_data');
            $table->text('kebutuhan_data');
            $table->date('tanggal');
            $table->string('lampiran_path')->nullable();
            $table->string('lampiran_nama_asli')->nullable();
            $table->unsignedBigInteger('lampiran_ukuran')->nullable();
            $table->string('status')->default('baru')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_datas');
    }
};
