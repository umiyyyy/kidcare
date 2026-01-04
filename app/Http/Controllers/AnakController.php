<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\InputTimbangan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class AnakController extends Controller
{
    public function index()
{
    // Ambil semua data anak dari database lokal
    $dataAnak = Anak::orderBy('nama_anak', 'asc')->get();

    // Opsional: ambil data dari Supabase juga
    $supabaseAnak = $this->getAnakFromSupabase(); // tanpa keyword

    // Kirim ke view
    return view('kelolaanak', compact('dataAnak', 'supabaseAnak'));
}



    public function edit($id)
{
    $anak = Anak::findOrFail($id);
    return view('editanak', compact('anak'));
}

    public function destroy($id)
    {
        Anak::findOrFail($id)->delete();
        return redirect()->route('kelolaanak')->with('success', 'Data berhasil dihapus!');
    }

    

public function store(Request $request)
{
    $request->validate([
        'nama_anak' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|string',
        'berat_badan' => 'required|numeric',
        'tinggi_badan' => 'required|numeric',
        'foto' => 'nullable|string'
    ]);

    $anak = Anak::create([
        'user_id' => auth()->id(),
        'nama_anak' => $request->nama_anak,
        'usia' => Carbon::parse($request->tanggal_lahir)->age,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'berat_badan' => $request->berat_badan,
        'tinggi_badan' => $request->tinggi_badan,
        'foto' => $request->foto
    ]);

    // 🔹 Hapus cache navbar supaya langsung update
    Cache::forget('anak_navbar_' . auth()->id());

    return redirect()->route('anak.show', $anak->id)
                     ->with('success', 'Profil anak berhasil ditambahkan!');
}

    public function show($id)
    {
        $anak = Anak::where('user_id', Auth::id())->findOrFail($id);
        return view('anak.show', compact('anak'));
    }
 private function getAnakFromSupabase($keyword = null)
{
    $url = env('SUPABASE_URL') . '/rest/v1/anaks'; // sesuaikan nama tabel di Supabase
    $apiKey = env('SUPABASE_KEY');

    $query = [];
    if ($keyword) {
        $query['nama_anak'] = 'ilike.*' . $keyword . '*'; // filter nama anak
    }

    $response = Http::withHeaders([
        'apikey' => $apiKey,
        'Authorization' => 'Bearer ' . $apiKey,
        'Accept' => 'application/json'
    ])->get($url, $query); // <-- harus berupa array

    if ($response->successful()) {
        return $response->json(); // akan berupa array
    }

    return []; // jika gagal
}

    
public function editAnak($id)
{
    $anak = Anak::findOrFail($id);
    return view('anak.edit', compact('anak'));
}

public function update(Request $request, $id)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $anak = Anak::findOrFail($id);

        // Update field
        $anak->nama_anak = $request->nama_anak;
        $anak->tanggal_lahir = $request->tanggal_lahir;
        $anak->jenis_kelamin = $request->jenis_kelamin;
        $anak->berat_badan = $request->berat_badan;
        $anak->tinggi_badan = $request->tinggi_badan;

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('anak', 'public');
            $anak->foto = $path;
        }

        $anak->save();

        return redirect()->route('anak.index')
                         ->with('success', 'Data anak berhasil diperbarui!');
    }

public function destroyAnak($id)
{
    $anak = Anak::findOrFail($id);

    // Hapus foto jika ada
    if ($anak->foto_anak && file_exists(storage_path('app/public/' . $anak->foto_anak))) {
        unlink(storage_path('app/public/' . $anak->foto_anak));
    }

    $anak->delete();

    // **Hapus cache navbar SEBELUM redirect**
    Cache::forget('anak_navbar_' . auth()->id());

    return redirect()->route('beranda')
                     ->with('success', 'Profil anak berhasil dihapus!');
}


}