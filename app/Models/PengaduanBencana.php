<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengaduanBencana extends Model
{
    public const STATUSES = ['diterima', 'diverifikasi', 'diproses', 'selesai'];

    protected $fillable = [
        'nama_pelapor',
        'kontak_pelapor',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'laporan_kerusakan',
        'waktu_kejadian',
        'waktu_pengaduan',
        'status',
        'nama_objek',
        'latitude',
        'longitude',
        'pengamat_pengairan_id',
        'nama_pengamat',
        'no_hp_pengamat',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kejadian' => 'datetime',
            'waktu_pengaduan' => 'datetime',
        ];
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(PengaduanBencanaFoto::class);
    }

    public function tanggapans(): HasMany
    {
        return $this->hasMany(PengaduanBencanaTanggapan::class)->latest();
    }

    public function pengamatPengairan(): BelongsTo
    {
        return $this->belongsTo(PengamatPengairan::class);
    }
}
