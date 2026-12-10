<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanBencanaTanggapan extends Model
{
    protected $fillable = [
        'pengaduan_bencana_id',
        'status',
        'keterangan',
        'tindak_lanjut',
        'user_id',
        'progres_persen',
        'penjelasan_progres',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'progres_persen' => 'integer',
        ];
    }

    public function pengaduanBencana(): BelongsTo
    {
        return $this->belongsTo(PengaduanBencana::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
