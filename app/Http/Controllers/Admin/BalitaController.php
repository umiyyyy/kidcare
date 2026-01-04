<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BalitaController extends Controller
{
    protected $supabaseUrl;
    protected $supabaseKey;

    public function __construct()
    {
        $this->supabaseUrl = env('SUPABASE_URL') . '/rest/v1/anaks';
        $this->supabaseKey = env('SUPABASE_ANON_KEY');
    }

    protected function headers()
    {
        return [
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type' => 'application/json'
        ];
    }

    // ===============================
    // Daftar Balita
    // ===============================
    public function kelolaAnak()
    {
        $response = Http::withHeaders($this->headers())->get($this->supabaseUrl);

        if ($response->failed()) {
            return redirect()->back()->with('error', 'Gagal mengambil data balita.');
        }

        $anaks = $response->json();
        return view('admin.kelolaanak', compact('anaks'));
    }

    // ===============================
    // Tambah Balita
    // ===============================
    public function create()
    {
        return view('admin.tambah_profil');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'berat_badan' => 'required|numeric|min:0',
            'tinggi_badan' => 'required|numeric|min:0',
        ]);

        $data = [
            'nama_anak' => $request->nama_anak,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan
        ];

        $response = Http::withHeaders($this->headers())->post($this->supabaseUrl, $data);

        if ($response->failed()) {
            return redirect()->back()->with('error', 'Gagal menambahkan balita.');
        }

        return redirect()->route('anak.index')->with('success', 'Profil balita berhasil ditambahkan.');
    }

    // ===============================
    // Edit Balita
    // ===============================
    public function edit($id)
    {
        $response = Http::withHeaders($this->headers())->get($this->supabaseUrl . "?id=eq.$id");

        if ($response->failed() || empty($response->json())) {
            return redirect()->back()->with('error', 'Balita tidak ditemukan.');
        }

        $anak = $response->json()[0];
        return view('admin.anakedit', compact('anak'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nama_anak' => 'required|string|max:255',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|in:L,P',
        'berat_badan' => 'nullable|numeric',
        'tinggi_badan' => 'required|numeric',
    ]);

    $data = [
        'nama_anak' => $request->nama_anak,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'berat_badan' => $request->berat_badan ?? 0, // jika null, pakai 0
        'tinggi_badan' => $request->tinggi_badan,
    ];

    \DB::table('anaks')->where('id', $id)->update($data);

    return redirect()->route('anak.index')->with('success', 'Data balita berhasil diperbarui.');
}

    // ===============================
    // Hapus Balita
    // ===============================
    public function destroy($id)
    {
        $response = Http::withHeaders($this->headers())->delete($this->supabaseUrl . "?id=eq.$id");

        if ($response->failed()) {
            return redirect()->back()->with('error', 'Gagal menghapus data balita.');
        }

        return redirect()->route('anak.index')->with('success', 'Data balita berhasil dihapus.');
    }
}
