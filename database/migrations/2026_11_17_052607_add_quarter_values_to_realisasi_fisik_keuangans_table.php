<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('realisasi_fisik_keuangans', function (Blueprint $table): void {
            $table->decimal('tw_1_rp', 15, 2)->default(0);
            $table->decimal('tw_2_rp', 15, 2)->default(0);
            $table->decimal('tw_3_rp', 15, 2)->default(0);
            $table->decimal('tw_4_rp', 15, 2)->default(0);
        });

        DB::table('realisasi_fisik_keuangans')
            ->orderBy('id')
            ->chunkById(500, function (Collection $realisasis): void {
                $monthlyValues = DB::table('realisasi_keuangan_bulanans')
                    ->whereIn('realisasi_id', $realisasis->pluck('id'))
                    ->orderBy('id')
                    ->get(['realisasi_id', 'bulan', 'nilai_rp'])
                    ->groupBy('realisasi_id');

                foreach ($realisasis as $realisasi) {
                    $monthlyAmounts = array_fill(1, 12, 0.0);

                    foreach ($monthlyValues->get($realisasi->id, collect()) as $monthlyValue) {
                        $month = (int) $monthlyValue->bulan;

                        if ($month < 1 || $month > 12) {
                            throw new RuntimeException("Bulan realisasi {$month} tidak valid untuk data {$realisasi->id}.");
                        }

                        $monthlyAmounts[$month] = (float) $monthlyValue->nilai_rp;
                    }

                    $tw1 = round($monthlyAmounts[1] + $monthlyAmounts[2] + $monthlyAmounts[3], 2);
                    $tw2 = round($tw1 + $monthlyAmounts[4] + $monthlyAmounts[5] + $monthlyAmounts[6], 2);
                    $tw3 = round($tw2 + $monthlyAmounts[7] + $monthlyAmounts[8] + $monthlyAmounts[9], 2);

                    DB::table('realisasi_fisik_keuangans')
                        ->where('id', $realisasi->id)
                        ->update([
                            'tw_1_rp' => $tw1,
                            'tw_2_rp' => $tw2,
                            'tw_3_rp' => $tw3,
                            'tw_4_rp' => round((float) ($realisasi->realisasi_keuangan_rp ?? 0), 2),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('realisasi_fisik_keuangans', function (Blueprint $table): void {
            $table->dropColumn(['tw_1_rp', 'tw_2_rp', 'tw_3_rp', 'tw_4_rp']);
        });
    }
};
