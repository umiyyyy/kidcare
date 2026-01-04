<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use Illuminate\Http\Request;

class DataController extends Controller
{
    // Cek API jalan
    public function debug()
    {
        return response()->json(['status'=>'API OK']);
    }

    // Ambil semua pesan
    public function index()
    {
        return response()->json(Pesan::all(), 200);
    }

    // Simpan pesan baru
    public function store(Request $request)
    {
        $data = Pesan::create($request->only('judul','isi'));
        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ], 201);
    }
}
