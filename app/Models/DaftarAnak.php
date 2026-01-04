<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DaftarAnak extends Model
{
    use HasFactory;

    protected $table = 'daftar_anak';

    protected $fillable = [
        'user_id',
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
        // tambah sesuai migrasi kamu
    ];

    // Anak ini milik siapa? → USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Anak ini punya banyak catatan timbangan
    // app/Models/DaftarAnak.php

    public function timbangan() {
        return $this->hasMany(InputTimbangan::class, 'id_anak', 'id');
    }
}

// app/Models/InputTimbangan.php
class InputTimbangan extends Model {
    public function anak() {
        return $this->belongsTo(DaftarAnak::class, 'id_anak', 'id');
    }
}


