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
        foreach ([
            'embungs',
            'bendungans',
            'perencanaans',
            'paket_pekerjaans',
            'realisasi_fisik_keuangans',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('foto_path')->nullable();
            });
        }

        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->string('dokumen_pdf_path')->nullable();
            $table->text('dokumen_pdf_nama_asli')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perencanaans', function (Blueprint $table): void {
            $table->dropColumn(['foto_path', 'dokumen_pdf_path', 'dokumen_pdf_nama_asli']);
        });

        foreach ([
            'embungs',
            'bendungans',
            'paket_pekerjaans',
            'realisasi_fisik_keuangans',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('foto_path');
            });
        }
    }
};
