<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanBencanaFoto extends Model
{
    protected $fillable = [
        'pengaduan_bencana_id',
        'path',
        'nama_asli',
        'ukuran',
    ];

    public function pengaduanBencana(): BelongsTo
    {
        return $this->belongsTo(PengaduanBencana::class);
    }
}
