<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketKonsultasi;
use App\Models\Konsultasi;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    // tampilkan daftar paket
    public function index()
    {
        $paket = PaketKonsultasi::all();
        return view('konsultasi.index', compact('paket'));
    }

    // pilih paket → form pembayaran
    public function pilihPaket($id)
    {
        $paket = PaketKonsultasi::findOrFail($id);
        return view('konsultasi.pilih', compact('paket'));
    }

    // proses pembayaran (dummy / simulasi)
    public function bayar(Request $request)
    {
        $konsultasi = Konsultasi::create([
            'user_id' => Auth::id(),
            'paket_id' => $request->paket_id,
            'status' => 'paid'
        ]);

        return redirect()->route('konsultasi.chat', $konsultasi->id);
    }

    // halaman chat
    public function chat($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);
        $chat = Chat::where('konsultasi_id', $id)->get();

        return view('konsultasi.chat', compact('konsultasi', 'chat'));
    }

    // kirim chat
    public function sendChat(Request $request)
    {
        Chat::create([
            'konsultasi_id' => $request->konsultasi_id,
            'sender' => 'user',
            'message' => $request->message
        ]);

        return back();
    }
}
