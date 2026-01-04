<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SupabaseService;
use App\Models\Konsultasi;
use App\Models\Chat;

class KonsultasiController extends Controller
{
    protected $supabase;

    public function __construct(SupabaseService $supabase)
    {
        $this->supabase = $supabase;
    }

    // 1. Daftar paket konsultasi
    public function index()
    {
        $paket = $this->supabase->getPaketKonsultasi();
        return view('konsultasi.index', compact('paket'));
    }

    // 2. Pilih paket
    public function pilihPaket($id)
    {
        $paket = $this->supabase->getPaketById($id);

        if (!$paket) {
            return redirect()
                ->route('konsultasi.index')
                ->with('error', 'Paket tidak ditemukan');
        }

        return view('konsultasi.pilih', compact('paket'));
    }

    // 3. Pembayaran (buat konsultasi + Midtrans)
    public function pembayaran(Request $request)
    {
        $request->validate([
            'paket_id' => 'required'
        ]);

        $paket = $this->supabase->getPaketById($request->paket_id);
        if (!$paket) {
            return back()->with('error', 'Paket tidak ditemukan');
        }

        // SIMPAN KONSULTASI
        $konsultasi = Konsultasi::create([
            'user_id'  => Auth::id(),
            'paket_id' => $request->paket_id,
            'status'   => 'pending',
        ]);

        // MIDTRANS
        \Midtrans\Config::$serverKey    = config('midtrans.serverKey');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => 'KONSULTASI-' . $konsultasi->id,
                'gross_amount' => $paket['harga'],
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
            ],
        ];

        $snapUrl = \Midtrans\Snap::createTransaction($params)->redirect_url;

        return redirect($snapUrl);
    }

    // 4. HALAMAN CHAT (SUDAH BENAR SEKARANG)
    public function chat($id)
    {
        $konsultasi = Konsultasi::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $chat = Chat::where('konsultasi_id', $konsultasi->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('konsultasi.chat', compact('konsultasi', 'chat'));
    }

    // 5. KIRIM CHAT
    public function sendChat(Request $request)
    {
        $request->validate([
            'konsultasi_id' => 'required|exists:konsultasis,id',
            'message'       => 'required|string'
        ]);

        Chat::create([
            'konsultasi_id' => $request->konsultasi_id,
            'sender_id'     => Auth::id(),
            'message'       => $request->message,
        ]);

        return redirect()->back();
    }
}
