<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    // Menampilkan halaman utama + kirim data ke view
    public function index()
    {
        $item = DB::table('items')->orderBy('id', 'desc')->get();
        return view('index', compact('item'));
    }

    // CREATE: Menyimpan data baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'store')
                ->withInput()
                ->with('open_modal', 'tambah');
        }

        DB::table('items')->insert([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->back()->with('success', 'Item berhasil ditambahkan!');
    }

    // UPDATE: Memperbarui data berdasarkan ID
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'update')
                ->withInput()
                ->with('open_modal', 'edit')
                ->with('edit_id', $id);
        }

        DB::table('items')->where('id', $id)->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'updated_at'  => now(),
        ]);

        return redirect()->back()->with('success', 'Item berhasil diperbarui!');
    }

    // DELETE: Menghapus data berdasarkan ID
    public function destroy($id)
    {
        DB::table('items')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Item berhasil dihapus!');
    }
}
