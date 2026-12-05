<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request){
        $query = Karyawan::query();

        // kalo semisal ada request di route /products?category=electronics
        if ($request->has('category')) { // buat ngecek apakah ada key di category di request
            $query->where('category', $request->query('category')); // nambah syntax where di query sql dgn value dri request
        }

        return response()->json([
            'success' => true,
            'data' => $query->get()
        ],200);
    }
    public function store(Request $request){
        $data = $request->validate([
            "kode" => "required|unique:karyawans|string",
            "name" => "required|string",
            "alamat" => "required|string",
            "telp" => "required|string",
            "pendidikan" => "required|string",
            "umur" => "required|numeric"
        ]);

        Karyawan::create($data);
    }
    public function destroy(string $kode){
        $karyawan = Karyawan::find($kode);

        if(!$karyawan){
            return response()->json([
                "success" => false,
                "message" => "data tidak ditemukan"
            ], 404);
        }

        $karyawan->delete();
        return response()->noContent();
    }
    public function update(string $kode, Request $request){
        $data = $request->validate([
            "kode" => "required|exists:karyawans|string",
            "name" => "required|string",
            "alamat" => "required|string",
            "telp" => "required|string",
            "pendidikan" => "required|string",
            "umur" => "required|numeric"
        ]);

        $affected = Karyawan::find($kode)->update($data);
        if($affected == 0){
            return response()->json([
                "success" => true,
                "message" => "Sukses di update"
            ]);
        }
    }
}
