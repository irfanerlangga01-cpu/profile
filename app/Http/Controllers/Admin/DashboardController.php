<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.auth.index'); // pastikan file resources/views/admin/auth/index.blade.php ada
    }
}