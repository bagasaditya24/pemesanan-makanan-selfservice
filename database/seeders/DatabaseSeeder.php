<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Data Meja
        Table::create(['table_number' => '01', 'qr_token' => Str::random(10)]);
        Table::create(['table_number' => '02', 'qr_token' => Str::random(10)]);
        Table::create(['table_number' => '03', 'qr_token' => Str::random(10)]);

        // 2. Buat Data Kategori
        $makanan = Category::create(['name' => 'Makanan Utama', 'slug' => 'makanan-utama']);
        $minuman = Category::create(['name' => 'Minuman Segar', 'slug' => 'minuman-segar']);

        // 3. Buat Data Menu
        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Nasi Goreng Spesial',
            'description' => 'Nasi goreng dengan telur mata sapi, suwiran ayam, dan kerupuk.',
            'price' => 25000,
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Mie Goreng Seafood',
            'description' => 'Mie goreng dengan topping udang dan cumi segar.',
            'price' => 30000,
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $minuman->id,
            'name' => 'Es Teh Manis',
            'description' => 'Es teh manis segar pelepas dahaga.',
            'price' => 5000,
            'is_available' => true,
        ]);
    }
}