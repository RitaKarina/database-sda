<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iksi_riwayats', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('daerah_irigasi_id')->constrained('daerah_irigasis')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->decimal('nilai', 5, 2);
            $table->timestamps();
            $table->unique(['daerah_irigasi_id', 'tahun']);
        });

        $now = now();
        $records = DB::table('daerah_irigasis')
            ->select('id', 'tahun_dokumen_perencanaan', 'iksi')
            ->whereNotNull('iksi')
            ->get();
        $rows = [];

        foreach ($records as $record) {
            $year = filter_var($record->tahun_dokumen_perencanaan, FILTER_VALIDATE_INT);
            $value = $record->iksi;

            if ($year === false || $year < 2019 || $year > 2035 || ! is_numeric($value) || $value < 0 || $value > 100) {
                continue;
            }

            $rows[] = [
                'daerah_irigasi_id' => $record->id,
                'tahun' => $year,
                'nilai' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('iksi_riwayats')->insert($chunk);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('iksi_riwayats');
    }
};
