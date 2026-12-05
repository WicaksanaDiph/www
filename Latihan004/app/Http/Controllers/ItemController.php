<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        // Data dummy (hardcoded) berupa array of array. 
        // In the real world, bagian ini nantinya akan diganti dengan pemanggilan ke Model/Database.
        $kategori = "Elektronik & Aksesoris";
        $items = [
            ['id' => 1, 'nama' => 'Laptop Asus Vivobook', 'harga' => 8500000, 'stok' => 4, 'is_active' => true],
            ['id' => 2, 'nama' => 'Mouse Wireless Silent', 'harga' => 125000, 'stok' => 15, 'is_active' => true],
            ['id' => 3, 'nama' => 'Flashdisk 64GB USB 3.0', 'harga' => 85000, 'stok' => 0, 'is_active' => false],
        ];

        // Method compact() digunakan untuk mem-passing variabel $kategori dan $items ke file view blade.
        return view('katalog', compact('kategori', 'items'));
    }

    public function karyawan()
    {
        $kategori = "Data Karyawan";
        $karyawans = [
            ['id' => 1, 'nama' => 'Budi Santoso', 'gaji' => 8500000, 'lama_kerja' => 4, 'is_active' => true],
            ['id' => 2, 'nama' => 'Siti Aminah', 'gaji' => 12500000, 'lama_kerja' => 8, 'is_active' => true],
            ['id' => 3, 'nama' => 'Agus Supriyanto', 'gaji' => 4500000, 'lama_kerja' => 0, 'is_active' => false],
        ];

        return view('karyawan', compact('kategori', 'karyawans'));
    }

    public function supplier()
    {
        $kategori = "Data Supplier";
        $suppliers = [
            ['id' => 1, 'nama' => 'PT Maju Jaya', 'tagihan' => 15500000, 'jumlah_barang' => 120, 'is_active' => true],
            ['id' => 2, 'nama' => 'CV Sumber Makmur', 'tagihan' => 5000000, 'jumlah_barang' => 45, 'is_active' => true],
            ['id' => 3, 'nama' => 'Toko Laris', 'tagihan' => 0, 'jumlah_barang' => 0, 'is_active' => false],
        ];

        return view('supplier', compact('kategori', 'suppliers'));
    }

    public function pratikum()
    {
        $kategori = "Katalog Pratikum";
        $pratikums = [
            ['kode' => 'PRK-001', 'nama' => 'Praktikum Jaringan Komputer', 'kategori' => 'Jaringan',    'harga' => 350000, 'diskon' => 10],
            ['kode' => 'PRK-002', 'nama' => 'Praktikum Basis Data',        'kategori' => 'Database',    'harga' => 275000, 'diskon' => 20],
            ['kode' => 'PRK-003', 'nama' => 'Praktikum Pemrograman Web',   'kategori' => 'Web Dev',     'harga' => 300000, 'diskon' => 25],
            ['kode' => 'PRK-004', 'nama' => 'Praktikum Sistem Operasi',    'kategori' => 'OS',          'harga' => 225000, 'diskon' => 5],
            ['kode' => 'PRK-005', 'nama' => 'Praktikum Kecerdasan Buatan', 'kategori' => 'AI & ML',     'harga' => 500000, 'diskon' => 30],
        ];

        return view('pratikum', compact('kategori', 'pratikums'));
    }


    public function test()
    {
        $kategori = "Uji Coba Teks: Elektronik & Aksesoris";
        $items = [
            ['id' => 1, 'nama' => 'Laptop Asus Vivobook', 'harga' => 8500000, 'stok' => 4, 'is_active' => true],
            ['id' => 2, 'nama' => 'Mouse Wireless Silent', 'harga' => 125000, 'stok' => 15, 'is_active' => true],
            ['id' => 3, 'nama' => 'Flashdisk 64GB USB 3.0', 'harga' => 85000, 'stok' => 0, 'is_active' => false],
        ];

        return view('test', compact('kategori', 'items'));
    }
}