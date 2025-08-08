<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLatihanProgress;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman home
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Tombol "Mulai Latihan"
     * → Melanjutkan latihan sesuai progres terakhir
     */
    // public function mulaiLatihan()
    // {
    //     $userId = Auth::id();

    //     $progress = UserLatihanProgress::where('user_id', $userId)
    //         ->orderBy('minggu_ke', 'desc')
    //         ->orderBy('hari_ke', 'desc')
    //         ->first();

    //     if (!$progress) {
    //         // Belum ada data → mulai hari pertama
    //         return redirect('/latihan/1');
    //     }

    //     if ($progress->hari_ke < 7) {
    //         // Masih ada sisa hari → lanjutkan ke hari berikutnya
    //         return redirect('/latihan/' . ($progress->hari_ke + 1));
    //     }

    //     // Jika minggu sudah selesai → tampilkan hasil
    //     return redirect('/progres?week=' . $progress->minggu_ke);
    // }

    /**
     * Tombol "Catat Latihan Pertama"
     * → Memulai minggu baru dari hari 1
     */
    public function catatLatihanPertama()
    {
        return redirect('/latihan?new_week=1');
    }

    /**
     * Tombol "Aktifkan Sekarang"
     * → Cek apakah profil user lengkap, jika tidak arahkan ke /profil
     */
    public function aktifkanSekarang()
    {
        $user = Auth::user();

        if (!$user->tb || !$user->bb || !$user->usia) {
            return redirect('/profil')->with('error', 'Lengkapi data profil terlebih dahulu untuk memulai program.');
        }

        return redirect('/latihan/1');
    }
}
