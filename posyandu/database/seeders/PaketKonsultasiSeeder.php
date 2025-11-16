<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaketKonsultasi;

class PaketKonsultasiSeeder extends Seeder
{
    public function run(): void
    {
        PaketKonsultasi::create([
            'nama_paket' => 'Konsultasi Dasar',
            'deskripsi' => 'Chat selama 15 menit dengan bidan.',
            'durasi' => 15,
            'harga' => 15000,
        ]);

        PaketKonsultasi::create([
            'nama_paket' => 'Konsultasi Lanjutan',
            'deskripsi' => 'Chat + voice note selama 30 menit.',
            'durasi' => 30,
            'harga' => 30000,
        ]);

        PaketKonsultasi::create([
            'nama_paket' => 'Konsultasi Premium',
            'deskripsi' => 'Chat + video call selama 45 menit.',
            'durasi' => 45,
            'harga' => 50000,
        ]);
    }
}
