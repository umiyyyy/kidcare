<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nip',
        'nomor_telepon',
        'email',
        'str',
        'foto',
        'institusi',
        'tahun_lulus',
        'posisi',
        'institusi_kerja',
        'periode',
    ];
}
