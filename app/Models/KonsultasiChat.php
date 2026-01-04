<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KonsultasiChat extends Model
{
    protected $fillable = [
        'konsultasi_id',
        'sender_id',
        'message',
    ];

    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class);
    }
}

