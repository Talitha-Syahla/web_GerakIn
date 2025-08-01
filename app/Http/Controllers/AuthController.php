<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('masuk'); // Halaman login kamu
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Coba login
        if (Auth::attempt($credentials)) {
            // Jika sukses login
            return redirect()->intended('/home'); // ganti sesuai rute tujuan
        }

        // Jika gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'umur'     => 'required|integer',
            'gender'   => 'required|string',
            'activity' => 'required|string',
            'bb'       => 'required|numeric',
            'tb'       => 'required|numeric',
            'goal'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $request->nama,
            'umur'     => $request->umur,
            'gender'   => $request->gender,
            'activity' => $request->activity,
            'bb'       => $request->bb,
            'tb'       => $request->tb,
            'goal'     => $request->goal,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan masuk.');
    }

    public function profil()
    {
        $user = Auth::user(); // ambil user yang sedang login
        return view('profil', compact('user'));
    }
}