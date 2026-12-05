<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'kode'     => 'ITM001',
                'name'     => 'Laptop Gaming',
                'category' => 'electronics',
                'harga'    => 15000000,
                'stock'    => 5,
            ],
            [
                'kode'     => 'ITM002',
                'name'     => 'Mouse Wireless',
                'category' => 'electronics',
                'harga'    => 250000,
                'stock'    => 20,
            ],
            [
                'kode'     => 'ITM003',
                'name'     => 'Meja Kerja',
                'category' => 'furniture',
                'harga'    => 1200000,
                'stock'    => 8,
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
