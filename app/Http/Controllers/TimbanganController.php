<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TimbanganController extends Controller
{
    private string $baseUrl;
    private string $anonKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('SUPABASE_URL'), '/') . '/rest/v1/';
        $this->anonKey = env('SUPABASE_SERVICE_ROLE_KEY');

    }

    private function headers(): array
    {
        return [
            'apikey'        => $this->anonKey,
            'Authorization' => 'Bearer ' . $this->anonKey,
            'Content-Type'  => 'application/json',
        ];
    }

    // ================= LIST =================
    public function index()
{
    $datas = Http::withHeaders($this->headers())
        ->get($this->baseUrl . 'input_timbangan?order=tanggal_timbang.desc')
        ->json();

    // Ambil data anak untuk masing-masing id_anak
    $anaks = Http::withHeaders($this->headers())
        ->get($this->baseUrl . 'anaks')
        ->json();

    // Gabungkan data timbangan dengan data anak
    $datas = array_map(function($timbangan) use ($anaks) {
        $anak = collect($anaks)->firstWhere('id', $timbangan['id_anak']);
        if ($anak) {
            $timbangan['nama_anak'] = $anak['nama_anak'];
            $timbangan['jenis_kelamin'] = $anak['jenis_kelamin'];
            $timbangan['tanggal_lahir'] = $anak['tanggal_lahir'];
        }
        return $timbangan;
    }, $datas);

    return view('datatimbangan', compact('datas'));
}


    // ================= CREATE =================
    public function create()
    {
        // ✅ AMBIL SEMUA DATA ANAK
        $anaks = Http::withHeaders($this->headers())
            ->get($this->baseUrl . 'anaks?order=nama_anak.asc')
            ->json();

        return view('timbangan.create', compact('anaks'));
    }

    // ================= STORE =================
    // ================= STORE =================
public function store(Request $request)
{
    // Validasi input timbangan
    $validated = $request->validate([
        'id_anak'         => 'required|integer',
        'tanggal_timbang' => 'required|date',
        'berat_badan'     => 'required|numeric|min:0',
        'tinggi_badan'    => 'required|numeric|min:0',
        'lingkar_lengan'  => 'nullable|numeric|min:0',
        'lingkar_kepala'  => 'nullable|numeric|min:0',
        
    ]);

    // Ambil data anak dari Supabase
    $anakResponse = Http::withHeaders($this->headers())
        ->get($this->baseUrl . "anaks?id=eq.{$request->id_anak}&limit=1")
        ->json();

    $anak = $anakResponse[0] ?? null;

    if (!$anak) {
        return back()->with('error', '❌ Data anak tidak ditemukan.');
    }

    // Payload sesuai tabel input_timbangan
    $payload = [
        'id_anak'         => $request->id_anak,
        'nama_anak'       => $anak['nama_anak'] ?? null,
        'jenis_kelamin'   => $anak['jenis_kelamin'] ?? null,
        'usia'            => $anak['usia'] ?? null,
        'tanggal_lahir'   => $anak['tanggal_lahir'] ?? null,
        'tanggal_timbang' => $request->tanggal_timbang,
        'berat_badan'     => $request->berat_badan,
        'tinggi_badan'    => $request->tinggi_badan,
        'lingkar_lengan'  => $request->lingkar_lengan,
        'lingkar_kepala'  => $request->lingkar_kepala,

        'created_at'      => now()->toDateTimeString(),
        'updated_at'      => now()->toDateTimeString(),
    ];

    // Kirim ke Supabase
    $response = Http::withHeaders(array_merge($this->headers(), [
    "Prefer" => "return=representation"
]))->post($this->baseUrl . "input_timbangan", $payload);

if (!$response->successful()) {
    dd($response->body()); // Lihat error detail Supabase
}


    if ($response->successful()) {
        return redirect()->route('timbangan.index')
            ->with('success', '✅ Data timbangan berhasil disimpan.');
    }

    return back()->with('error', '❌ Gagal menyimpan: ' . $response->body());
}


    // ================= EDIT =================
    public function edit($id)
    {
        $data = Http::withHeaders($this->headers())
            ->get($this->baseUrl . "input_timbangan?id=eq.$id&limit=1")
            ->json()[0] ?? null;

        if (!$data) {
            return redirect()->route('timbangan.index')->with('error', 'Data tidak ditemukan');
        }

        $anaks = Http::withHeaders($this->headers())
            ->get($this->baseUrl . 'anaks?order=nama_anak.asc')
            ->json();

        return view('timbangan.edit', compact('data', 'anaks'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_anak'         => 'required|integer',
            'tanggal_timbang' => 'required|date',
            'berat_badan'     => 'required|numeric|min:0',
            'tinggi_badan'    => 'required|numeric|min:0',
            'lingkar_lengan'  => 'nullable|numeric|min:0',
            'lingkar_kepala'  => 'nullable|numeric|min:0',
        ]);

        $response = Http::withHeaders($this->headers())
            ->patch($this->baseUrl . "input_timbangan?id=eq.$id", $validated);

        return $response->successful()
            ? redirect()->route('timbangan.index')->with('success', '✅ Data berhasil diperbarui')
            : back()->with('error', $response->body());
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $response = Http::withHeaders($this->headers())
            ->delete($this->baseUrl . "input_timbangan?id=eq.$id");

        return $response->successful()
            ? redirect()->route('timbangan.index')->with('success', '✅ Data berhasil dihapus')
            : back()->with('error', $response->body());
    }

    // ================= GRAFIK =================
    public function grafik($id_anak)
    {
        $data = Http::withHeaders($this->headers())
            ->get($this->baseUrl . "input_timbangan?id_anak=eq.$id_anak&order=tanggal_timbang.asc")
            ->json();

        return response()->json($data);
    }
    // ================= GRAFIK LENGKAP (UNTUK ANDROID) =================
public function grafikLengkap($id_anak)
{
    // Ambil data timbangan berdasarkan id_anak
    $timbangan = Http::withHeaders($this->headers())
        ->get($this->baseUrl . "input_timbangan?id_anak=eq.$id_anak&order=tanggal_timbang.asc")
        ->json();

    // Ambil data anak
    $anakResponse = Http::withHeaders($this->headers())
        ->get($this->baseUrl . "anaks?id=eq.$id_anak&limit=1")
        ->json();

    $anak = $anakResponse[0] ?? null;

    // Gabungkan data anak ke setiap data timbangan
    $hasil = array_map(function($item) use ($anak) {
        $item['nama_anak']      = $anak['nama_anak'] ?? null;
        $item['jenis_kelamin']  = $anak['jenis_kelamin'] ?? null;
        $item['usia']           = $anak['usia'] ?? null;
        $item['tanggal_lahir']  = $anak['tanggal_lahir'] ?? null;
        return $item;
    }, $timbangan);

    return response()->json($hasil);
}

}
