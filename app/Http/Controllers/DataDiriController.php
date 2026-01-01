<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDiriController extends Controller
{
     public function index()
    {
         $nama = "Ahmad Irfan";
        $nim = "2023150114";
        $alamat = "Wonosobo";
        $hobi = "Menonton film";
        return view('data_diri', compact('nama', 'nim', 'alamat', 'hobi'));
    }
}
