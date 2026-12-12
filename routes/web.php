<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-menu', [HomeController::class, 'katalogMenu'])->name('user.katalog-menu');

Route::middleware('auth')->prefix('reservasi')->name('user.reservasi.')->group(function () {
    Route::get('/', [ReservasiController::class, 'index'])->name('index');
    Route::get('/buat', [ReservasiController::class, 'create'])->name('create');
    Route::post('/', [ReservasiController::class, 'store'])->name('store');
    Route::delete('/{reservasi}', [ReservasiController::class, 'destroy'])->name('destroy');
});

// ===== POV ADMIN ===== //
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-menu', [MenuController::class, 'index'])->name('data-menu');
    Route::get('/data-menu/tambah', [MenuController::class, 'create'])->name('data-menu.create');
    Route::post('/data-menu', [MenuController::class, 'store'])->name('data-menu.store');
    Route::get('/data-menu/{menu}/edit', [MenuController::class, 'edit'])->name('data-menu.edit');
    Route::put('/data-menu/{menu}', [MenuController::class, 'update'])->name('data-menu.update');
    Route::delete('/data-menu/{menu}', [MenuController::class, 'destroy'])->name('data-menu.destroy');
});

require __DIR__.'/auth.php';