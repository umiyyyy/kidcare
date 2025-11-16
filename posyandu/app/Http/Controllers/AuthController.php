<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses login user
     */
    public function loginPost(Request $request)
    {
        // Validasi input form
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek apakah email sudah terdaftar
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Kalau belum punya akun → arahkan ke halaman register
            return redirect()->route('register')
                ->with('error', 'Akun belum terdaftar. Silakan daftar terlebih dahulu.');
        }

        // Cek password
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah!')->withInput();
        }

        // Login user
        Auth::login($user);

        // Redirect ke dashboard
        return redirect()->route('dashboard')->with('success', 'Login berhasil!');
    }

    /**
     * Logout user
     */
    public function logout()
    {
        Auth::logout();

        // Setelah logout, tetap diarahkan ke halaman landing publik
        return redirect()->route('home')->with('success', 'Anda telah logout.');
    }

    /**
     * Menampilkan halaman register
     */
    public function registerPage()
    {
        return view('auth.register');
    }

    /**
     * Proses register user baru
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // Simpan user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Otomatis login setelah registrasi
        Auth::login($user);

        // Redirect ke dashboard
        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Anda sudah login.');
    }

    /**
     * Menampilkan halaman dashboard (hanya untuk user login)
     */
    public function dashboard()
    {
        // Pastikan user login
        if (!Auth::check()) {
            return redirect()->route('landing')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('landing'); // ganti dengan view dashboard sesungguhnya
    }
}
