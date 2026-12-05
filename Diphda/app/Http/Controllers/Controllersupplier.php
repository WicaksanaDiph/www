<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Controllersupplier extends Controller
{
    public function index()
    {
        $supplier = DB::table('supplier')->get();
        return view('Supplier.Index', compact('supplier'));
    }

    public function create()
    {
        return view('Supplier.Create');
    }

    public function store(Request $request)
    {
        DB::table('supplier')->insert([
            'kode'       => $request->kode,
            'nama'       => $request->nama,
            'alamat'     => $request->alamat,
            'telp'       => $request->telp,
            'perusahaan' => $request->perusahaan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('supplier')->with('success', 'Data Supplier berhasil ditambahkan!');
    }

    public function edit($kode)
    {
        $supplier = DB::table('supplier')->where('kode', $kode)->first();
        return view('Supplier.Edit', compact('supplier'));
    }

    public function update(Request $request, $kode)
    {
        DB::table('supplier')->where('kode', $kode)->update([
            'nama'       => $request->nama,
            'alamat'     => $request->alamat,
            'telp'       => $request->telp,
            'perusahaan' => $request->perusahaan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('supplier')->with('success', 'Data Supplier berhasil diupdate!');
    }

    public function destroy($kode)
    {
        DB::table('supplier')->where('kode', $kode)->delete();
        return redirect('supplier')->with('success', 'Data Supplier berhasil dihapus!');
    }
}