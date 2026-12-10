<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatIndeksPertanaman extends Model
{
    protected $table = 'riwayat_indeks_pertanamans';

    protected $fillable = [
        'daerah_irigasi_id',
        'tahun',
        'nilai_ip',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'nilai_ip' => 'float',
        ];
    }

    public function daerahIrigasi(): BelongsTo
    {
        return $this->belongsTo(DaerahIrigasi::class);
    }
}
