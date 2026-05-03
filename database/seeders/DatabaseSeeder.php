<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Computer;
use App\Models\Package;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Akun Admin & Member
        User::create([
            'name' => 'Admin HMS',
            'email' => 'admin@hms.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kiki',
            'email' => 'kiki@member.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
            'balance' => 50000, // Saldo awal member
        ]);

        // 2. Bikin Data Komputer (PC)
        Computer::insert([
            ['pc_name' => 'PC-01', 'type' => 'Regular', 'status' => 'Available'],
            ['pc_name' => 'PC-02', 'type' => 'VIP', 'status' => 'Available'],
            ['pc_name' => 'PC-03', 'type' => 'Regular', 'status' => 'Available'],
            ['pc_name' => 'PC-04', 'type' => 'VIP', 'status' => 'Available'],
        ]);

        // 3. Bikin Data Paket Billing
        Package::insert([
            ['package_name' => 'Paket 1 Jam', 'duration' => 60, 'price' => 5000],
            ['package_name' => 'Paket 3 Jam', 'duration' => 180, 'price' => 13000],
            ['package_name' => 'Paket Begadang', 'duration' => 600, 'price' => 30000],
        ]);

        // 4. Bikin Data F&B (Produk Makanan/Minuman)
        Product::insert([
            ['product_name' => 'Indomie Goreng Telur', 'price' => 10000, 'stock' => 50],
            ['product_name' => 'Es Teh Manis', 'price' => 5000, 'stock' => 100],
            ['product_name' => 'Kopi Hitam', 'price' => 6000, 'stock' => 30],
        ]);
    }
}