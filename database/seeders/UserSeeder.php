<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Cery Coffee',
            'email'    => 'admin@cery.test',
            'role'     => 'admin',
            'password' => 'password',
        ]);

        User::create([
            'name'     => 'Customer Cery Coffee',
            'email'    => 'user@cery.test',
            'role'     => 'user',
            'password' => 'password',
        ]);
    }
}
