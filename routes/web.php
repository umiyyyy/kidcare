<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ============================
// PUBLIC CONTROLLERS
// ============================
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\KonsultasiController as UserKonsultasiController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\GiziController;
use App\Http\Controllers\StuntingController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TimbanganController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfilAnakController;
use App\Http\Controllers\LaporanBulananController;

// ============================
// ADMIN CONTROLLERS
// (sesuai folder kamu: Controllers/admin/)
// ============================
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\PenggunaController;
use App\Http\Controllers\admin\KaderController;
use App\Http\Controllers\admin\BalitaController;
use App\Http\Controllers\admin\KonsultasiController;
use App\Http\Controllers\admin\ChatController;
use App\Http\Controllers\admin\PendapatanController;
use App\Http\Controllers\admin\PembayaranController;
use App\Http\Controllers\admin\LaporanController;

use App\Http\Controllers\ProfilAnakWebController;

use App\Http\Controllers\GrafikUserController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\JadwalPosyanduController;
use App\Http\Controllers\Admin\KelolaTimbanganController;

use App\Http\Controllers\MidtransController;

Route::get('/admin/jadwal/edit/{id}', [JadwalPosyanduController::class, 'edit'])
    ->name('admin.jadwalposyandu.edit');

// Mengupdate jadwal (form edit)
Route::post('/admin/jadwal/update/{id}', [JadwalPosyanduController::class, 'update'])
    ->name('admin.jadwalposyandu.update');

// Menghapus jadwal
Route::delete('/admin/jadwal/delete/{id}', [JadwalPosyanduController::class, 'destroy'])
    ->name('admin.jadwalposyandu.delete');

    // web.php
Route::delete('/admin/timbangan/delete/{id}', [KelolaTimbanganController::class, 'destroy'])
    ->name('admin.timbanganhapus');

    Route::put('/admin/timbangan/update/{id}', [KelolaTimbanganController::class, 'update'])
    ->name('admin.timbanganupdate');

// Admin BalitaController
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/anak', [BalitaController::class, 'kelolaAnak'])->name('anak.index');
    Route::get('/anak/create', [BalitaController::class, 'create'])->name('anak.create');
    Route::post('/anak', [BalitaController::class, 'store'])->name('anak.store');
    Route::get('/anak/{id}/edit', [BalitaController::class, 'edit'])->name('anak.edit');
    Route::put('/anak/{id}', [BalitaController::class, 'update'])->name('anak.update');
});



// Route untuk laporan pendapatan
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan/pendapatan', [App\Http\Controllers\Admin\PendapatanController::class, 'index'])
         ->name('laporan.pendapatan');
});
Route::post('/admin/anak', [AnakController::class, 'store'])->name('anak.store');
Route::get('/admin/anak', [AnakController::class, 'index'])->name('anak.index');


Route::post('/payment/notification', [PaymentController::class, 'notification']);


Route::post('/midtrans/notification', [PaymentController::class, 'handleNotification']);

Route::post('/midtrans/notification', [MidtransController::class, 'notification']);
Route::middleware('auth')->group(function () {
    Route::resource('anak', AnakController::class)->except(['edit','update','destroy']);
});


Route::delete('/admin/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete');

// Tambahkan route untuk fitur kelola timbangan
Route::get('admin/kelola_timbangan', [KelolaTimbanganController::class, 'kelolaTimbangan'])->name('admin.kelola_timbangan');



Route::prefix('admin')->name('admin.')->group(function() {
    // Route untuk menampilkan data balita di halaman kelola anak
    Route::get('kelolaanak', [BalitaController::class, 'kelolaAnak'])->name('kelolaanak');
});


// Route untuk melihat semua jadwal posyandu
Route::get('/admin/jadwal', [JadwalPosyanduController::class, 'index'])->name('admin.jadwal');

// Route untuk menampilkan form edit jadwal
Route::get('/admin/jadwal/edit/{id}', [JadwalPosyanduController::class, 'edit'])->name('admin.jadwalposyandu.edit');

