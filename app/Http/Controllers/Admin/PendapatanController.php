<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tahun dari request, default tahun sekarang
        $tahun = $request->input('tahun', Carbon::now()->year);
        $bulanSekarang = Carbon::now()->month;

        // Mengambil data pendapatan di tahun yang dipilih dengan status 'success'
        $response = DB::table('pembayarans')
                        ->whereRaw('EXTRACT(YEAR FROM created_at) = ?', [$tahun])
                        ->where('status', 'success')
                        ->get();

        // Jika tidak ada data, tetap lanjut tapi tampilkan kosong
        $totalPendapatan = $response->sum('harga'); // Total pendapatan

        // Data transaksi
        $transaksi = $response;

        // Data untuk grafik (pendapatan per bulan)
        $pendapatanPerBulan = $response->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->month; // Kelompok per bulan
        })->map(function ($monthGroup) {
            return $monthGroup->sum('harga');
        });

        // Menyiapkan data untuk grafik
        $labels = [];
        $dataForChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = Carbon::create($tahun, $m, 1)->format('F'); // Nama bulan
            $dataForChart[] = $pendapatanPerBulan->get($m, 0);       // Total pendapatan per bulan, default 0
        }

        // Kirim data ke view
        return view('admin.pendapatanbulanan', compact(
            'totalPendapatan',
            'transaksi',
            'labels',
            'dataForChart',
            'tahun' // Supaya bisa dipakai di dropdown
        ));
    }
}
