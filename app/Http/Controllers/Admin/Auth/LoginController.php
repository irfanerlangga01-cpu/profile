<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Halaman login admin
    public function showLoginForm()
    {
        return view('login');
    }

    // Proses login admin & user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin == 1) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->route('user.index2');
        }

        return back()->withErrors([
            'email' => 'Periksa kembali Email dan Password Anda!',
        ])->onlyInput('email');
    }

    // Logout admin & user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // ✅ perbaikan di sini
        return redirect()->route('admin.login');
    }
}