// Route untuk mengupdate jadwal posyandu
Route::post('/admin/jadwal/update/{id}', [JadwalPosyanduController::class, 'update'])->name('admin.jadwalposyandu.update');

// Route untuk menghapus jadwal posyandu
Route::delete('/admin/jadwal/delete/{id}', [JadwalPosyanduController::class, 'destroy'])->name('admin.jadwalposyandu.delete');
/////////////////////

//////
Route::get('/admin/laporan', [PendapatanController::class, 'index'])->name('admin.pendapatanbulanan');

Route::get('/konsultasi/success', function () {
    return view('konsultasi.success');
})->name('konsultasi.success');

Route::get('/checkout', [PaymentController::class, 'showCheckout'])->name('checkout.show');
Route::post('/checkout', [PaymentController::class, 'processCheckout'])->name('checkout.process');


Route::get('/admin/datapengguna', [AdminController::class, 'datapengguna'])
    ->name('admin.datapengguna');

Route::middleware(['auth'])->group(function () {
    Route::get('/anak/create', [ProfilAnakWebController::class, 'create'])->name('anak.create');
    Route::post('/anak/store', [ProfilAnakWebController::class, 'store'])->name('anak.store');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/konsultasi', [UserKonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::get('/konsultasi/paket/{id}', [UserKonsultasiController::class, 'pilihPaket'])->name('konsultasi.pilih');
    Route::post('/konsultasi/pembayaran', [UserKonsultasiController::class, 'pembayaran'])->name('konsultasi.pembayaran');
    Route::get('/konsultasi/chat/{id}', [UserKonsultasiController::class, 'chat'])->name('konsultasi.chat');
    Route::post('/konsultasi/chat/send', [UserKonsultasiController::class, 'sendChat'])->name('konsultasi.sendChat');
});



// ============================
// REDIRECT UTAMA
// ============================
Route::get('/', function () {
    return redirect()->route('home');
});


// ============================
// ADMIN ROUTES
// ============================
Route::prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // DATA
  
    Route::get('/kader', [KaderController::class, 'index'])->name('kader');
    Route::get('/balita', [BalitaController::class, 'index'])->name('balita');

    // KONSULTASI
    Route::get('/konsultasi/masuk', [KonsultasiController::class, 'index'])->name('konsultasi');

    // CHAT ADMIN
    Route::get('/konsultasi/chat', [ChatController::class, 'index'])->name('chat.page');
    Route::post('/konsultasi/chat/send', [ChatController::class, 'send'])->name('chat.send');

    // PENDAPATAN BULANAN
    Route::get('/pendapatanbulanan', [PendapatanController::class, 'index'])->name('pendapatanbulanan');

    // PENGATURAN PROFIL ADMIN
    Route::get('/pengaturan/profil', [PenggunaController::class, 'profil'])->name('profil');

    // PEMBAYARAN / VERIFIKASI
    Route::get('/verifikasi', [PembayaranController::class, 'verifikasi'])->name('verifikasi');
    Route::post('/verifikasi/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('verifikasi.konfirmasi');
    Route::post('/verifikasi/tolak', [PembayaranController::class, 'tolak'])->name('verifikasi.tolak');

    // LAPORAN
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});


// ============================
// HALAMAN PUBLIK
// ============================

// Home untuk tamu
Route::get('/', [HomeController::class, 'index'])->name('home');

// Login & Register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kontak Publik
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

// Informasi Publik
Route::get('/tentang', fn() => view('tentang.index'))->name('tentang.index');
Route::get('/bantuan', fn() => view('bantuan.index'))->name('bantuan.index');


