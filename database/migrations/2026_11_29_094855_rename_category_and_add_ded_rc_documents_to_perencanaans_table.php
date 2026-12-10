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
        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->renameColumn('kategori_perencanaan', 'sumber_dana');
        });

        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->string('dokumen_ded_path')->nullable();
            $table->string('dokumen_ded_nama')->nullable();
            $table->string('dokumen_rc_path')->nullable();
            $table->string('dokumen_rc_nama')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('perencanaans')
            ->whereNotNull('dokumen_ded_path')
            ->orWhereNotNull('dokumen_ded_nama')
            ->orWhereNotNull('dokumen_rc_path')
            ->orWhereNotNull('dokumen_rc_nama')
            ->exists()) {
            throw new RuntimeException('Tidak dapat membatalkan migration: dokumen DED/RC sudah tersimpan.');
        }

        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->dropColumn([
                'dokumen_ded_path',
                'dokumen_ded_nama',
                'dokumen_rc_path',
                'dokumen_rc_nama',
            ]);
        });

        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->renameColumn('sumber_dana', 'kategori_perencanaan');
        });
    }
};
