<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Embung extends Model
{
    use HasFactory;

    protected $table = 'embungs';

    protected $fillable = [
        'nama_embung',
        'foto_path',
        'daerah_irigasi_id',
        'kabupaten_id',
        'kecamatan_id',
        'kabupaten',
        'kecamatan',
        'desa',
        'volume_tampungan',
        'luas_layanan',
        'luas_genangan',
        'panjang_saluran_m',
        'tipe_konstruksi',
        'tahun_perencanaan',
        'latitude',
        'longitude',
        'sumber_air',
        'tahun_pembangunan',
        'tahun_op_terakhir',
        'kondisi',
        'status_fungsi',
        'status_publikasi',
        'keterangan',
    ];

    protected $casts = [
        'volume_tampungan' => 'float',
        'luas_genangan' => 'float',
        'panjang_saluran_m' => 'float',
        'tahun_perencanaan' => 'integer',
        'tahun_pembangunan' => 'integer',
        'tahun_op_terakhir' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function getLuasLayananAttribute(): ?float
    {
        $value = $this->attributes['luas_genangan'] ?? null;

        return $value === null ? null : (float) $value;
    }

    public function setLuasLayananAttribute(mixed $value): void
    {
        $this->attributes['luas_genangan'] = $value;
    }

    public function daerahIrigasi(): BelongsTo
    {
        return $this->belongsTo(DaerahIrigasi::class);
    }
}