// ============================
// ROUTE SETELAH LOGIN
// ============================
Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'homeKader'])->name('home.kader');

    // Anak
    Route::resource('anak', AnakController::class);
    Route::get('/kelolaanak', [AnakController::class, 'index'])->name('kelolaanak');

    // Jadwal
    Route::resource('jadwal', JadwalController::class);

    // Grafik
    
 
    // Gizi
    Route::get('/gizi', [GiziController::class, 'index'])->name('gizi.index');
    Route::get('/gizi/resep/{id}', [GiziController::class, 'show'])->name('gizi.show');

    // Stunting
    Route::get('/stunting', [StuntingController::class, 'index'])->name('stunting.index');
    Route::post('/stunting/cek', [StuntingController::class, 'cek'])->name('stunting.cek');

    // Notifikasi
    Route::resource('notifikasi', NotifikasiController::class);

    
    // Pengaturan User
    Route::get('/pengaturan', fn() => view('user.pengaturan'))->name('pengaturan');

    // Profil User
    Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/update-password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
});


// ============================
// ROUTE TAMBAHAN
// ============================
Route::resource('timbangan', TimbanganController::class);
Route::get('/profil-bidan', fn() => view('profilbidan'))->name('profilbidan');
Route::get('/laporan', fn() => view('laporan'))->name('laporan');


// ============================
// 404 PAGE
// ============================



// ============================
// PROFIL ANAK
// ============================
Route::middleware(['auth'])->group(function () {
    Route::get('/anak/create', [ProfilAnakController::class, 'create'])->name('anak.create');
    Route::post('/anak/store', [ProfilAnakController::class, 'store'])->name('anak.store');
});

// Beranda User
Route::get('/beranda', [AuthController::class, 'landing'])->name('beranda');


// TEST
Route::get('/test', function () {
    return 'Laravel OK!';
});

Route::get('/kelolajadwalposyandu', [JadwalController::class, 'kelola'])->name('jadwal.tambah');

Route::get('/stunting/create', [StuntingController::class, 'create'])->name('stunting.create');

Route::middleware(['auth'])->group(function () {
    Route::post('/konsultasi/pembayaran', [UserKonsultasiController::class, 'pembayaran'])->name('konsultasi.pembayaran');
});
Route::middleware('auth')->group(function () {
    Route::get('/anak/{id}', [AnakController::class, 'show'])->name('anak.show');
    //Route::get('/anak/{id}/edit', [AnakController::class, 'edit'])->name('anak.edit');
    Route::put('/anak/{id}', [AnakController::class, 'update'])->name('anak.update');
    Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');
});
Route::get('/stunting/create', [StuntingController::class, 'create'])->name('stunting.create');
Route::get('/stunting', [StuntingController::class, 'index'])->name('stunting.index');
Route::post('/stunting/cek', [StuntingController::class, 'cek'])->name('stunting.cek');

Route::middleware('auth')->group(function () {
    Route::get('/anak/{id_anak}/grafik', 
        [GrafikUserController::class, 'show']
    )->name('grafik.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/grafik-kader', [GrafikController::class, 'kader'])
        ->name('grafik.kader');
});
Route::get('/stunting/hasil', [StuntingController::class, 'hasil'])->name('stunting.hasil');
Route::post('/stunting/cek', [StuntingController::class, 'cek'])->name('stunting.cek');
Route::get('/stunting', [StuntingController::class, 'index'])->name('stunting.index');
//PEMBAYARAN
    Route::get('/verifikasi-pembayaran', 
    [AdminController::class, 'verifikasiPembayaran'])->name('verifikasi-pembayaran');
    //PENDAPATAN BUALNAN
    Route::get('/pendapatanbulanan', [AdminController::class, 'pendapatanbulanan'])
    ->name('pendapatanbulanan');
    // PENGATURAN
    Route::get('/pengaturan/profil', [AdminController::class, 'pengaturan'])->name('profil');
    // Route untuk halaman Cek Stunting
Route::get('/admin/cek-stunting', [App\Http\Controllers\AdminController::class, 'cekStunting'])
    ->name('admin.cek-stunting');
// Route untuk halaman Jadwal Posyandu

    Route::get('/admin/kader', [AdminController::class, 'datakader'])->name('admin.kader');
    Route::get('/admin/kader/create', [AdminController::class, 'createKader'])->name('admin.kader.create');

