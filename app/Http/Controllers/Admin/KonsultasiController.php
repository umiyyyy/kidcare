<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class KonsultasiController extends Controller
{
    public function chat(){ return view('admin.konsultasi.chat'); }
    public function balasan(){ return view('admin.konsultasi.balasan'); }
    public function riwayat(){ return view('admin.konsultasi.riwayat'); }
}
