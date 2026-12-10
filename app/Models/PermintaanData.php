<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanData extends Model
{
    public const STATUSES = ['baru', 'diproses', 'selesai'];

    protected $table = 'permintaan_datas';

    protected $fillable = [
        'pemohon_data',
        'kebutuhan_data',
        'permintaan_data',
        'data_diberikan',
        'pengelola_data',
        'tanggal',
        'lampiran_path',
        'lampiran_nama_asli',
        'lampiran_ukuran',
        'lampiran_data_diberikan_path',
        'lampiran_data_diberikan_nama_asli',
        'lampiran_data_diberikan_ukuran',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
