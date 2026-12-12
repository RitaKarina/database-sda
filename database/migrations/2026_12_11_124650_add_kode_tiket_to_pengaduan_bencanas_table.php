<?php

use App\Models\PengaduanBencana;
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
        Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
            $table->string('kode_tiket', 32)->nullable()->unique()->after('id');
        });

        $ids = DB::table('pengaduan_bencanas')->whereNull('kode_tiket')->pluck('id');

        foreach ($ids as $id) {
            DB::table('pengaduan_bencanas')
                ->where('id', $id)
                ->update(['kode_tiket' => PengaduanBencana::generateUniqueKodeTiket()]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan_bencanas', function (Blueprint $table): void {
            $table->dropUnique(['kode_tiket']);
            $table->dropColumn('kode_tiket');
        });
    }
};
