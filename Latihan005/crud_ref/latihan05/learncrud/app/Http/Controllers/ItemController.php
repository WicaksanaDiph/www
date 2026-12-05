<?php

namespace App\Http\Controllers;

use App\Models\Item;
use DB;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function testQuery(){
        $users = DB::table('sessions')->get();
        return response()->json([
            "users" => $users
        ]);
    }
    public function getAllItem(){
        $items = Item::all()->toArray();
        return view('items.list', ["items" => $items]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'       => 'required|string|max:20|unique:item,kode',
            'nama'       => 'required|string|max:100',
            'satuan'     => 'required|string|max:50',
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        return response()->json(Item::create($data), 201);
    }
    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:100',
            'satuan'     => 'required|string|max:50',
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        $item->update($data);
        return response()->json($item);
    }
    public function destroy(Item $item)
    {
        $item->delete();
        return response()->json(['message' => 'Item dihapus']);
    }
}
