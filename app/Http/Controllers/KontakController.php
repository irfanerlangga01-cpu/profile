<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
     public function index()
    {
        $email = "irfanamfibi@gmail.com";
        $no_hp = "082332845139";
        return view('kontak', compact('email', 'no_hp'));
    }

    public function kirim(Request $request)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');
        $no_hp = $request->input('no_hp');
        $pesan = $request->input('pesan');

        $text = "Nama: $nama\nEmail: $email\nNo HP: $no_hp\nPesan: $pesan";
        $no_tujuan = "6285729670954";
        $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=" . urlencode($text);

        return redirect()->away($url);
    }
}
