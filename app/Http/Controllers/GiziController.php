<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiziController extends Controller
{
    public function index()
    {
        // Contoh data menu gizi
        $menus = [
            [
                'nama' => 'Bubur Ayam Sehat',
                'deskripsi' => 'Bubur ayam dengan sayur dan telur rebus, tinggi protein.',
                'kalori' => 250,
                'gambar' => 'https://images.unsplash.com/photo-1606755962773-0e6fe7a212ef?auto=format&fit=crop&w=500&q=80'
            ],
            [
                'nama' => 'Sup Sayur Bayam',
                'deskripsi' => 'Sayur bayam dan jagung manis, kaya zat besi.',
                'kalori' => 180,
                'gambar' => 'https://images.unsplash.com/photo-1584270354949-c26b0e21cd26?auto=format&fit=crop&w=500&q=80'
            ],
            [
                'nama' => 'Nasi Merah dan Ikan Bakar',
                'deskripsi' => 'Sumber karbohidrat kompleks dan protein tinggi.',
                'kalori' => 400,
                'gambar' => 'https://images.unsplash.com/photo-1613145993486-eca7d5cb1c2e?auto=format&fit=crop&w=500&q=80'
            ],
        ];

        return view('gizi.index', compact('menus'));
    }
}
