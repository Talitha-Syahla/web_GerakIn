<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use App\Services\GoogleCalendarService;
use Illuminate\Support\Facades\Log;

class GoogleReminderController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return redirect('/profil')->withErrors($validator)->withInput();
        }
        session(['reminder_dates' => $validator->validated()]);

        return Socialite::driver('google')
            ->scopes(['https://www.googleapis.com/auth/calendar.events'])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    public function handleGoogleCallback(GoogleCalendarService $calendarService)
    {
        // Ambil tanggal dari session SEBELUM melakukan apapun
        $reminderDates = session('reminder_dates');

        // Periksa apakah data tanggal ada. Jika tidak, hentikan proses.
        if (!$reminderDates) {
            return redirect('/profil')->with('error', 'Sesi pemilihan tanggal tidak ditemukan. Silakan coba lagi.');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $user = auth()->user();

            $tokenData = [
                'access_token'  => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken,
                'expires_in'    => $googleUser->expiresIn,
                'created'       => time()
            ];

            $calendarService->saveTokenForUser($user, $tokenData);

            // --- KEMBALI KE FUNGSI ASLI ---
            // Memanggil metode untuk membuat event berulang dengan tanggal dari session.
            $calendarService->createEvent(
                $user,
                $reminderDates['start_date'],
                $reminderDates['end_date']
            );
            // -----------------------------

            // Hapus data session setelah berhasil digunakan
            session()->forget('reminder_dates');

            return redirect('/profil')->with('success', 'Jadwal reminder berhasil ditambahkan ke Google Calendar Anda!');

        } catch (\Throwable $e) {
            // Hapus juga data session jika terjadi error
            session()->forget('reminder_dates');
            
            // Catat error dan kembalikan ke pengguna
            Log::error('Gagal memproses Google Callback: ' . $e->getMessage());
            return redirect('/profil')->with('error', 'Terjadi kesalahan saat membuat jadwal di kalender. Silakan coba lagi.');
        }
    }
}