<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidan;

class ProfilBidanController extends Controller
{
    public function index()
    {
        $bidan = Bidan::first(); // bisa NULL, tetap load halaman

        return view('profilbidan', compact('bidan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20',
            'nomor_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'str' => 'nullable|string|max:50',
            'institusi' => 'nullable|string|max:255',
            'tahun_lulus' => 'nullable|string|max:10',
            'posisi' => 'nullable|string|max:255',
            'institusi_kerja' => 'nullable|string|max:255',
            'periode' => 'nullable|string|max:50',
            'foto' => 'nullable|image|max:2048'
        ]);

        $bidan = Bidan::first();

        if (!$bidan) {
            return back()->with('error', 'Data bidan tidak ditemukan.');
        }

        $data = $request->only([
            'nama',
            'nip',
            'nomor_telepon',
            'email',
            'str',
            'institusi',
            'tahun_lulus',
            'posisi',
            'institusi_kerja',
            'periode'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_bidan', 'public');
        }

        $bidan->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}