<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;  // Mengimpor model User

class KaderController extends Controller
{
    public function index()
    {
        // Mengambil data kader dengan role 'kader'
        $kaders = User::where('role', 'kader')->get();

        // Mengirim data kader ke view 'admin.kader'
        return view('admin.kader', compact('kaders'));
    }
    public function edit($id)
{
    $kader = User::find($id);

    if (!$kader) {
        return redirect()->route('admin.kader')->with('error', 'Kader tidak ditemukan');
    }

    return view('admin.kader.edit', compact('kader'));
}
public function delete($id)
{
    $kader = User::find($id);

    if (!$kader) {
        return redirect()->route('admin.kader')->with('error', 'Kader tidak ditemukan');
    }

    $kader->delete();
    return redirect()->route('admin.kader')->with('success', 'Kader berhasil dihapus');
}
public function update(Request $request, $id)
{
    $kader = User::find($id);

    if (!$kader) {
        return redirect()->route('admin.kader')->with('error', 'Kader tidak ditemukan');
    }

    // Validasi dan update data kader
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:15',
        'address' => 'nullable|string|max:255',
    ]);

    $kader->name = $request->name;
    $kader->phone = $request->phone;
    $kader->address = $request->address;
    $kader->save();

    return redirect()->route('admin.kader')->with('success', 'Kader berhasil diperbarui');
}

}
