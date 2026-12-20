<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'bagus12@plantshop.test'],
            [
                'nama' => 'Bagus',
                'password' => Hash::make('admin123'),
                'telp' => '081234567890',
                'alamat' => 'Jl. Raya Pagu No. 10, Kediri',
                'photo' => 'default.png',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'burhangeming@plantshop.test'],
            [
                'nama' => 'Burhan',
                'password' => Hash::make('user123'),
                'telp' => '082345678901',
                'alamat' => 'Jl. Joyoboyo No. 25, Kediri',
                'photo' => 'default.png',
                'role' => 'user',
            ]
        );
    }
}