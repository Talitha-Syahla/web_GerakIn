<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLatihanProgress;

class LatihanController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
    
        // Ambil hari terakhir yang punya BPM
        $hariTerakhir = UserLatihanProgress::where('user_id', $userId)
            ->whereNotNull('bpm')
            ->max('hari_ke') ?? 0;
    
        return view('latihan', [
            'hariTerakhir' => $hariTerakhir
        ]);
    }
    


    // ✅ Gunakan 1 method untuk semua hari
    public function hari($hari)
    {
        $user = Auth::user();

        // Pastikan hanya angka 1-7 yang bisa diakses
        if (!in_array($hari, range(1,7))) {
            abort(404, "Halaman latihan tidak ditemukan");
        }

        // Cek apakah view hariX.blade.php ada
        if (!view()->exists("hari{$hari}")) {
            abort(404, "Halaman latihan hari $hari tidak ditemukan");
        }

        return view("hari{$hari}", [
            'user' => $user,
            'hari_ke' => (int) $hari
        ]);
    }

    // ✅ Simpan BPM ke database
    public function simpanBpm(Request $request)
    {
        try {
            $request->validate([
                'hari_ke' => 'required|integer|min:1|max:7',
                'bpm' => 'required|integer'
            ]);
    
            $userId = Auth::id();
    
            // 🟢 DEBUG: Cek data request
            \Log::info('Data Request:', $request->all());
    
            // Ambil minggu terakhir
            $latestWeek = UserLatihanProgress::where('user_id', $userId)->max('minggu_ke');
            \Log::info('Latest Week: '.$latestWeek);
    
            $mingguKe = $latestWeek && $latestWeek > 0 ? $latestWeek : 1;
    
            // Cek minggu terakhir selesai (hari 7 ada)
            $hasCompletedWeek = UserLatihanProgress::where('user_id', $userId)
                ->where('minggu_ke', $mingguKe)
                ->where('hari_ke', 7)
                ->exists();
    
            \Log::info('Has Completed Week: '.($hasCompletedWeek ? 'Yes' : 'No'));
    
            // Jika minggu selesai dan mulai hari 1 lagi → minggu baru
            if ($hasCompletedWeek && $request->hari_ke == 1) {
                $mingguKe++;
            }
    
            // 🟢 DEBUG: Data yang akan disimpan
            \Log::info('Data akan disimpan:', [
                'user_id' => $userId,
                'hari_ke' => $request->hari_ke,
                'minggu_ke' => $mingguKe,
                'bpm' => $request->bpm
            ]);
    
            // Simpan atau update
            $result = UserLatihanProgress::updateOrCreate(
                [
                    'user_id' => $userId,
                    'hari_ke' => $request->hari_ke,
                    'minggu_ke' => $mingguKe,
                ],
                [
                    'bpm' => $request->bpm,
                    'status_selesai' => true,
                ]
            );
    
            \Log::info('Data berhasil disimpan:', $result->toArray());
    
            return response()->json(['success' => true, 'message' => 'Data BPM berhasil disimpan']);
        } catch (\Throwable $e) {
            // Log error detail ke laravel.log
            \Log::error('Error simpan BPM: '.$e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
    
            // Kirim response error detail untuk debugging
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

        public function mulaiBaru()
    {
        $userId = Auth::id();

        // Cari minggu terakhir user
        $latestWeek = UserLatihanProgress::where('user_id', $userId)->max('minggu_ke') ?? 0;

        // Buat minggu baru (hapus jika ingin kosongkan data sebelumnya)
        $mingguBaru = $latestWeek + 1;

        // Redirect ke halaman latihan hari 1 dengan minggu baru
        return redirect()->route('latihan.hari', ['hari' => 1, 'minggu' => $mingguBaru]);
    }

    

}
