<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertumbuhan;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;

class GrafikController extends Controller
{
    public function index()
    {
        // Ambil data anak milik user login
        $anak = Anak::where('user_id', Auth::id())->first();

        // Jika belum ada data anak → kirim Collection kosong
        if (!$anak) {
            return view('grafik.index', [
                'data' => collect(), // ✅ bukan array []
                'anak' => null
            ]);
        }

        // Ambil semua data pertumbuhan anak
        $data = Pertumbuhan::where('anak_id', $anak->id)
            ->orderBy('tanggal_ukur', 'asc')
            ->get(['tanggal_ukur', 'berat_badan', 'tinggi_badan']);

        // ✅ pastikan $data selalu Collection
        if (!($data instanceof \Illuminate\Support\Collection)) {
            $data = collect($data);
        }

        return view('grafik.index', compact('data', 'anak'));
    }
}
