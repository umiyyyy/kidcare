<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'bidan_id',
        'status',
    ];

    public function chats()
    {
        return $this->hasMany(KonsultasiChat::class);
    }



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }
}
