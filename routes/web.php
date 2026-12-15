<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriMenuController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum / tamu) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-menu', [HomeController::class, 'katalogMenu'])->name('user.katalog-menu');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua akun yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV USER (wajib login DAN role user) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/reservasi-saya', [ReservasiController::class, 'reservasiSaya'])->name('user.reservasi.index');
    Route::get('/keranjang', [ReservasiController::class, 'index'])->name('user.keranjang.index');
    Route::post('/keranjang/tambah/{menu}', [ReservasiController::class, 'tambah'])->name('user.keranjang.tambah');
    Route::patch('/keranjang/update/{id}', [ReservasiController::class, 'update'])->name('user.keranjang.update');
    Route::delete('/keranjang/hapus/{id}', [ReservasiController::class, 'hapus'])->name('user.keranjang.hapus');
    Route::post('/checkout', [ReservasiController::class, 'checkout'])->name('user.checkout');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('menu', MenuController::class);
    Route::resource('kategori', KategoriMenuController::class)->except('show');

    Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT, LUPA PASSWORD (dari Breeze) ===== //
require __DIR__.'/auth.php';