<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            ['nama_kategori' => 'Artisan Coffee', 'deskripsi' => 'Kopi espresso dan racikan barista'],
            ['nama_kategori' => 'Signature Drinks', 'deskripsi' => 'Signature Drinks Cafe Cery'],
            ['nama_kategori' => 'Non-Coffee', 'deskripsi' => 'Matcha, chocolate, dan teh pilihan'],
            ['nama_kategori' => 'Homemade Dessert', 'deskripsi' => 'Cake, tiramisu, dan pudding lembut'],
            ['nama_kategori' => 'Pastry & Bakery', 'deskripsi' => 'Croissant dan roti panggang hangat'],
        ];

        foreach ($daftarKategori as $kategori) {
            KategoriMenu::create($kategori);
        }
    }
}