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
        Schema::table('permintaan_datas', function (Blueprint $table) {
            $table->string('lampiran_data_diberikan_path')->nullable();
            $table->string('lampiran_data_diberikan_nama_asli')->nullable();
            $table->unsignedBigInteger('lampiran_data_diberikan_ukuran')->nullable();
            $table->text('keterangan')->nullable();
        });

        DB::table('permintaan_datas')
            ->whereNull('permintaan_data')
            ->update(['permintaan_data' => DB::raw('kebutuhan_data')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permintaan_datas', function (Blueprint $table) {
            $table->dropColumn([
                'lampiran_data_diberikan_path',
                'lampiran_data_diberikan_nama_asli',
                'lampiran_data_diberikan_ukuran',
                'keterangan',
            ]);
        });
    }
};
