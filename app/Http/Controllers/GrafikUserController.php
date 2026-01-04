<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\InputTimbangan;

class GrafikUserController extends Controller
{
    public function show($id_anak)
    {
        // ambil data anak
        $anak = Anak::findOrFail($id_anak);

        // ambil data timbangan berdasarkan anak
        $data = InputTimbangan::where('id_anak', $id_anak)
            ->orderBy('tanggal_timbang', 'asc')
            ->get();

        return view('grafik.index', compact('anak', 'data'));
    }
    public function index()
{
    $anak = Anak::where('user_id', auth()->id())->get(); // collection
    return view('anak.index', compact('anak'));
}

}
