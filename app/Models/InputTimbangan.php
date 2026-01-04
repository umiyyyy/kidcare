<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputTimbangan extends Model
{
    use HasFactory;

    protected $table = 'input_timbangan';

    protected $fillable = [
        'id_anak',           // 🔥 KUNCI GRAFIK
        'nama_anak',         // ✅ untuk kader
        'jenis_kelamin',
        'usia',
        'tanggal_lahir',
        'tanggal_timbang',
        'berat_badan',
        'tinggi_badan',
        'lingkar_lengan',
        'lingkar_kepala'
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class, 'id_anak');
    }
}
