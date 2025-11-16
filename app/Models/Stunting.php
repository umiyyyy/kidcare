<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stunting extends Model
{
    use HasFactory;

    protected $table = 'stuntings';

    protected $fillable = [
        'nama_anak',
        'usia_bulan',
        'tinggi_badan',
        'berat_badan',
        'hasil',
        'catatan',
    ];
}
