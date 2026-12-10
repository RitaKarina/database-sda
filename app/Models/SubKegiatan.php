<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubKegiatan extends Model
{
    use HasFactory;

    protected $table = 'sub_kegiatans';

    protected $guarded = ['id'];

    protected $casts = [
        'kabupaten_names' => 'array',
        'kecamatan_names' => 'array',
    ];

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class);
    }

    public function getKabupatenLabelAttribute(): string
    {
        $names = $this->kabupaten_names;

        if (is_array($names) && $names !== []) {
            return implode(', ', $names);
        }

        return $this->kabupaten?->nama_kabupaten ?? '-';
    }

    public function getKecamatanLabelAttribute(): string
    {
        $names = $this->kecamatan_names;

        return is_array($names) && $names !== [] ? implode(', ', $names) : '-';
    }

    public function daerahIrigasi()
    {
        return $this->belongsTo(DaerahIrigasi::class);
    }

    public function embung()
    {
        return $this->belongsTo(Embung::class);
    }

    public function realisasis(): HasMany
    {
        return $this->hasMany(RealisasiFisikKeuangan::class);
    }
}
