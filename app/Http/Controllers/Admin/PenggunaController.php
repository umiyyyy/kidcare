<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class PenggunaController extends Controller
{
    public function index() { return view('admin.datapengguna'); }
    public function create(){ return view('admin.pengguna.create'); }
    public function log(){ return view('admin.pengguna.log'); }
}