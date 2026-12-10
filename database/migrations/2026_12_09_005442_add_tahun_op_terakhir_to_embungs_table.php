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
            $table->integer('tahun_op_terakhir')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('embungs', function (Blueprint $table) {
            $table->dropColumn('tahun_op_terakhir');
        });
    }
};
