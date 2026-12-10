<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bendungan extends Model
{
    use HasFactory;

    protected $table = 'bendungans';

    protected $fillable = [
        'nama_bendungan',
        'foto_path',
        'kabupaten_id',
        'kecamatan',
        'desa',
        'sungai',
        'kapasitas_tampung',
        'tinggi_bendungan',
        'tahun_mulai_operasi',
        'luas_dta_km2',
        'luas_genangan_ha',
        'irigasi_ha',
        'ternak_ekor',
        'air_baku_kk',
        'air_baku_debit_l_dtk',
        'pltm_kw',
        'tahun_rehab',
        'waktu_rehab_mulai',
        'waktu_rehab_selesai',
        'latitude',
        'longitude',
        'kondisi',
        'status_fungsi',
        'status_publikasi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_tampung' => 'float',
            'tinggi_bendungan' => 'float',
            'tahun_mulai_operasi' => 'integer',
            'luas_dta_km2' => 'float',
            'luas_genangan_ha' => 'float',
            'irigasi_ha' => 'float',
            'ternak_ekor' => 'integer',
            'air_baku_kk' => 'integer',
            'air_baku_debit_l_dtk' => 'float',
            'pltm_kw' => 'float',
            'tahun_rehab' => 'integer',
            'waktu_rehab_mulai' => 'date',
            'waktu_rehab_selesai' => 'date',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function getKelengkapanDataAttribute(): int
    {
        $fieldsToTrack = [
            'nama_bendungan',
            'kabupaten_id',
            'kecamatan',
            'desa',
            'sungai',
            'kapasitas_tampung',
            'tinggi_bendungan',
            'tahun_mulai_operasi',
            'luas_dta_km2',
            'luas_genangan_ha',
            'irigasi_ha',
            'ternak_ekor',
            'air_baku_kk',
            'air_baku_debit_l_dtk',
            'pltm_kw',
            'tahun_rehab',
            'waktu_rehab_mulai',
            'waktu_rehab_selesai',
            'latitude',
            'longitude',
            'kondisi',
            'status_fungsi',
            'keterangan',
        ];
        $filledFields = 0;

        foreach ($fieldsToTrack as $field) {
            $value = $this->attributes[$field] ?? null;

            if (! is_null($value) && $value !== '' && $value !== '[]' && $value !== []) {
                $filledFields++;
            }
        }

        return (int) round(($filledFields / count($fieldsToTrack)) * 100);
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class);
    }
}
