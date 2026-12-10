<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IksiRiwayat extends Model
{
    protected $table = 'iksi_riwayats';

    protected $fillable = [
        'tahun',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'nilai' => 'float',
        ];
    }

    public function daerahIrigasi(): BelongsTo
    {
        return $this->belongsTo(DaerahIrigasi::class);
    }
}
