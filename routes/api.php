<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\FcmTokenController;
use App\Http\Controllers\Api\AdminNotificationController;

use App\Http\Controllers\Api\TimbanganController as ApiTimbanganController;
use App\Http\Controllers\Api\JadwalApiController;

use App\Http\Controllers\AnakController;
use App\Models\InputTimbangan;
use App\Models\DaftarAnak;
use App\Models\Penimbangan;
use App\Models\User;

use App\Http\Controllers\PaymentController;

// Notifikasi Midtrans TANPA CSRF, karena lewat group api
Route::post('/midtrans/notification', [PaymentController::class, 'handleNotification']);

// (bawaan Laravel, boleh ada)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



/*
|--------------------------------------------------------------------------
| API ROUTES
|--------------------------------------------------------------------------
*/

// Test API
Route::get('/ping', function () {
    return response()->json(['status' => 'API OK']);
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| FCM TOKEN
|--------------------------------------------------------------------------
*/
Route::post('/save-fcm-token', [FcmTokenController::class, 'store']);
Route::post('/delete-fcm-token', [FcmTokenController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| ADMIN NOTIFICATION (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'is_admin'])->group(function() {
    Route::post('/admin/send-notif', [AdminNotificationController::class, 'send']);
});

/*
|--------------------------------------------------------------------------
| JADWAL (API UNTUK ADMIN MOBILE)
|--------------------------------------------------------------------------
*/
Route::get('/jadwal', [JadwalApiController::class, 'index']);
Route::get('/jadwal/{tanggal}', [JadwalApiController::class, 'getByTanggal']);
Route::post('/jadwal', [JadwalApiController::class, 'store']);
Route::put('/jadwal/{id}', [JadwalApiController::class, 'update']);

/*
|--------------------------------------------------------------------------
| TIMBANGAN (API)
|--------------------------------------------------------------------------
*/
Route::post('/timbangan', [ApiTimbanganController::class, 'store']); 
Route::get('/timbangan', [ApiTimbanganController::class, 'index']);
Route::put('/timbangan/{id}', [ApiTimbanganController::class, 'update']);
Route::delete('/timbangan/{id}', [ApiTimbanganController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| DETAIL TIMBANGAN (Custom Routes)
|--------------------------------------------------------------------------
*/

// Ambil detail timbangan tertentu
Route::get('/timbangan/{id}', function($id) {
    $timbangan = InputTimbangan::find($id);
    return $timbangan
        ? response()->json($timbangan)
        : response()->json(['message' => 'Timbangan not found'], 404);
});

// Ambil semua timbangan berdasarkan id anak
Route::get('/anak/{id}/timbangan', function($id) {
    return InputTimbangan::where('id_anak', $id)
        ->orderBy('tanggal_timbang', 'asc')
        ->get();
});

// Ambil semua data timbangan lengkap per anak (pakai relasi)
Route::get('/user/{id}/data-timbangan', function($id) {
    return DaftarAnak::with('timbangan')
        ->where('id', $id)
        ->get();
});

/*
|--------------------------------------------------------------------------
| ANAK
|--------------------------------------------------------------------------
*/

// Tambah anak (pakai Sanctum)
Route::middleware('auth:sanctum')->post('/anak', [AnakController::class, 'store']);
Route::post('/anak/store', [AnakController::class, 'store']);

/*
|--------------------------------------------------------------------------
| USER – LIST & ADD
|--------------------------------------------------------------------------
*/
Route::get('/users', [UserController::class, 'getUsers']);
Route::post('/users', [UserController::class, 'addUser']);

/*
|--------------------------------------------------------------------------
| PENIMBANGAN BERDASARKAN USER
|--------------------------------------------------------------------------
*/
Route::get('/penimbangan/{userId}', function($userId) {
    return Penimbangan::with('anak')
        ->whereHas('anak', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->orderBy('tanggal','desc')
        ->get();
});

/*
|--------------------------------------------------------------------------
| GENERATE TOKEN (UNTUK POSTMAN)
|--------------------------------------------------------------------------
*/
Route::get('/generate-token/{user_id}', function($user_id) {
    $user = User::find($user_id);
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    return response()->json([
        'user_id' => $user->id,
        'token'   => $user->createToken('PostmanToken')->plainTextToken
    ]);
});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function() {
    return response()->json(['message' => 'Endpoint not found'], 404);
});


Route::post('/payment/notification', [PaymentController::class, 'notification']);
