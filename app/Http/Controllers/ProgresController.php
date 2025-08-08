<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLatihanProgress;
use Carbon\Carbon;

class ProgresController extends Controller
{
    public function hasilVo2max(Request $request)
    {
        $user = Auth::user();

        // ==========================
        // 1️⃣ Ambil semua minggu (untuk dropdown)
        // ==========================
        $mingguData = UserLatihanProgress::where('user_id', $user->id)
            ->where('hari_ke', 1) // hanya ambil hari pertama sebagai patokan minggu
            ->orderBy('minggu_ke')
            ->get(['minggu_ke', 'created_at']);

        $mingguList = [];
        foreach ($mingguData as $data) {
            $tanggalMulai = Carbon::parse($data->created_at);
            $tanggalAkhir = $tanggalMulai->copy()->addDays(6);
            $mingguList[] = [
                'minggu' => $data->minggu_ke,
                'tanggal_mulai' => $tanggalMulai->format('d/m'),
                'tanggal_akhir' => $tanggalAkhir->format('d/m')
            ];
        }

        // ==========================
        // 2️⃣ Ambil data BPM (default minggu terakhir)
        // ==========================
        $latestWeek = $request->input('week');

        if (!$latestWeek) {
            // Jika tidak ada pilihan user, ambil minggu terakhir otomatis
            $latestWeek = UserLatihanProgress::where('user_id', $user->id)
                ->max('minggu_ke') ?? 1;
        }

        $bpmData = UserLatihanProgress::where('user_id', $user->id)
            ->where('minggu_ke', $latestWeek)
            ->orderBy('hari_ke')
            ->pluck('bpm', 'hari_ke')
            ->toArray();

        // Default 0 untuk hari yang belum ada
        $bpmData = array_replace(array_fill(1, 7, 0), $bpmData);

        // ==========================
        // 3️⃣ Hitung VO2Max (hanya jika hari ke-7 tersedia)
        // ==========================
        $progress = $bpmData[7] ?? null;
        $bpm_rest = ($progress && $progress > 0) ? $progress * 4 : null;

        $hr_max = 220 - intval($user->usia);

        $vo2max = null;
        $kategori = '-';

        if ($bpm_rest && $bpm_rest > 0) {
            $vo2max = 15 * ($hr_max / $bpm_rest);

            if ($vo2max < 28) $kategori = 'Poor';
            elseif ($vo2max < 35) $kategori = 'Fair';
            elseif ($vo2max < 40.3) $kategori = 'Good';
            elseif ($vo2max < 50) $kategori = 'Excellent';
            else $kategori = 'Superior';
        }

        // ==========================
        // 4️⃣ Hitung BMI
        // ==========================
        $bmi = null;
        $bmiKategori = '-';

        $tb = floatval($user->tb);
        $bb = floatval($user->bb);

        if ($tb > 0 && $bb > 0) {
            $tinggiMeter = $tb >= 3 ? $tb / 100 : $tb;
            $bmi = $bb / ($tinggiMeter * $tinggiMeter);

            if ($bmi < 18.5) $bmiKategori = 'Underweight';
            elseif ($bmi < 24.9) $bmiKategori = 'Normal weight';
            elseif ($bmi < 29.9) $bmiKategori = 'Overweight';
            else $bmiKategori = 'Obese';
        }

        // ==========================
        // 5️⃣ Kirim data ke view
        // ==========================
        return view('progres', [
            'user' => $user,
            'vo2max' => $vo2max,
            'kategori' => $kategori,
            'bpmData' => $bpmData,
            'bmi' => $bmi,
            'bmiKategori' => $bmiKategori,
            'mingguList' => $mingguList,
            'latestWeek' => $latestWeek
        ]);
    }
}
