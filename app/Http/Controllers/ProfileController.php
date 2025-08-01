<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'umur'      => 'required|integer|min:1|max:100',
            'gender'    => 'required|string',
            'activity'  => 'required|string',
            'bb'        => 'required|numeric|min:1',
            'tb'        => 'required|numeric|min:1',
            'goal'      => 'required|string|max:255',
            'email'     => 'required|email',
            'password'  => 'required|string|min:6',
        ]);

        $user = Auth::user();
        $user->name     = $request->name;
        $user->umur     = $request->umur;
        $user->gender   = $request->gender;
        $user->activity = $request->activity;
        $user->bb       = $request->bb;
        $user->tb       = $request->tb;
        $user->goal     = $request->goal;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
