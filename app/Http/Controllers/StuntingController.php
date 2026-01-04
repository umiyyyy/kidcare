<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stunting;

class StuntingController extends Controller
{
    // Tampilkan halaman form cek stunting
    public function index()
    {
        $data = Stunting::all(); // Ambil semua data dari model Stunting
        return view('stunting.index', compact('data')); // Kirim $data ke view
    }

    // Proses cek stunting
    public function cek(Request $request)
    {
        // Validasi input
        $request->validate([
            'usia_bulan' => 'required|numeric|min:0|max:60',
            'tinggi_badan' => 'required|numeric|min:0',
            'berat_badan' => 'required|numeric|min:0',
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
        ]);

        // Ambil input
        $usia = $request->usia_bulan;
        $tinggi = $request->tinggi_badan;
        $berat = $request->berat_badan;
        $jenis_kelamin = $request->jenis_kelamin;

        // Ambil standar tinggi berdasarkan usia & jenis kelamin
        $standar = $this->getStandarTinggi($usia, $jenis_kelamin);

        // Hitung Z-score sederhana
        $zscore = ($tinggi - $standar['median']) / $standar['sd'];

        // Tentukan status berdasarkan Z-score
        if ($zscore < -3) {
            $status = 'Sangat Stunting';
        } elseif ($zscore < -2) {
            $status = 'Stunting';
        } elseif ($zscore <= 2) {
            $status = 'Normal';
        } else {
            $status = 'Tinggi di atas normal';
        }

        // Simpan hasil di session
        session([
            'usia' => $usia,
            'tinggi' => $tinggi,
            'berat' => $berat,
            'jenis_kelamin' => $jenis_kelamin,
            'status' => $status,
        ]);

        // Redirect ke halaman hasil
        return redirect()->route('stunting.hasil');
    }

    // Halaman form baru (opsional)
    public function create()
    {
        return view('stunting.create'); // pastikan file ada
    }

    // Halaman hasil
    public function hasil()
    {
        $data = session()->only(['usia','tinggi','berat','jenis_kelamin','status']);

        if(empty($data)){
            return redirect()->route('stunting.index')->with('error', 'Silakan isi form terlebih dahulu.');
        }

        return view('stunting.hasil', $data);
    }

    // Fungsi ambil standar tinggi berdasarkan usia & jenis kelamin
    private function getStandarTinggi($usia, $jenis_kelamin)
    {
        // Contoh data sederhana
        $data = [
            'Laki-laki' => [
                0 => ['median'=>49.9, 'sd'=>1.9],
                1 => ['median'=>54.7, 'sd'=>2.1],
                2 => ['median'=>58.4, 'sd'=>2.3],
                3 => ['median'=>61.4, 'sd'=>2.4],
                4 => ['median'=>64.0, 'sd'=>2.5],
                5 => ['median'=>66.7, 'sd'=>2.6],
                // Tambahkan semua bulan sampai 60
            ],
            'Perempuan' => [
                0 => ['median'=>49.1, 'sd'=>1.8],
                1 => ['median'=>53.7, 'sd'=>2.0],
                2 => ['median'=>57.1, 'sd'=>2.2],
                3 => ['median'=>59.8, 'sd'=>2.3],
                4 => ['median'=>62.1, 'sd'=>2.4],
                5 => ['median'=>64.5, 'sd'=>2.5],
                // Tambahkan semua bulan sampai 60
            ],
        ];

        // Jika usia lebih besar dari data, pakai usia maksimal
        if (!isset($data[$jenis_kelamin][$usia])) {
            $usia = max(array_keys($data[$jenis_kelamin]));
        }

        return $data[$jenis_kelamin][$usia];
    }
}
