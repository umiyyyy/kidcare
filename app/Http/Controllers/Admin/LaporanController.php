<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    public function bulanan(){ return view('admin.laporan.bulanan'); }
    public function tahunan(){ return view('admin.laporan.tahunan'); }
}
