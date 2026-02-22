<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        User::create([
            'name'     => 'Admin RentalKu',
            'email'    => 'admin@rentalku.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '081234567890',
            'address'  => 'Kantor Pusat RentalKu',
        ]);

        // Create sample user
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'phone'    => '089876543210',
            'address'  => 'Jl. Merdeka No. 10, Jakarta',
            'nik'      => '3201234567890001',
        ]);

        // Categories
        $categories = [
            ['name' => 'Elektronik',       'icon' => 'laptop',      'description' => 'Perangkat elektronik dan gadget'],
            ['name' => 'Alat Camping',     'icon' => 'tree',        'description' => 'Peralatan untuk kegiatan camping'],
            ['name' => 'Alat Pesta',       'icon' => 'balloon',     'description' => 'Dekorasi dan perlengkapan pesta'],
            ['name' => 'Olahraga',         'icon' => 'bicycle',     'description' => 'Peralatan olahraga dan outdoor'],
            ['name' => 'Fotografi',        'icon' => 'camera',      'description' => 'Kamera dan aksesoris fotografi'],
            ['name' => 'Alat Konstruksi',  'icon' => 'tools',       'description' => 'Peralatan bangunan dan konstruksi'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Sample items
        $items = [
            ['category_id' => 1, 'name' => 'Laptop Gaming ASUS ROG',     'price_per_day' => 150000, 'stock' => 3, 'condition' => 'Sangat Baik', 'description' => 'Laptop gaming dengan spesifikasi tinggi, cocok untuk gaming dan desain grafis.'],
            ['category_id' => 1, 'name' => 'Proyektor Full HD',           'price_per_day' => 200000, 'stock' => 2, 'condition' => 'Baik',        'description' => 'Proyektor Full HD 3000 lumens cocok untuk presentasi atau nonton film.'],
            ['category_id' => 1, 'name' => 'Speaker Bluetooth JBL',      'price_per_day' => 50000,  'stock' => 5, 'condition' => 'Baru',        'description' => 'Speaker portabel dengan bass yang kuat dan tahan air.'],
            ['category_id' => 2, 'name' => 'Tenda Dome 4 Orang',         'price_per_day' => 80000,  'stock' => 4, 'condition' => 'Baik',        'description' => 'Tenda camping kapasitas 4 orang, waterproof, mudah dipasang.'],
            ['category_id' => 2, 'name' => 'Sleeping Bag -5°C',          'price_per_day' => 40000,  'stock' => 6, 'condition' => 'Baik',        'description' => 'Sleeping bag untuk suhu dingin hingga -5°C, ringan dan kompak.'],
            ['category_id' => 3, 'name' => 'Sound System 5000 Watt',     'price_per_day' => 500000, 'stock' => 1, 'condition' => 'Baik',        'description' => 'Sound system komplit untuk pesta dan event besar.'],
            ['category_id' => 3, 'name' => 'Meja Lipat Set (10 pcs)',     'price_per_day' => 150000, 'stock' => 5, 'condition' => 'Baik',        'description' => 'Set meja lipat untuk pesta dan acara, kapasitas 8 orang/meja.'],
            ['category_id' => 4, 'name' => 'Sepeda Gunung MTB',          'price_per_day' => 100000, 'stock' => 4, 'condition' => 'Sangat Baik', 'description' => 'Sepeda gunung 21 speed, cocok untuk jalur off-road maupun kota.'],
            ['category_id' => 5, 'name' => 'Kamera DSLR Canon EOS 90D',  'price_per_day' => 250000, 'stock' => 2, 'condition' => 'Sangat Baik', 'description' => 'Kamera DSLR profesional dengan lensa kit 18-55mm.'],
            ['category_id' => 5, 'name' => 'Drone DJI Mini 3 Pro',       'price_per_day' => 350000, 'stock' => 1, 'condition' => 'Baru',        'description' => 'Drone kamera 4K dengan gimbal 3-axis, mudah dikontrol.'],
            ['category_id' => 6, 'name' => 'Mesin Bor Listrik Bosch',    'price_per_day' => 75000,  'stock' => 3, 'condition' => 'Baik',        'description' => 'Mesin bor 800W cocok untuk kebutuhan renovasi rumah.'],
            ['category_id' => 6, 'name' => 'Scaffolding 6 Meter',        'price_per_day' => 200000, 'stock' => 2, 'condition' => 'Baik',        'description' => 'Scaffolding tubular untuk pekerjaan di ketinggian.'],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
