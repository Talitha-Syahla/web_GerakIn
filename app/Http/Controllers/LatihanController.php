<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LatihanController extends Controller
{
    public function index()
    {
        return view('latihan');
    }

    public function hari1()
    {
        $user = Auth::user(); // ambil data user yang login
        return view('hari1', compact('user')); 
    }
}
