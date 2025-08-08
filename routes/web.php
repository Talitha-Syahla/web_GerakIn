<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\ProgresController;
use App\Http\Controllers\HomeController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman login (GET /)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login (POST /)
Route::post('/', [AuthController::class, 'login']);

// Logout (GET /logout)
Route::get('/logout', [AuthController::class, 'logout']);

// Tampilkan form pendaftaran (GET /daftar)
Route::get('/daftar', function () {
    return view('daftar');
});

// Proses pendaftaran (POST /daftar)
Route::post('/daftar', [AuthController::class, 'register'])->name('daftar.post');

// Home (GET /home) setelah login, dilindungi middleware auth
Route::get('/home', function () {
    return view('home');
})->middleware('auth');

Route::get('/profil', [AuthController::class, 'profil'])->middleware('auth');
Route::put('/profil/update', [ProfileController::class, 'update'])->name('profil.update');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // ganti ke halaman login kamu
})->name('logout');

Route::get('/latihan', [LatihanController::class, 'index']);

// ✅ Satu route dinamis untuk semua hari
Route::get('/hari{hari}', [LatihanController::class, 'hari'])->middleware('auth');
Route::post('/latihan/simpan-bpm', [LatihanController::class, 'simpanBpm'])
    ->name('latihan.simpan-bpm')
    ->middleware('auth');
// Route::post('/latihan/simpan-bpm', [LatihanController::class, 'simpanBpm'])->name('latihan.simpan-bpm');

Route::get('/latihan/mulai-baru', [LatihanController::class, 'mulaiBaru'])->name('latihan.mulaiBaru');

Route::get('/progres', [ProgresController::class, 'hasilVo2max'])
    ->name('progres.hasil-vo2max')
    ->middleware('auth');

    // Route::get('/', [HomeController::class, 'index'])->name('home');
    // Tombol di halaman Home
// Route::get('/mulai-latihan', [HomeController::class, 'mulaiLatihan'])->name('mulai-latihan');
Route::get('/catat-latihan-pertama', [HomeController::class, 'catatLatihanPertama'])->name('catat-latihan-pertama');
Route::get('/aktifkan-sekarang', [HomeController::class, 'aktifkanSekarang'])->name('aktifkan-sekarang');


 
    use App\Http\Controllers\GoogleReminderController;
    // Rute ini sekarang menangani POST dari form tanggal
    Route::post('/google/redirect', [GoogleReminderController::class, 'redirectToGoogle'])->name('google.redirect');
    
    // Rute ini tetap sama
    Route::get('/google/callback', [GoogleReminderController::class, 'handleGoogleCallback']);