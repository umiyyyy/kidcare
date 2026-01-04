<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\JadwalPosyandu;
use Carbon\Carbon;

class JadwalController extends Controller
{
    private string $supabaseUrl;
    private string $supabaseKey;

    public function __construct()
    {
        $this->middleware('auth');

        // ==========================
        // Ambil dari config, bukan langsung env()
        // ==========================
        $this->supabaseUrl = config('services.supabase.url');
        $this->supabaseKey = config('services.supabase.service_key');
    }

    public function kelola()
    {
        $response = Http::withHeaders([
            'apikey'        => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
        ])->get($this->supabaseUrl . '/rest/v1/jadwal_posyandu', [
            'select' => '*'
        ]);

        $jadwals = $response->json();
        return view('kelolajadwalposyandu', compact('jadwals'));
    }

    public function create()
    {
        return view('tambahjadwal');
    }

    // ==========================
    // STORE DATA KE SUPABASE
    // ==========================
    public function store(Request $request)
{
    $request->validate([
        'tanggal_kegiatan' => 'required|date',
        'waktu'            => 'required|string|max:50',
        'lokasi'           => 'required|string|max:255',
        'kegiatan_1'       => 'nullable|string|max:255',
        'kegiatan_2'       => 'nullable|string|max:255',
        'kegiatan_3'       => 'nullable|string|max:255',
        'kegiatan_4'       => 'nullable|string|max:255',
    ]);

    // ==========================
    // CEK 1 BULAN HANYA 1 DATA
    // ==========================
    $tanggal = Carbon::parse($request->tanggal_kegiatan);
    $awalBulan = $tanggal->startOfMonth()->toDateString();
    $akhirBulan = $tanggal->endOfMonth()->toDateString();

    $cekResponse = Http::withHeaders([
        'apikey'        => $this->supabaseKey,
        'Authorization' => 'Bearer ' . $this->supabaseKey,
    ])->get($this->supabaseUrl . "/rest/v1/jadwal_posyandu", [
        'tanggal_kegiatan' => "gte.$awalBulan",
        'and' => "(tanggal_kegiatan.lte.$akhirBulan)",
        'select' => 'id'
    ]);

    if (!empty($cekResponse->json())) {
        return back()->with('error', 'Jadwal untuk bulan ini sudah ada. Tidak bisa menambah lagi.');
    }

    // ==========================
    // SIMPAN DATA
    // ==========================
    $payload = [
        'tanggal_kegiatan' => $request->tanggal_kegiatan,
        'waktu'            => $request->waktu,
        'lokasi'           => $request->lokasi,
        'kegiatan_1'       => $request->kegiatan_1,
        'kegiatan_2'       => $request->kegiatan_2,
        'kegiatan_3'       => $request->kegiatan_3,
        'kegiatan_4'       => $request->kegiatan_4,
        'created_at'       => now(),
        'updated_at'       => now(),
    ];

    $response = Http::withHeaders([
        'apikey'        => $this->supabaseKey,
        'Authorization' => 'Bearer ' . $this->supabaseKey,
        'Content-Type'  => 'application/json',
        'Prefer'        => 'return=representation',
    ])->post($this->supabaseUrl . '/rest/v1/jadwal_posyandu', $payload);

    if ($response->successful()) {
        // ⚡ Tetap di halaman tambah dengan pesan sukses
        return back()->with('success', '✅ Jadwal berhasil disimpan.');
    }

    return back()->with('error', '❌ Gagal menyimpan: ' . $response->body());
}

    // ==========================
    // UPDATE DATA KE SUPABASE
    // ==========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_kegiatan' => 'required|date',
            'waktu'            => 'required|string|max:50',
            'lokasi'           => 'required|string|max:255',
            'kegiatan_1'       => 'nullable|string|max:255',
            'kegiatan_2'       => 'nullable|string|max:255',
            'kegiatan_3'       => 'nullable|string|max:255',
            'kegiatan_4'       => 'nullable|string|max:255',
        ]);

        $payload = [
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'waktu'            => $request->waktu,
            'lokasi'           => $request->lokasi,
            'kegiatan_1'       => $request->kegiatan_1,
            'kegiatan_2'       => $request->kegiatan_2,
            'kegiatan_3'       => $request->kegiatan_3,
            'kegiatan_4'       => $request->kegiatan_4,
            'updated_at'       => now(),
        ];

        $response = Http::withHeaders([
            'apikey'        => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type'  => 'application/json',
            'Prefer'        => 'return=representation',
        ])->patch($this->supabaseUrl . "/rest/v1/jadwal_posyandu?id=eq.$id", $payload);

        dd($response->status(), $response->body());

        if ($response->successful()) {
            return redirect()->route('jadwal.kelola')->with('success', 'Jadwal berhasil diperbarui');
        }

        return back()->with('error', 'Gagal update: ' . $response->body());
    }

    // ==========================
    // DELETE DATA
    // ==========================
    public function destroy($id)
    {
        $response = Http::withHeaders([
            'apikey'        => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
        ])->delete($this->supabaseUrl . "/rest/v1/jadwal_posyandu?id=eq.$id");

        return redirect()->route('jadwal.kelola')->with('success', 'Jadwal berhasil dihapus.');
    }
    public function index()
{
    return redirect()->route('jadwal.tambah');

}
public function show($id)
{
    $response = Http::withHeaders([
        'apikey'        => $this->supabaseKey,
        'Authorization' => 'Bearer ' . $this->supabaseKey,
    ])->get($this->supabaseUrl . "/rest/v1/jadwal_posyandu?id=eq.$id");

    $jadwal = $response->json()[0] ?? null;

    if (!$jadwal) {
        return redirect()->route('jadwal.tambah')->with('error', 'Jadwal tidak ditemukan.');
    }

    return view('jadwal.show', compact('jadwal')); // Buat view sesuai kebutuhan
}

}
