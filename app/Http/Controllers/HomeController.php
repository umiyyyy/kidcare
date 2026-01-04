<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Anak;
use App\Models\JadwalPosyandu;

class HomeController extends Controller
{
    /**
     * Halaman landing publik (tamu)
     */
    public function index()
    {
        $anak = collect([]);
        return view('landing', compact('anak'));
    }

    /**
     * Redirect dashboard berdasarkan role setelah login
     */
    public function redirectByRole()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'kader') {
            return redirect()->route('home.kader');
        }

        $anak = Anak::with(['gizi'])
            ->where('user_id', $user->id)
            ->orderBy('nama_anak', 'asc')
            ->paginate(10);

        return view('landing', compact('anak'));
    }

    /**
     * Halaman home untuk Kader
     */
    public function homeKader()
    {
        if (!Auth::check() || Auth::user()->role !== 'kader') {
            abort(403);
        }

        $userId = Auth::id();

        try {
            // ✅ Cache data anak selama 2 menit
            $anak = Cache::remember("anak_kader_{$userId}", 120, function () use ($userId) {
                return Anak::query()
                    ->select('id', 'nama_anak', 'tanggal_lahir', 'user_id')
                    ->with(['gizi:id,anak_id,berat_badan,tinggi_badan'])
                    ->where('user_id', $userId)
                    ->orderBy('nama_anak', 'asc')
                    ->get();
            });

            // ✅ Cache jadwal posyandu selama 2 menit
            $jadwal = Cache::remember("jadwal_kader", 120, function () {
    return JadwalPosyandu::query()
        ->select(
            'id',
            'tanggal_kegiatan',
            'lokasi',
            'waktu',
            'kegiatan_1',
            'kegiatan_2',
            'kegiatan_3',
            'kegiatan_4'
        )
        ->orderBy('tanggal_kegiatan', 'asc')
        ->first();
});


            \Log::info("✅ Data cache dimuat cepat untuk kader {$userId}");

        } catch (\Exception $e) {
            \Log::error('Error ambil data: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }

        return view('home', compact('anak', 'jadwal'));
    }
}
