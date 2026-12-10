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
        Schema::table('pengaduan_bencanas', function (Blueprint $table) {
            $table->string('nama_objek')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });

        DB::table('pengaduan_bencanas')
            ->where('status', 'baru')
            ->update(['status' => 'diterima']);

        DB::table('pengaduan_bencanas')
            ->whereNotIn('status', ['diterima', 'diverifikasi', 'diproses', 'selesai'])
            ->update(['status' => 'diterima']);

        Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
            $table->string('status')->default('diterima')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan_bencanas', function (Blueprint $table) {
            $table->dropColumn(['nama_objek', 'latitude', 'longitude']);
        });

        DB::table('pengaduan_bencanas')
            ->whereIn('status', ['diterima', 'diverifikasi'])
            ->update(['status' => 'baru']);
    }
};
