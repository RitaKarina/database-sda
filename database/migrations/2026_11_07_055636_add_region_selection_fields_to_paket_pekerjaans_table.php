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
        Schema::table('paket_pekerjaans', function (Blueprint $table): void {
            $table->json('kabupaten_names')->nullable();
            $table->json('kecamatan_names')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paket_pekerjaans', function (Blueprint $table): void {
            $table->dropColumn(['kabupaten_names', 'kecamatan_names']);
        });
    }
};
