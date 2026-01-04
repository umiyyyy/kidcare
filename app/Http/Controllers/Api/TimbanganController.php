<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // Import untuk logging

class TimbanganController extends Controller
{
    private string $baseUrl;
    private string $anonKey;

    public function __construct()
    {
        // Memastikan pengguna harus login untuk CRUD, kecuali index dan grafik
        $this->middleware('auth')->except(['index', 'grafik']);

        $this->baseUrl = rtrim(env('SUPABASE_URL'), '/') . '/rest/v1/';
        // Menggunakan SERVICE_ROLE_KEY seperti yang Anda definisikan sebelumnya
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

        return view('timbangan.index', compact('datas'));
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

    // ================= STORE (FUNGSI KRITIS) =================
    public function store(Request $request)
    {
        // 1. Cek Otentikasi dan Ambil ID/UUID Pengguna
        if (!auth()->check()) {
            Log::error('TimbanganController Store Gagal: Pengguna tidak terotentikasi.');
            return back()->with('error', '❌ Anda harus login untuk menyimpan data timbangan.');
        }

        // PERBAIKAN: Menggunakan auth()->id() untuk mengambil ID (atau UUID) pengguna yang login.
        $user_uuid = auth()->id(); 
        
        if (!$user_uuid) {
            // Seharusnya tidak terjadi jika auth()->check() true, tapi untuk jaga-jaga
            Log::error('TimbanganController Store Gagal: ID pengguna (created_by) tidak ditemukan.');
            return back()->with('error', '❌ Informasi ID pengguna tidak ditemukan.');
        }


        // 2. Validasi Data
        $validated = $request->validate([
            'id_anak'         => 'required|integer',
            'tanggal_timbang' => 'required|date',
            'berat_badan'     => 'required|numeric|min:0',
            'tinggi_badan'    => 'required|numeric|min:0',
            'lingkar_lengan'  => 'nullable|numeric|min:0',
            'lingkar_kepala'  => 'nullable|numeric|min:0',
        ]);

        // 3. Mapping Payload
        $payload = [
            'id_anak'         => $validated['id_anak'],
            'tanggal_timbang' => $validated['tanggal_timbang'],
            'berat_badan'     => $validated['berat_badan'],
            'tinggi_badan'    => $validated['tinggi_badan'],
            'lingkar_lengan'  => $validated['lingkar_lengan'] ?? null,
            'lingkar_kepala'  => $validated['lingkar_kepala'] ?? null,
            'created_by'      => $user_uuid, // Menggunakan ID/UUID dari auth()->id()
        ];
        
        Log::info('TimbanganController - Payload dikirim ke Supabase:', $payload);

        // 4. Kirim ke Supabase
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . "input_timbangan", $payload);

        // 5. Tangani Respon
        if ($response->successful()) {
            return redirect()->route('timbangan.index')
                ->with('success', '✅ Data timbangan berhasil disimpan');
        } else {
            // Log body respon dari Supabase untuk debugging yang lebih spesifik
            Log::error('TimbanganController Store Gagal Supabase:', [
                'status' => $response->status(), 
                'body' => $response->body()
            ]);
            return back()->with('error', '❌ Gagal menyimpan data ke database. Detail: ' . $response->body());
        }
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
}