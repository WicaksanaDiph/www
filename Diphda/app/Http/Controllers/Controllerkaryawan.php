<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Controllerkaryawan extends Controller
{
    public function index()
    {
        $karyawan = DB::table('karyawan')->get();
        return view('Karyawan.Index', compact('karyawan'));
    }

    public function create()
    {
        return view('Karyawan.Create');
    }

    public function store(Request $request)
    {
        DB::table('karyawan')->insert([
            'kode'          => $request->kode,
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'telp'          => $request->telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pendidikan'    => $request->pendidikan,
        ]);

        return redirect('karyawan')->with('success', 'Data Karyawan berhasil ditambahkan!');
    }

    public function edit($kode)
    {
        $karyawan = DB::table('karyawan')->where('kode',$kode)->first();
        return view('Karyawan.Edit', compact('karyawan'));
    }

    public function update(Request $request,$kode)
    {
        DB::table('karyawan')->where('kode', $kode)->update([
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'telp'          => $request->telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pendidikan'    => $request->pendidikan,
        ]);

        return redirect('karyawan')->with('success', 'Data Karyawan berhasil diupdate!');
    }

    public function destroy($kode)
    {
        DB::table('karyawan')->where('kode', $kode)->delete();
        return redirect('karyawan')->with('success', 'Data Karyawan berhasil dihapus!');
    }
}