<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Path JSON profil per user
    private function getProfilePath($userId)
    {
        return storage_path("app/profiles/{$userId}.json");
    }

    // Load profil
    public function profil()
    {
        $user = Auth::user();
        $profileData = [
            'name' => $user->name,
            'telepon' => '-',
            'foto' => null,
        ];

        // Jika JSON ada, override data
        $jsonPath = $this->getProfilePath($user->id);
        if (file_exists($jsonPath)) {
            $jsonData = json_decode(file_get_contents($jsonPath), true);
            $profileData = array_merge($profileData, $jsonData);
        }

        return view('profil', [
            'user' => $user,
            'profileData' => $profileData
        ]);
    }

    // Update profil (nama, telepon, foto)
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update email di database
        $user->email = $request->email;
        $user->save();

        // Load data lama dari JSON
        $jsonPath = $this->getProfilePath($user->id);
        $profileData = [];
        if (file_exists($jsonPath)) {
            $profileData = json_decode(file_get_contents($jsonPath), true);
        }

        // Update nama dan telepon
        $profileData['name'] = $request->nama;
        $profileData['telepon'] = $request->telepon;

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoPath = $file->store('users', 'public');

            // Hapus foto lama jika ada
            if (!empty($profileData['foto']) && Storage::disk('public')->exists($profileData['foto'])) {
                Storage::disk('public')->delete($profileData['foto']);
            }

            $profileData['foto'] = $fotoPath;
        }

        // Simpan kembali ke JSON
        if (!is_dir(storage_path('app/profiles'))) {
            mkdir(storage_path('app/profiles'), 0755, true);
        }
        file_put_contents($jsonPath, json_encode($profileData));

        return redirect()->route('profil')
                         ->with('success', 'Profil berhasil diperbarui!');
    }

    // Update password tetap dari database
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama salah!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }
}
