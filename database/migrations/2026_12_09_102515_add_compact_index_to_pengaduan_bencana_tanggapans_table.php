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
        if (
            Schema::hasTable('pengaduan_bencana_tanggapans')
            && ! Schema::hasIndex('pengaduan_bencana_tanggapans', ['pengaduan_bencana_id', 'created_at'])
        ) {
            Schema::table('pengaduan_bencana_tanggapans', function (Blueprint $table): void {
                $table->index(
                    ['pengaduan_bencana_id', 'created_at'],
                    'pengaduan_bencana_tanggapans_created_idx'
                );
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (
            Schema::hasTable('pengaduan_bencana_tanggapans')
            && Schema::hasIndex(
                'pengaduan_bencana_tanggapans',
                'pengaduan_bencana_tanggapans_created_idx'
            )
        ) {
            Schema::table('pengaduan_bencana_tanggapans', function (Blueprint $table): void {
                $table->dropIndex('pengaduan_bencana_tanggapans_created_idx');
            });
        }
    }
};
