<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPosyandu;
use Illuminate\Http\Request;

class JadwalPosyanduController extends Controller
{
    // Menampilkan semua jadwal
    public function index()
    {
        $jadwals = JadwalPosyandu::all();
        return view('admin.jadwalposyandu', compact('jadwals'));
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $jadwal = JadwalPosyandu::findOrFail($id);
        // Pastikan nama view sesuai route
        return view('admin.edit-jadwal', compact('jadwal'));
    }

    // Mengupdate jadwal posyandu
    public function update(Request $request, $id)
    {
        $jadwal = JadwalPosyandu::findOrFail($id);

        $request->validate([
            'tanggal_kegiatan' => 'required|date',
            'waktu'            => 'required|string|max:255',
            'lokasi'           => 'required|string|max:255',
            
            'kegiatan_1'       => 'nullable|string|max:255',
            'kegiatan_2'       => 'nullable|string|max:255',
            'kegiatan_3'       => 'nullable|string|max:255',
            'kegiatan_4'       => 'nullable|string|max:255',
        ]);

        $jadwal->tanggal_kegiatan = $request->tanggal_kegiatan;
        $jadwal->waktu            = $request->waktu;
        $jadwal->lokasi           = $request->lokasi;
        $jadwal->kegiatan_1       = $request->kegiatan_1;
        $jadwal->kegiatan_2       = $request->kegiatan_2;
        $jadwal->kegiatan_3       = $request->kegiatan_3;
        $jadwal->kegiatan_4       = $request->kegiatan_4;
        $jadwal->save();

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal posyandu berhasil diupdate.');
    }

    // Menghapus jadwal posyandu
    public function destroy($id)
    {
        $jadwal = JadwalPosyandu::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal posyandu berhasil dihapus.');
    }
}
