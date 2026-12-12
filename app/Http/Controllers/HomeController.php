<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.beranda');
    }

    public function katalogMenu()
    {
        $menu = Menu::with('kategori')->latest()->get();

        return view('user.katalog', compact('menu'));
    }
}