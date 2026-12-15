<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
public function run(): void
{
    $coffee    = KategoriMenu::where('nama_kategori', 'Artisan Coffee')->first()->id;
    $nonCoffee = KategoriMenu::where('nama_kategori', 'Signature Drinks')->first()->id; 
    $dessert   = KategoriMenu::where('nama_kategori', 'Homemade Dessert')->first()->id;
    $pastry    = KategoriMenu::where('nama_kategori', 'Pastry & Bakery')->first()->id;

    $daftarMenu = [
        ['kategori_menu_id' => $coffee,    'nama_menu' => 'Classic Americano', 'harga' => 26000, 'stok' => 14, 'deskripsi' => 'Espresso klasik dengan air mineral panas atau dingin.'],
        ['kategori_menu_id' => $coffee,    'nama_menu' => 'Creamy Mocha',      'harga' => 30000, 'stok' => 12, 'deskripsi' => 'Perpaduan espresso, cokelat premium, dan susu segar.'],
        ['kategori_menu_id' => $coffee,    'nama_menu' => 'Hot Cafe Latte',    'harga' => 28000, 'stok' => 15, 'deskripsi' => 'Espresso lembut dengan steamed milk dan latte art.'],
        ['kategori_menu_id' => $nonCoffee, 'nama_menu' => 'Caramel Matcha',    'harga' => 32000, 'stok' => 16, 'deskripsi' => 'Matcha Jepang autentik dengan saus karamel manis.'],
        ['kategori_menu_id' => $dessert,   'nama_menu' => 'Tiramisu Cake',     'harga' => 35000, 'stok' => 10, 'deskripsi' => 'Dessert khas Italia dengan lapisan krim mascarpone dan kopi.'],
        ['kategori_menu_id' => $pastry,    'nama_menu' => 'Classic Cheesecake','harga' => 31000, 'stok' => 17, 'deskripsi' => 'Cheesecake panggang lembut dengan dasar biskuit renyah.'],
    ];

    foreach ($daftarMenu as $item) {
        Menu::create($item);
    }
}
}