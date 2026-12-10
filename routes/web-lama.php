<?php
 
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
 
// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-menu', [HomeController::class, 'katalogMenu'])->name('user.katalog-menu');
 
// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/data-menu', [MenuController::class, 'index'])->name('data-menu');
});
