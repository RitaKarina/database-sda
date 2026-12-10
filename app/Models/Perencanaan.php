<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perencanaan extends Model
{
    use HasFactory;

    public const SUMBER_DANA_OPTIONS = ['APBD', 'APBN', 'DAK', 'Inpres'];

    protected $fillable = [
        'usulan_kegiatan',
        'foto_path',
        'dokumen_pdf_path',
        'dokumen_pdf_nama_asli',
        'dokumen_ded_path',
        'dokumen_ded_nama',
        'dokumen_rc_path',
        'dokumen_rc_nama',
        'status_ded',
        'status_rc',
        'sumber_dana',
        'tahun_perencanaan',
    ];
}
