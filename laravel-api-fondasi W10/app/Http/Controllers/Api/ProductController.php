<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Mock Data Dummy Produk
    private static $products = [
        1 => ['id' => 1, 'name' => 'Laptop Gaming', 'category' => 'electronics', 'price' => 15000000, 'stock' => 5],
        2 => ['id' => 2, 'name' => 'Mouse Wireless', 'category' => 'electronics', 'price' => 250000, 'stock' => 20],
        3 => ['id' => 3, 'name' => 'Meja Kerja', 'category' => 'furniture', 'price' => 1200000, 'stock' => 8],
    ];

    // 1. GET: Membaca Data + Query Parameter (200 OK)
    public function index(Request $request)
    {
        $products = collect(self::$products);

        // /api/products?category=electronics
        if ($request->has('category')) {
            $category = $request->query('category');
            $products = $products->where('category', $category);
        }

        return response()->json([
            'success' => true,
            'data' => $products->values()
        ], 200);
    }

    // 2. GET: Path Variable (200 OK / 404 Not Found)
    public function show(string $id)
    {
        if (!array_key_exists($id, self::$products)) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => self::$products[$id]
        ], 200);
    }

    // 3. POST: Request Body & Headers (201 Created / 400 Bad Request)
    public function store(Request $request)
    {
        // Memeriksa Custom Header
        $clientApp = $request->header('X-Client-App');

        // Validasi Sederhana Request Body
        if (!$request->has('name') || !$request->has('price')) {
            return response()->json([
                'success' => false,
                'message' => 'Bad Request: Field name dan price wajib diisi'
            ], 400);
        }

        $newId = count(self::$products) + 1;
        $newProduct = [
            'id' => $newId,
            'name' => $request->input('name'),
            'category' => $request->input('category', 'uncategorized'),
            'price' => $request->input('price'),
            'stock' => $request->input('stock', 0),
            'client_source' => $clientApp ?? 'Unknown'
        ];

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data' => $newProduct
        ], 201);
    }

    // 4. PUT: Full Replacement (200 OK)
    public function updatePut(Request $request, string $id)
    {
        if (!array_key_exists($id, self::$products)) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // PUT mewajibkan penggantian SELURUH data. Jika field tidak dikirim, diisi null
        $updatedData = [
            'id' => (int) $id,
            'name' => $request->input('name', null),
            'category' => $request->input('category', null),
            'price' => $request->input('price', null),
            'stock' => $request->input('stock', null),
        ];

        return response()->json([
            'method' => 'PUT (Full Replace)',
            'data' => $updatedData
        ], 200);
    }

    // 5. PATCH: Partial Modification (200 OK)
    public function updatePatch(Request $request, string $id)
    {
        if (!array_key_exists($id, self::$products)) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $existingProduct = self::$products[$id];

        // PATCH hanya memperbarui field yang dikirimkan saja
        if ($request->has('name'))
            $existingProduct['name'] = $request->input('name');
        if ($request->has('price'))
            $existingProduct['price'] = $request->input('price');

        return response()->json([
            'method' => 'PATCH (Partial Update)',
            'data' => $existingProduct
        ], 200);
    }

    // 6. DELETE: (204 No Content)
    public function destroy(string $id)
    {
        if (!array_key_exists($id, self::$products)) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Menghapus resource dan mengembalikan response tanpa body
        return response()->noContent(); // Status Code 204 No Content
    }
}