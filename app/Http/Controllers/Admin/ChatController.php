<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Menampilkan halaman konsultasi
    public function index()
    {
        $consultations = [
            ['id'=>1, 'nama'=>'Ani', 'pesan'=>'Konsultasi pertumbuhan anak', 'tanggal'=>'12/11/2024'],
            ['id'=>2, 'nama'=>'Budi', 'pesan'=>'Cara menambah berat badan anak', 'tanggal'=>'14/11/2024'],
        ];

        return view('admin.konsultasi', compact('consultations'));
    }

    // Kirim pesan admin (simulasi)
    public function send(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'pesan' => 'required|string',
        ]);

        return redirect()->route('admin.konsultasi.index')->with('success','Pesan terkirim!');
    }
}
