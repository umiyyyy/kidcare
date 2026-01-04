<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Supabase\Client;
use Illuminate\Support\Facades\Http;
use App\Models\User;



class AdminController extends Controller
{
    // DASHBOARD
    public function dashboard() {
        return view('admin.dashboard');
    }

    // DATA
 public function datapengguna()
{
    $url = env('SUPABASE_URL') . '/rest/v1/users?select=*';

    $headers = [
        'apikey'        => env('SUPABASE_ANON_KEY'),
        'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
    ];

    $response = Http::withHeaders($headers)->get($url);

    // Debug untuk memastikan data masuk
    if ($response->failed()) {
        dd('Supabase API Error', $response->status(), $response->body());
    }

    // Ambil data JSON
    $users = $response->json();

    // Filter role != admin
    $users = collect($users)->filter(function ($user) {
        return isset($user['role']) && $user['role'] !== 'admin';
    });

    // Kirim data ke view
    return view('admin.datapengguna', compact('users'));
}

    // ======================
    //   VERIFIKASI PEMBAYARAN
    // ======================
    public function verifikasiPembayaran()
    {
        // nanti bisa ambil data dari database
        return view('admin.verifikasipembayaran');
    }



    // PENDAPATAN
    public function pendapatanbulanan() {
        return view('admin.pendapatanbulanan');
    }

    public function laporan() {
        return view('admin.pendapatanbulanan');
    }

    // PENGATURAN
    public function pengaturan() { return view('admin.pengaturan'); }

    // NOTIFIKASI
    public function jadwalImunisasi() { return view('admin.notifikasi.jadwal_imunisasi'); }
    public function pembayaran() { return view('admin.notifikasi.pembayaran'); }
    public function jadwalPosyandu() { return view('admin.notifikasi.jadwal'); }
   public function datakader()
{
    // URL Supabase untuk ambil semua users
    $url = env('SUPABASE_URL') . '/rest/v1/users?select=*';

    // Header untuk autentikasi Supabase
    $headers = [
        'apikey'        => env('SUPABASE_ANON_KEY'),
        'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
    ];

    // Panggil API Supabase
    $response = Http::withHeaders($headers)->get($url);

    // Jika gagal, tampilkan debug
    if ($response->failed()) {
        dd('Supabase API Error', $response->status(), $response->body());
    }

    // Ambil data JSON
    $users = $response->json();

    // Filter hanya user dengan role 'kader'
    $kaders = collect($users)->filter(fn($user) => isset($user['role']) && $user['role'] === 'kader');

    // Kirim data ke view admin.kader
    return view('admin.kader', compact('kaders'));
}

    public function storeKader(Request $request)
{
    // Validasi input
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'no_hp' => 'required|string',
        'alamat' => 'required|string',
    ]);

    $url = env('SUPABASE_URL') . '/rest/v1/users';

    $headers = [
        'apikey'        => env('SUPABASE_ANON_KEY'),
        'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
        'Content-Type'  => 'application/json',
    ];

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => 'kader',
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ];

    $response = Http::withHeaders($headers)->post($url, $data);

    // Debug jika gagal
    if ($response->failed()) {
        dd('Gagal menyimpan data:', $response->status(), $response->body());
    }

    return redirect()->route('admin.kader')->with('success', 'Kader berhasil ditambahkan');
}
public function edit($id)
{
    $user = User::find($id);
    return view('admin.edit', compact('user'));
}

public function update(Request $request, $id)
{
    // Validasi input
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id, // Agar tidak ada duplikasi email
        'role' => 'required|string|max:255',
    ]);

    // Temukan pengguna yang akan diupdate
    $user = User::find($id);

    // Update data pengguna
    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $request->role;
    $user->save();

    // Kembalikan data terbaru dalam format JSON
    return response()->json([
        'success' => 'Pengguna berhasil diupdate',
        'user' => $user
    ]);
}

public function delete($id)
    {
        // URL Supabase untuk menghapus data pengguna berdasarkan ID
        $url = env('SUPABASE_URL') . '/rest/v1/users?id=eq.' . $id;

        $headers = [
            'apikey' => env('SUPABASE_ANON_KEY'),
            'Authorization' => 'Bearer ' . env('SUPABASE_ANON_KEY'),
        ];

        // Kirim request DELETE ke Supabase
        $response = Http::withHeaders($headers)->delete($url);

        // Periksa apakah request berhasil
        if ($response->failed()) {
            return redirect()->route('admin.datapengguna')->with('error', 'Gagal menghapus pengguna');
        }

        // Redirect ke halaman data pengguna dengan pesan sukses
        return redirect()->route('admin.datapengguna')->with('success', 'Pengguna berhasil dihapus');
    }
// Menampilkan form tambah pengguna
public function create()
{
    return view('admin.create'); // Pastikan ada view 'admin.create' untuk form tambah pengguna
}

// Menyimpan data pengguna baru
public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email', // Email harus unik
        'role' => 'required|string',
        'password' => 'required|string|min:6',  // Validasi password, minimal 6 karakter
    ]);

    // Simpan data pengguna baru
    User::create([
        'name' => $request->name,  // Nama pengguna
        'email' => $request->email, // Email pengguna
        'role' => $request->role,  // Role pengguna (misalnya 'admin', 'user', dll)
        'password' => Hash::make($request->password), // Password di-hash
    ]);

    // Redirect kembali ke halaman daftar pengguna dengan pesan sukses
    return redirect()->route('admin.datapengguna')->with('success', 'Pengguna berhasil ditambahkan');
}

}