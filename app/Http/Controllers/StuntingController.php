<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StuntingController extends Controller
{
    public function index()
    {
        return view('stunting.cek-stunting');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'umur' => 'required|numeric|min:0',
            'tinggi_badan' => 'required|numeric|min:0',
        ]);

        $umur = $request->umur;
        $tinggi = $request->tinggi_badan;

        // 📏 Logika sederhana (contoh perkiraan WHO)
        $standar = [
            0 => 49,  // bayi baru lahir
            1 => 75,
            2 => 87,
            3 => 96,
            4 => 103,
            5 => 110,
        ];

        $standar_tinggi = $standar[min(5, $umur)] ?? 100;
        $hasil = $tinggi < ($standar_tinggi - 5) ? 'Stunting' : 'Normal';

        return view('stunting.cek-stunting', compact('umur', 'tinggi', 'hasil'));
    }
}
