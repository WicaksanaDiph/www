<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Item::query();

        // kalo semisal ada request di route /products?category=electronics
        if ($request->has('category')) { // buat ngecek apakah ada key di category di request
            $query->where('category', $request->query('category')); // nambah syntax where di query sql dgn value dri request
        }

        return response()->json([
            'success' => true,
            'data' => $query->get()
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $clientApp = $request->header('X-Client-App');

        // kode wajib diisi karena bukan auto-increment
        if (!$request->has('kode') || !$request->has('name') || !$request->has('harga')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Field kode, name, dan harga wajib diisi'
            ], 422);
        }

        if($request->has('stock') | $request->has('stok')){
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Field stok harus kosong !'
            ], 422);
        }
        $exisKode = Item::find($request->input('kode'));
        // kode sudah dipakai
        if($exisKode){
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Kode produk sudah digunakan',
                'existing_kode' => $exisKode
            ], 409);
        }

        $item = Item::create([
            'kode'     => $request->input('kode'),
            'name'     => $request->input('name'),
            'category' => $request->input('category', 'uncategorized'),
            'harga'    => $request->input('harga'),
            'stock'    => $request->input('stock', 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data' => $item,
            'client_source' => $clientApp ?? 'Unknown'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $kode)
    {
        $item = Item::find($kode);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Produk Tidak Ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePut(Request $request, string $kode)
    {
        $item = Item::find($kode);

        if (!$item) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // PUT mewajibkan SELURUH field dikirim (kolom di DB tidak boleh null)
        foreach (['name', 'category', 'harga', 'stock'] as $field) {
            if (!$request->has($field)) {
                return response()->json([
                    'message' => "Bad Request: PUT wajib mengirim semua field, field $field kosong"
                ], 400);
            }
        }

        $item->update([
            'name'     => $request->input('name'),
            'category' => $request->input('category'),
            'harga'    => $request->input('harga'),
            'stock'    => $request->input('stock'),
        ]);

        return response()->json([
            'success' => 'PUT (Full Replace)',
            'data' => $item
        ], 200);
    }
    public function updatePatch(Request $request, string $kode){
        $item = Item::find($kode);

        if (!$item) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Hanya field yang dikirim yang diubah
        $item->update($request->only(['name', 'category', 'harga', 'stock']));

        return response()->json([
            'method' => 'PATCH (Partial Update)',
            'data' => $item
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode)
    {
        $item = Item::find($kode);

        if (!$item) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $item->delete();

        return response()->noContent();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }
}
