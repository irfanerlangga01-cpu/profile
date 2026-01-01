<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $nama = "Ahmad Irfan";
        $nim = "2023150114";
        $email = "irfanamfibi@gmail.com";
        $no_hp = "082332845139";
        $bio = "Saya adalah seorang mahasiswa aktif di Universitas UNSIQ, jurusan Teknik Informatika. Saya memiliki minat yang besar dalam pengembangan perangkat lunak dan teknologi terbaru. Selain itu, saya juga aktif dalam berbagai kegiatan organisasi kampus dan komunitas teknologi.";
        return view('profile', compact('nama', 'nim', 'email', 'no_hp', 'bio'));
    }
}
