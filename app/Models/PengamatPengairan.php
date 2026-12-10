<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengamatPengairan extends Model
{
    protected $fillable = [
        'nama_wilayah',
        'nama_pengamat',
        'no_hp',
        'daerah_irigasi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function kecamatans(): HasMany
    {
        return $this->hasMany(PengamatPengairanKecamatan::class);
    }
}
