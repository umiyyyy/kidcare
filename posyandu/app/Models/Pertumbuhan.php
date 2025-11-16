<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertumbuhan extends Model
{
    use HasFactory;

    protected $table = 'pertumbuhans';
    protected $fillable = [
        'anak_id',
        'berat_badan',
        'tinggi_badan',
        'tanggal_ukur',
    ];

    // Relasi ke anak
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}
