<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfilAnakWebController extends Controller
{
    public function create()
    {
        return view('anak.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'berat_badan' => 'required|numeric|min:0',
            'tinggi_badan' => 'required|numeric|min:0',
            'foto_anak' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['usia'] = Carbon::parse($validated['tanggal_lahir'])->age;
        $validated['user_id'] = Auth::id();

        if ($request->hasFile('foto_anak')) {
            $validated['foto_anak'] = $request->file('foto_anak')->store('anak', 'public');
        } else {
            $validated['foto_anak'] = 'anak/default.png';
        }

        Anak::create($validated);

        return redirect()->route('beranda')->with('success', 'Profil anak berhasil ditambahkan');
    }
}
