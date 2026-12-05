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
            ['kode' => 'K01', 'nama' => 'Item 1', 'satuan' => 'pcs',   'harga_jual' => 11000, 'harga_beli' => 9000],
            ['kode' => 'K02', 'nama' => 'Item 2', 'satuan' => 'box',   'harga_jual' => 45000, 'harga_beli' => 38000],
            ['kode' => 'K03', 'nama' => 'Item 3', 'satuan' => 'kg',    'harga_jual' => 28000, 'harga_beli' => 24500],
            ['kode' => 'K04', 'nama' => 'Item 4', 'satuan' => 'liter', 'harga_jual' => 17500, 'harga_beli' => 14000],
            ['kode' => 'K05', 'nama' => 'Item 5', 'satuan' => 'pack',  'harga_jual' => 9500,  'harga_beli' => 7200]
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
