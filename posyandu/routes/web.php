<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\GiziController;
use App\Http\Controllers\StuntingController;
use App\Http\Controllers\KontakController;

/*
|--------------------------------------------------------------------------
| Web Routes - POSYANDU SEHAT
|--------------------------------------------------------------------------
*/

// ==========================
// 🏠 HALAMAN UTAMA
// ==========================
Route::get('/', function () {
    return view('landing');
})->name('home');

// ==========================
// 🔐 LOGIN & REGISTER
// ==========================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ==========================
// 🚪 LOGOUT
// ==========================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================
// 📊 DASHBOARD (Wajib Login)
// ==========================
Route::middleware('auth')->get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// ==========================
// 📱 FITUR UTAMA (Wajib Login)
// ==========================
Route::middleware('auth')->group(function () {

    // 👶 Data Anak
    Route::resource('anak', AnakController::class);

    // 📅 Jadwal Posyandu
    Route::resource('jadwal', JadwalController::class);

    // 📈 Grafik
    Route::get('/grafik', [GrafikController::class, 'index'])->name('grafik.index');

    // 🍎 Gizi Anak
    Route::get('/gizi', [GiziController::class, 'index'])->name('gizi.index');

    // 🩺 Cek Stunting
    Route::get('/stunting', [StuntingController::class, 'index'])->name('stunting.index');
    Route::post('/stunting/cek', [StuntingController::class, 'cek'])->name('stunting.cek');

    // 🔔 Notifikasi
    Route::resource('notifikasi', NotifikasiController::class);

    // ===============================
    // 💬 FITUR KONSULTASI (LENGKAP)
    // ===============================

    // halaman daftar paket konsultasi
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])
        ->name('konsultasi.index');

    // pilih paket → ke halaman pembayaran
    Route::get('/konsultasi/paket/{id}', [KonsultasiController::class, 'pilihPaket'])
        ->name('konsultasi.pilih');

    // proses pembayaran
    Route::post('/konsultasi/bayar', [KonsultasiController::class, 'bayar'])
        ->name('konsultasi.bayar');

    // halaman chat setelah bayar
    Route::get('/konsultasi/chat/{id}', [KonsultasiController::class, 'chat'])
        ->name('konsultasi.chat');

    // kirim pesan chat
    Route::post('/konsultasi/chat/send', [KonsultasiController::class, 'sendChat'])
        ->name('konsultasi.chat.send');

    // ==============================
    // 🔹 Navigasi Bawah (Mobile)
    // ==============================
    Route::get('/beranda', function () {
        return view('user.beranda');
    })->name('beranda');

    Route::get('/cek', [StuntingController::class, 'create'])->name('cek');

    Route::get('/pengaturan', function () {
        return view('user.pengaturan');
    })->name('pengaturan');
});

// ==========================
// 📞 KONTAK
// ==========================
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

// ==========================
// 📄 HALAMAN STATIS
// ==========================
Route::get('/tentang', function () {
    return view('tentang.index');
})->name('tentang.index');

Route::get('/bantuan', function () {
    return view('bantuan.index');
})->name('bantuan.index');

// ==========================
// ⚠️ 404
// ==========================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
