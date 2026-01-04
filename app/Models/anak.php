<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'usia',
        'nama_anak',
        'jenis_kelamin',
        'tanggal_lahir',
        'berat_badan',
        'tinggi_badan',
        'foto'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relasi ke tabel gizi
    public function gizi()
    {
        return $this->hasOne(Gizi::class, 'anak_id');
    }

    // ✅ Relasi ke tabel kunjungan
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'anak_id');
    }
    public function timbangan()
{
    return $this->hasMany(InputTimbangan::class, 'id_anak');
}
}
