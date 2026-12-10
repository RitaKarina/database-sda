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
        Schema::table('embungs', function (Blueprint $table) {
            $table->foreignId('daerah_irigasi_id')
                ->nullable()
                ->after('nama_embung')
                ->constrained('daerah_irigasis')
                ->nullOnDelete();
            $table->decimal('panjang_saluran_m', 12, 2)->nullable();
            $table->string('tipe_konstruksi')->nullable();
            $table->unsignedSmallInteger('tahun_perencanaan')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('embungs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('daerah_irigasi_id');
            $table->dropColumn([
                'panjang_saluran_m',
                'tipe_konstruksi',
                'tahun_perencanaan',
                'latitude',
                'longitude',
            ]);
        });
    }
};
