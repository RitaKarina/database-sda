<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RealisasiFisikKeuangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_kegiatan_id',
        'tahun',
        'anggaran_rp',
        'tw_1_rp',
        'tw_2_rp',
        'tw_3_rp',
        'tw_4_rp',
        'realisasi_fisik_persen',
        'realisasi_keuangan_rp',
        'keterangan',
    ];

    protected $casts = [
        'anggaran_rp' => 'float',
        'tw_1_rp' => 'float',
        'tw_2_rp' => 'float',
        'tw_3_rp' => 'float',
        'tw_4_rp' => 'float',
        'realisasi_keuangan_rp' => 'float',
        'realisasi_fisik_persen' => 'float',
    ];

    public function subKegiatan(): BelongsTo
    {
        return $this->belongsTo(SubKegiatan::class);
    }

    public function realisasiKeuanganBulanans(): HasMany
    {
        return $this->hasMany(RealisasiKeuanganBulanan::class, 'realisasi_id');
    }

    /**
     * @param  array<int, int|float|string|null>  $monthlyValues
     * @return array<int, float>
     */
    public static function calculateQuarterTotals(array $monthlyValues): array
    {
        $quarterTotals = [];
        $cumulativeTotal = 0.0;

        foreach (range(1, 4) as $quarter) {
            $firstMonth = ($quarter - 1) * 3 + 1;

            foreach (range($firstMonth, $firstMonth + 2) as $month) {
                $cumulativeTotal += (float) ($monthlyValues[$month] ?? 0);
            }

            $quarterTotals[$quarter] = round($cumulativeTotal, 2);
        }

        return $quarterTotals;
    }

    /**
     * @return array<int, float>
     */
    public function getQuarterTotalsAttribute(): array
    {
        $monthlyValues = $this->realisasiKeuanganBulanans
            ->where('tahun', (int) $this->tahun)
            ->pluck('nilai_rp', 'bulan')
            ->all();

        return self::calculateQuarterTotals($monthlyValues);
    }

    public function getTw1RpAttribute(mixed $value): float
    {
        return $this->quarter_totals[1];
    }

    public function getTw2RpAttribute(mixed $value): float
    {
        return $this->quarter_totals[2];
    }

    public function getTw3RpAttribute(mixed $value): float
    {
        return $this->quarter_totals[3];
    }

    public function getTw4RpAttribute(mixed $value): float
    {
        return $this->quarter_totals[4];
    }

    public function getTotalRealisasiKeuanganRpAttribute(): float
    {
        return $this->quarter_totals[4];
    }

    public function getRealisasiKeuanganPersenAttribute(): float
    {
        $anggaran = (float) $this->anggaran_rp;

        if ($anggaran <= 0) {
            return 0.0;
        }

        return round(($this->total_realisasi_keuangan_rp / $anggaran) * 100, 2);
    }

    public function getSisaAnggaranRpAttribute(): ?float
    {
        if ((float) $this->anggaran_rp <= 0) {
            return null;
        }

        return (float) $this->anggaran_rp - $this->total_realisasi_keuangan_rp;
    }

    public static function formatRupiah(float $nilai): string
    {
        $formatted = number_format($nilai, 2, ',', '.');

        return 'Rp '.rtrim(rtrim($formatted, '0'), ',');
    }
}
