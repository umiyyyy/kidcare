<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketKonsultasi extends Model
{
    protected $table = 'paket_konsultasis';

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'durasi',
        'harga',
    ];
}
