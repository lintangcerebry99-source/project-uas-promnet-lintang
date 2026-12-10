<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        
    }

    public function katalogMenu()
    {
        return view('user.katalog.menu');
    }
}