<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;  // Pastikan kita mengimpor model User

class KaderController extends Controller
{
    // Menampilkan daftar kader (hanya yang memiliki role 'kader')
    public function index()
    {
        // Mengambil semua pengguna yang role-nya adalah 'kader'
        $kaders = User::where('role', 'kader')->get();

        // Mengirimkan data kader ke view 'admin.kader'
        return view('admin.kader', compact('kaders'));
    }

    // Menampilkan halaman untuk menambah kader baru
    public function create()
    {
        return view('admin.kader.create');
    }

    // Menampilkan daftar kader (hanya yang memiliki role 'kader')
    public function list()
    {
        // Mengambil semua pengguna yang role-nya adalah 'kader'
        $kaders = User::where('role', 'kader')->get();

        // Mengirimkan data kader ke view 'admin.kader.list'
        return view('admin.kader.list', compact('kaders'));
    }
}
