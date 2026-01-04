<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertumbuhan;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;

class GrafikController extends Controller
{
    /**
     * USER
     * view: resources/views/grafik/index.blade.php
     */
    public function index()
    {
        $anak = Anak::where('user_id', Auth::id())->first();

        if (!$anak) {
            return view('grafik.index', [
                'anak' => null,
                'data' => collect()
            ]);
        }

        $data = Pertumbuhan::where('anak_id', $anak->id)
            ->orderBy('tanggal_ukur', 'asc')
            ->get();

        return view('grafik.index', compact('anak', 'data'));
    }

    /**
     * KADER
     * view: resources/views/grafik.blade.php
     */
    public function kader(Request $request)
    {
        $query = Pertumbuhan::query();

        if ($request->filled('nama_anak')) {
            $query->whereHas('anak', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama_anak . '%');
            });
        }

        $data = $query->orderBy('tanggal_ukur', 'asc')->get();

        return view('grafik', compact('data'));
    }
}
