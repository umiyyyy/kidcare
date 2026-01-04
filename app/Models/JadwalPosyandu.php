<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPosyandu extends Model
{
    protected $table = 'jadwal_posyandu';
    protected $fillable = [
        'tanggal_kegiatan',
        'waktu',
        'lokasi',
        'kegiatan_1',
        'kegiatan_2',
        'kegiatan_3',
        'kegiatan_4',
        
    ];
}