// Simpan data kader (ini yang diperlukan form action)
Route::post('/admin/kader/store', [AdminController::class, 'storeKader'])->name('admin.kader.store');

// web.php
Route::get('/konsultasi/success', [App\Http\Controllers\PembayaranController::class, 'success'])->name('konsultasi.success');
Route::post('/midtrans/notification', 
    [App\Http\Controllers\MidtransController::class, 'notification']
);
// Halaman daftar timbangan
Route::get('/datatimbangan', [TimbanganController::class, 'index'])
    ->name('datatimbangan');

// Form tambah timbangan
Route::get('/timbangan/create', [TimbanganController::class, 'create'])
    ->name('timbangan.create');

// Simpan data baru
Route::post('/timbangan', [TimbanganController::class, 'store'])
    ->name('timbangan.store');

// Form edit
Route::get('/timbangan/{id}/edit', [TimbanganController::class, 'edit'])
    ->name('timbangan.edit');

// Update data
Route::put('/timbangan/{id}', [TimbanganController::class, 'update'])
    ->name('timbangan.update');

// Hapus data
Route::delete('/timbangan/{id}', [TimbanganController::class, 'destroy'])
    ->name('timbangan.destroy');


    Route::get('/bidan/home', [AuthController::class, 'homeBidan'])
    ->name('bidan.app')
    ->middleware('auth');
use Illuminate\Support\Facades\Mail;
///////
// Route untuk menampilkan halaman edit
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');

// Route untuk mengupdate data pengguna
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
// Route untuk menghapus data pengguna
Route::get('/admin/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete');

////

// Route untuk menampilkan daftar kader
Route::get('/admin/kader', [KaderController::class, 'index'])->name('admin.kader');

// Route untuk edit kader
Route::get('/admin/kader/edit/{id}', [KaderController::class, 'edit'])->name('admin.kader.edit');

// Route untuk menghapus kader
Route::delete('/admin/kader/delete/{id}', [KaderController::class, 'delete'])->name('admin.kader.delete');
Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
Route::resource('anak', AnakController::class);
// Rute untuk menampilkan halaman edit timbangan
Route::get('admin/timbangan/edit/{id}', [KelolaTimbanganController::class, 'edit'])->name('admin.timbanganedit');

// Rute untuk memproses pembaruan data timbangan
Route::put('admin/timbangan/update/{id}', [KelolaTimbanganController::class, 'update'])->name('admin.timbanganupdate');

// ===========================
// LAPORAN BULANAN
// ===========================
Route::get('/laporan', [LaporanBulananController::class, 'index'])
    ->name('laporan');

Route::post('/laporan', [LaporanBulananController::class, 'store'])
    ->name('laporan-bulanan.store');

Route::get('/laporan-bulanan/pdf', [LaporanBulananController::class, 'exportPdf'])->name('laporan-bulanan.pdf');

// Edit anak (method unik)
//Route::get('anak/{id}/edit-anak', [AnakController::class, 'editAnak'])->name('anak.editAnak');

// Update anak (sesuai edit-anak)
Route::put('anak/{id}/update-anak', [AnakController::class, 'update'])->name('anak.updateAnak');

// Hapus anak (method unik)
Route::delete('anak/{id}/destroy-anak', [AnakController::class, 'destroyAnak'])->name('anak.destroyAnak');

Route::delete('/{id}', [AnakController::class, 'destroyAnak'])->name('anak.delete');
// Route untuk menampilkan form edit anak
Route::get('/anak/{id}/edit', [AnakController::class, 'edit'])->name('editanak');

Route::put('/anak/{id}', [AnakController::class, 'update'])->name('updateanak');
Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');
Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
 Route::delete('balita/{id}', [BalitaController::class, 'destroy'])->name('balita.destroy');
 Route::delete('admin/anak/{id}', [BalitaController::class, 'destroy'])->name('admin.anak.destroy');
Route::delete('/admin/timbangan/{id}', [KelolaTimbanganController::class, 'destroy'])
    ->name('admin.timbangan.destroy');
