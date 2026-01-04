<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class PembayaranController extends Controller
{
    public function tagihan(){ return view('admin.pembayaran.tagihan'); }
    public function selesai(){ return view('admin.pembayaran.selesai'); }
    public function riwayat(){ return view('admin.pembayaran.riwayat'); }
}
