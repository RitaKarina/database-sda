<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealisasiKeuanganBulanan extends Model
{
    public const NAMA_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    protected $fillable = [
        'realisasi_id',
        'bulan',
        'tahun',
        'nilai_rp',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'nilai_rp' => 'float',
    ];

    public function realisasi(): BelongsTo
    {
        return $this->belongsTo(RealisasiFisikKeuangan::class, 'realisasi_id');
    }
}
