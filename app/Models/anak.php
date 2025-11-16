<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anak extends Model
{
    use HasFactory;

    protected $table = 'anaks'; // nama tabel di database
    protected $fillable = [
        'user_id',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    // Relasi ke pertumbuhan
    public function pertumbuhans()
    {
        return $this->hasMany(Pertumbuhan::class);
    }
}
