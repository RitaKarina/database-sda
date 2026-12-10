<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('riwayat_indeks_pertanamans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('daerah_irigasi_id')->constrained('daerah_irigasis')->cascadeOnDelete();
            $table->integer('tahun');
            $table->decimal('nilai_ip', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['daerah_irigasi_id', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_indeks_pertanamans');
    }
};
