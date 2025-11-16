<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak.index'); // tampilkan form kontak
    }

    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subjek' => 'nullable|string|max:150',
            'pesan' => 'required|string',
        ]);

        // simpan ke database
        DB::table('kontak')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // redirect dengan pesan sukses
        return redirect()->route('kontak.index')->with('success', 'Pesan Anda berhasil dikirim!');
    }
}
