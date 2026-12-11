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
        Schema::create('pengaduan_bencana_tanggapans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengaduan_bencana_id')->constrained('pengaduan_bencanas')->cascadeOnDelete();
            $table->string('status');
            $table->text('keterangan');
            $table->text('tindak_lanjut')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['pengaduan_bencana_id', 'created_at'], 'pengaduan_bencana_tanggapans_created_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan_bencana_tanggapans');
    }
};
