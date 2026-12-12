<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengaduanBencana extends Model
{
    public const STATUSES = ['diterima', 'diverifikasi', 'diproses', 'selesai'];

    private const TICKET_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'kode_tiket',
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

    protected static function booted(): void
    {
        static::creating(function (PengaduanBencana $pengaduan): void {
            if (! is_string($pengaduan->kode_tiket) || trim($pengaduan->kode_tiket) === '') {
                $pengaduan->kode_tiket = self::generateUniqueKodeTiket();
            }
        });
    }

    public static function generateUniqueKodeTiket(): string
    {
        $alphabet = self::TICKET_ALPHABET;
        $maxIndex = strlen($alphabet) - 1;

        do {
            $randomPart = '';
            for ($i = 0; $i < 8; $i++) {
                $randomPart .= $alphabet[random_int(0, $maxIndex)];
            }
            $code = 'ADU-'.$randomPart;
        } while (self::query()->where('kode_tiket', $code)->exists());

        return $code;
    }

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
