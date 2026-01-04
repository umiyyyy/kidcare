<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class KelolaTimbanganController extends Controller
{
    public function kelolaTimbangan()
    {
        $response_timbangan = Http::withHeaders([
            'apikey' => env('SUPABASE_ANON_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
        ])->get(env('SUPABASE_URL') . '/rest/v1/input_timbangan');

        $timbangan = $response_timbangan->successful() ? $response_timbangan->json() : [];

        return view('admin.kelola_timbangan', compact('timbangan'));
    }

    public function edit($id)
    {
        $response = Http::withHeaders([
            'apikey' => env('SUPABASE_ANON_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
        ])->get(env('SUPABASE_URL') . '/rest/v1/input_timbangan?id=eq.' . $id);

        if (!$response->successful() || count($response->json()) === 0) {
            return redirect()->route('admin.kelola_timbangan')->with('error', 'Data timbangan tidak ditemukan.');
        }

        $timbangan = $response->json()[0]; // Ambil record pertama
        return view('admin.timbanganedit', compact('timbangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'lingkar_lengan' => 'nullable|numeric',
            'lingkar_kepala' => 'nullable|numeric',
            'tanggal_timbang' => 'required|date',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string',
        ]);

        $payload = [
            'nama_anak' => $request->nama_anak,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_lengan' => $request->lingkar_lengan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'tanggal_timbang' => $request->tanggal_timbang,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ];

        $url = env('SUPABASE_URL') . '/rest/v1/input_timbangan?id=eq.' . $id;

        $response = Http::withHeaders([
            'apikey' => env('SUPABASE_ANON_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation', // Kembalikan data yang diupdate
        ])->patch($url, $payload); // <-- PATCH bukan PUT

        if ($response->successful()) {
            return redirect()->route('admin.kelola_timbangan')->with('success', 'Data timbangan berhasil diperbarui.');
        } else {
            // Debug kalau masih gagal
            dd($response->body());
        }
    }

    public function destroy($id)
{
    $response = Http::withHeaders([
        'apikey' => env('SUPABASE_ANON_KEY'),
        'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
    ])->delete(env('SUPABASE_URL') . '/rest/v1/input_timbangan?id=eq.' . $id);

    if ($response->successful()) {
        // Kembali ke halaman sebelumnya setelah hapus
        return back()->with('success', 'Data timbangan berhasil dihapus.');
    } else {
        return back()->with('error', 'Gagal menghapus data timbangan.');
    }
}

}
