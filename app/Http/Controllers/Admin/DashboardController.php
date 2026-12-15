<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu     = Menu::count();
        $totalKategori = KategoriMenu::count();
        $menuTersedia  = Menu::where('stok', '>', 0)->count();
        $menuHabis     = Menu::where('stok', 0)->count();
        $reservasiHariIni = Reservasi::whereDate('tanggal_reservasi', today())->count();
        $reservasiPending = Reservasi::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalKategori',
            'menuTersedia',
            'menuHabis',
            'reservasiHariIni',
            'reservasiPending'
        ));
    }
}