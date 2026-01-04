<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalImunisasi extends Model
{
    // Nama tabel sesuai database
    protected $table = 'jadwalimunisasi';

    // Primary key sekarang anak_id, non-incrementing
    protected $primaryKey = 'anak_id';
    public $incrementing = false;
    protected $keyType = 'int';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'anak_id', // relasi ke anak
        'hepatitis_b1_status', 'hepatitis_b1_tanggal',
        'polio0_status', 'polio0_tanggal',
        'bcg_status', 'bcg_tanggal',

        'rotavirus1_status', 'rotavirus1_tanggal',
        'pcv1_status', 'pcv1_tanggal',
        'hib1_status', 'hib1_tanggal',

        'hib2_status', 'hib2_tanggal',
        'dtp2_status', 'dtp2_tanggal',
        'polio2_status', 'polio2_tanggal',

        'hib3_status', 'hib3_tanggal',
        'pcv2_status', 'pcv2_tanggal',
        'polio3_status', 'polio3_tanggal',

        'campak_status', 'campak_tanggal',

        'dpt_lanjut_status', 'dpt_lanjut_tanggal',
        'polio_lanjut_status', 'polio_lanjut_tanggal',
        'dpt_hb_hib_lanjut_status', 'dpt_hb_hib_lanjut_tanggal',

        'campak_lanjut_status', 'campak_lanjut_tanggal'
    ];

    // 🔗 Relasi ke Anak
    public function anak()
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }
}