<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
     public function index()
    {
        $salam = "Selamat Datang di Halaman Beranda";
        $penjelasan = "Ini adalah halaman beranda dari aplikasi Laravel sederhana.";
        return view('beranda', compact('salam', 'penjelasan'));
    }
}
