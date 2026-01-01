<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

// ================== HALAMAN UMUM ==================
Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda.index');
Route::get('/data_diri', [DataDiriController::class, 'index'])->name('data_diri.index');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');

// Resource aktivitas
Route::resource('aktivitas', AktivitasController::class)->names([
    'index' => 'aktivitas',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
]);


// ================== ADMIN ==================
Route::prefix('admin')->name('admin.')->group(function () {

    // Halaman login admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // Area dashboard admin
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    });
});

// Halaman user biasa
Route::get('/index2', function () {
    return view('user.index2');
})->name('user.index2');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
