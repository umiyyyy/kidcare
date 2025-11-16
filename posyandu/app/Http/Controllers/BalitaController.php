<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnakController extends Controller
{
    // Pastikan hanya user yang login bisa akses
    public function __construct()
    {
        $this->middleware('auth');
    }

    // 🔹 Tampilkan semua anak milik user (orang tua)
    public function index()
    {
        $user = Auth::user();

        // Jika role admin atau kader -> bisa lihat semua
        if ($user->role === 'admin' || $user->role === 'kader') {
            $anaks = Anak::with('orangtua')->latest()->get();
        } else {
            // Jika orang tua -> hanya lihat anaknya sendiri
            $anaks = Anak::where('orangtua_id', $user->id)->latest()->get();
        }

        return view('anak.index', compact('anaks'));
    }

    // 🔹 Form tambah anak
    public function create()
    {
        return view('anak.create');
    }

    // 🔹 Simpan data anak baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['orangtua_id'] = Auth::id();

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto_anak', 'public');
        }

        Anak::create($validated);

        return redirect()->route('anak.index')->with('success', 'Data anak berhasil ditambahkan.');
    }

    // 🔹 Tampilkan detail anak
    public function show($id)
    {
        $anak = Anak::with('pertumbuhans')->findOrFail($id);

        // Pastikan hanya pemilik atau admin yang boleh lihat
        if (Auth::user()->role == 'ortu' && $anak->orangtua_id != Auth::id()) {
            abort(403, 'Tidak punya akses');
        }

        return view('anak.show', compact('anak'));
    }

    // 🔹 Form edit data anak
    public function edit($id)
    {
        $anak = Anak::findOrFail($id);

        if (Auth::user()->role == 'ortu' && $anak->orangtua_id != Auth::id()) {
            abort(403, 'Tidak punya akses');
        }

        return view('anak.edit', compact('anak'));
    }

    // 🔹 Update data anak
    public function update(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        if (Auth::user()->role == 'ortu' && $anak->orangtua_id != Auth::id()) {
            abort(403, 'Tidak punya akses');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // hapus foto lama
            if ($anak->foto) {
                Storage::disk('public')->delete($anak->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_anak', 'public');
        }

        $anak->update($validated);

        return redirect()->route('anak.index')->with('success', 'Data anak berhasil diperbarui.');
    }

    // 🔹 Hapus data anak
    public function destroy($id)
    {
        $anak = Anak::findOrFail($id);

        if (Auth::user()->role == 'ortu' && $anak->orangtua_id != Auth::id()) {
            abort(403, 'Tidak punya akses');
        }

        // Hapus foto dari storage
        if ($anak->foto) {
            Storage::disk('public')->delete($anak->foto);
        }

        $anak->delete();

        return redirect()->route('anak.index')->with('success', 'Data anak berhasil dihapus.');
    }
}
