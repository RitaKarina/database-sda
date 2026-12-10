<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengamatPengairanKecamatan extends Model
{
    protected $fillable = [
        'pengamat_pengairan_id',
        'kecamatan',
        'kabupaten',
    ];

    public function pengamatPengairan(): BelongsTo
    {
        return $this->belongsTo(PengamatPengairan::class);
    }
}
