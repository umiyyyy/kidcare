<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;

class DataAnakController extends Controller
{
    // Tampilkan daftar anak dengan pagination
    public function index()
    {
        // Ambil 10 anak per halaman
        $anak = Anak::orderBy('id', 'desc')->paginate(10);

        // Kirim data ke view 'kelolaanak'
        return view('kelolaanak', compact('anak'));
    }

    // Form tambah anak
    public function create()
    {
        return view('tambahanak');
    }

    // Simpan anak baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'usia' => 'required|integer',
            'nama_ibu' => 'required|string|max:255',
            'nama_ayah' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
        ]);

        // Simpan data ke database
        Anak::create([
            'nama_anak' => $request->nama_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'usia' => $request->usia,
            'nama_ibu' => $request->nama_ibu,
            'nama_ayah' => $request->nama_ayah,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('kelolaanak')->with('success', 'Data anak berhasil ditambahkan.');
    }

    // Form edit anak
    public function edit($id)
    {
        // Perbaiki penggunaan model menjadi konsisten
        $anak = Anak::findOrFail($id);
        return view('editanak', compact('anak'));
    }

    // Update data anak
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'usia' => 'required|integer',
            'nama_ibu' => 'required|string|max:255',
            'nama_ayah' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
        ]);

        // Update data
        $anak = Anak::findOrFail($id);
        $anak->update($request->all());

        return redirect()->route('kelolaanak')->with('success', 'Data anak berhasil diperbarui.');
    }

    // Hapus anak
    public function destroy($id)
    {
        $anak = Anak::findOrFail($id);
        $anak->delete();

        return redirect()->route('kelolaanak')->with('success', 'Data anak berhasil dihapus.');
    }
}
