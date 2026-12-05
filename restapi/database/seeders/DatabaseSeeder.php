<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            ['id' => 1, 'name' => 'Laptop Gaming', 'category' => 'electronics', 'price' => 15000000, 'stock' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Mouse Wireless', 'category' => 'electronics', 'price' => 250000, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Meja Kerja', 'category' => 'furniture', 'price' => 1200000, 'stock' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}