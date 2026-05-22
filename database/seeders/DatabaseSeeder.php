<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin RentalKu',
            'email'    => 'admin@rentalku.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '081234567890',
            'address'  => 'Kantor Pusat RentalKu',
        ]);

        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'phone'    => '089876543210',
            'address'  => 'Jl. Merdeka No. 10, Jakarta',
            'nik'      => '3201234567890001',
        ]);

        $categories = [
            ['name' => 'Elektronik', 'icon' => 'laptop', 'description' => 'Perangkat elektronik dan gadget'],
            ['name' => 'Alat Camping', 'icon' => 'tree', 'description' => 'Peralatan untuk kegiatan camping'],
            ['name' => 'Alat Pesta', 'icon' => 'balloon', 'description' => 'Dekorasi dan perlengkapan pesta'],
            ['name' => 'Olahraga', 'icon' => 'bicycle', 'description' => 'Peralatan olahraga dan outdoor'],
            ['name' => 'Fotografi', 'icon' => 'camera', 'description' => 'Kamera dan aksesoris fotografi'],
            ['name' => 'Alat Konstruksi', 'icon' => 'tools', 'description' => 'Peralatan bangunan dan konstruksi'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Barang katalog dibuat oleh penyedia lewat dashboard agar halaman depan tidak penuh data contoh.
    }
}
