<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfilAnakController extends Controller
{
    /**
     * Form tambah profil anak (untuk web)
     */
    public function create()
    {
        return view('anak.create');
    }

    /**
     * Simpan profil anak (untuk web & Android)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anak'      => 'required|string|max:255',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'  => 'required|date',
            'berat_badan'    => 'required|numeric|min:0',
            'tinggi_badan'   => 'required|numeric|min:0',
            'foto_anak'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Hitung usia otomatis
        $validated['usia'] = Carbon::parse($validated['tanggal_lahir'])->age;

        // Upload foto atau pakai default
        if ($request->hasFile('foto_anak')) {
            $validated['foto_anak'] = $request->file('foto_anak')->store('anak', 'public');
        } else {
            $validated['foto_anak'] = 'anak/default.png';
        }

        // User login
        $validated['user_id'] = Auth::id();

        $anak = Anak::create($validated);

        // 🔹 Jika request dari API (Android), kembalikan JSON
        if ($request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profil anak berhasil ditambahkan',
                'data' => $anak
            ]);
        }

        // 🔹 Jika request dari Web, redirect ke beranda
        return redirect()
            ->route('beranda')
            ->with('success', 'Profil anak berhasil ditambahkan');
    }
}
