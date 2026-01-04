<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Anak;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use App\Models\JadwalPosyandu;

class AuthController extends Controller
{
    


    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login dengan redirect sesuai role
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('register')
                ->with('error', 'Akun belum terdaftar. Silakan daftar terlebih dahulu.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah!')->withInput();
        }

        // Login user
        Auth::login($user);
        $request->session()->regenerate();

        
       // Ambil role dari database / Supabase
$role = strtolower(trim($user->role ?? 'user'));


// Redirect sesuai role
switch ($role) {
    case 'admin':
        return redirect()->route('admin.dashboard')
            ->with('success', 'Login berhasil! Selamat datang Admin.');
    case 'kader':
        return redirect()->route('home.kader')
            ->with('success', 'Login berhasil! Selamat datang Kader.');
    case 'user':
        return redirect()->route('beranda')
            ->with('success', 'Login berhasil!');
    default:
        Auth::logout();
        return redirect()->route('login')->with('error', 'Role tidak dikenali!');
}
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah logout.');
    }

    // Halaman register
    public function registerPage()
    {
        return view('auth.register');
    }

    // Proses register (hanya user biasa)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user', // default user biasa
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Registrasi berhasil!');
    }

    // Halaman admin
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('admin.dashboard');
    }

    public function balita()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $balitas = Anak::all();
        return view('admin.balita', compact('balitas'));
    }

    public function datapengguna()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $users = User::all();
        return view('admin.datapengguna', compact('users'));
    }

    public function kader()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $kaders = User::where('role', 'kader')->get();
        return view('admin.kader', compact('kaders'));
    }

    public function pendapatanBulanan()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $pendapatan_bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'];
        $pendapatan_jumlah = [1000000, 1500000, 1200000, 1700000, 2000000];

        return view('admin.pendapatanbulanan', compact('pendapatan_bulan', 'pendapatan_jumlah'));
    }

    // Halaman khusus Kader
 


public function homeKader()
{
    

    if (auth()->user()->role !== 'kader') abort(403);

    // ambil jadwal terdekat
 $jadwal = JadwalPosyandu::orderBy('tanggal_kegiatan', 'asc')->first();


    // AMAN: tanpa relasi dulu
    $anak = Anak::all();

    return view('kader.home', compact('jadwal', 'anak'));
}



    // Halaman landing untuk user biasa
    public function landing()
    {
        $anak = auth()->check() ? Anak::where('user_id', auth()->id())->get() : collect();
        return view('landing', compact('anak'));
    }
}
