<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LatihanController;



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

Route::get('/hari1', function () {
    return view('hari1');
});
Route::get('/hari1', [LatihanController::class, 'hari1'])->middleware('auth');
