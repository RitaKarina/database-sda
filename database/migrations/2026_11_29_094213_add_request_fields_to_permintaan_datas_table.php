<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permintaan_datas', function (Blueprint $table): void {
            $table->text('permintaan_data')->nullable();
            $table->text('data_diberikan')->nullable();
            $table->string('pengelola_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('permintaan_datas')
            ->whereNotNull('permintaan_data')
            ->orWhereNotNull('data_diberikan')
            ->orWhereNotNull('pengelola_data')
            ->exists()) {
            throw new RuntimeException('Tidak dapat membatalkan migration: kolom Permintaan Data berisi data.');
        }

        Schema::table('permintaan_datas', function (Blueprint $table): void {
            $table->dropColumn(['permintaan_data', 'data_diberikan', 'pengelola_data']);
        });
    }
};
