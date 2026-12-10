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
        Schema::table('bendungans', function (Blueprint $table) {
            $table->string('desa')->nullable();
            $table->decimal('luas_dta_km2', 12, 2)->nullable();
            $table->decimal('luas_genangan_ha', 15, 2)->nullable();
            $table->decimal('irigasi_ha', 15, 2)->nullable();
            $table->unsignedInteger('ternak_ekor')->nullable();
            $table->unsignedInteger('air_baku_kk')->nullable();
            $table->decimal('air_baku_debit_l_dtk', 12, 2)->nullable();
            $table->decimal('pltm_kw', 12, 2)->nullable();
            $table->unsignedSmallInteger('tahun_rehab')->nullable();
            $table->date('waktu_rehab_mulai')->nullable();
            $table->date('waktu_rehab_selesai')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bendungans', function (Blueprint $table) {
            $table->dropColumn([
                'desa',
                'luas_dta_km2',
                'luas_genangan_ha',
                'irigasi_ha',
                'ternak_ekor',
                'air_baku_kk',
                'air_baku_debit_l_dtk',
                'pltm_kw',
                'tahun_rehab',
                'waktu_rehab_mulai',
                'waktu_rehab_selesai',
                'latitude',
                'longitude',
            ]);
        });
    }
};
