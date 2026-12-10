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
        foreach (['daerah_irigasis', 'embungs', 'bendungans'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('status_publikasi')->default('draft')->after('status_fungsi');
            });

            DB::table($tableName)->update(['status_publikasi' => 'publik']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['daerah_irigasis', 'embungs', 'bendungans'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('status_publikasi');
            });
        }
    }
};
