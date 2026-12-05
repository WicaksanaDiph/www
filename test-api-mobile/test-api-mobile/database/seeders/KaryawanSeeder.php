<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $karyawans = [
            [
                'kode'       => 'KRY001',
                'name'       => 'Budi Santoso',
                'alamat'     => 'Jl. Merdeka No. 10, Surabaya',
                'telp'       => '081234567890',
                'pendidikan' => 'S1',
                'umur'       => 28,
            ],
            [
                'kode'       => 'KRY002',
                'name'       => 'Siti Aminah',
                'alamat'     => 'Jl. Diponegoro No. 25, Sidoarjo',
                'telp'       => '081298765432',
                'pendidikan' => 'D3',
                'umur'       => 25,
            ],
            [
                'kode'       => 'KRY003',
                'name'       => 'Agus Prasetyo',
                'alamat'     => 'Jl. Ahmad Yani No. 7, Gresik',
                'telp'       => '085612345678',
                'pendidikan' => 'SMA',
                'umur'       => 31,
            ],
            [
                'kode'       => 'KRY004',
                'name'       => 'Dewi Lestari',
                'alamat'     => 'Jl. Pahlawan No. 3, Malang',
                'telp'       => '087812345678',
                'pendidikan' => 'S1',
                'umur'       => 27,
            ],
            [
                'kode'       => 'KRY005',
                'name'       => 'Rudi Hartono',
                'alamat'     => 'Jl. Pemuda No. 15, Mojokerto',
                'telp'       => '082134567890',
                'pendidikan' => 'S2',
                'umur'       => 35,
            ],
        ];

        foreach ($karyawans as $karyawan) {
            Karyawan::updateOrCreate(['kode' => $karyawan['kode']], $karyawan);
        }
    }
}
