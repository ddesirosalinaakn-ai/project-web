<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@batik.com'],
            [
                'name' => 'Admin Batik',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Batik No. 1, Pacitan',
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@batik.com'],
            [
                'name' => 'Kasir Toko',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567891',
                'address' => 'Jl. Batik No. 1, Pacitan',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pembeli@batik.com'],
            [
                'name' => 'Pembeli Demo',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081234567892',
                'address' => 'Jl. Merdeka No. 10, Pacitan',
            ]
        );

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
