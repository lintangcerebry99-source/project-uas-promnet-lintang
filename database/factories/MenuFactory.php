<?php

namespace Database\Factories;

use App\Models\KategoriMenu;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        $awalan = ['Iced', 'Hot', 'Creamy', 'Signature', 'Caramel', 'Classic', 'Velvet'];
        $nama   = ['Latte', 'Macchiato', 'Matcha', 'Mocha', 'Tiramisu', 'Cheesecake', 'Croissant', 'Brownies', 'Choco', 'Americano'];

        return [
            'kategori_menu_id' => KategoriMenu::inRandomOrder()->value('id'),
            'nama_menu'        => fake()->randomElement($awalan) . ' ' . fake()->randomElement($nama) . ' ' . fake()->word(),
            'harga'            => fake()->numberBetween(18, 45) * 1000,
            'stok'             => fake()->numberBetween(0, 25),
            'deskripsi'        => fake()->sentence(10),
            'gambar'           => null,
        ];
    }
}