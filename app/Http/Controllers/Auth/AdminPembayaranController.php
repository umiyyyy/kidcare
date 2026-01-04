<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPembayaranController extends Controller
{
    public function verifikasi()
    {
        // SIMULASI DATA (NANTI BISA DARI DATABASE)
        $data = [
            'nama' => 'Andi',
            'jumlah' => 150000,
            'metode' => 'BCA',
            'tanggal' => '27 Okt 2023',
            'status' => 'pending'
        ];

        return view('admin.verifikasipembayaran', compact('data'));
    }

    public function konfirmasi()
    {
        return redirect('/admin/verifikasipembayaran')->with('success', 'Pembayaran BERHASIL dikonfirmasi!');
    }

    public function tolak()
    {
        return redirect('/admin/verifikasipembayaran')->with('error', 'Pembayaran DITOLAK!');
    }
}