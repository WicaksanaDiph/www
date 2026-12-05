<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. GET: Membaca Data + Query Parameter (200 OK)
    public function index(Request $request)
    {
        $products = Product::query();

        // Menangkap Query Parameter: /api/products?category=electronics
        if ($request->has('category')) {
            $category = $request->query('category');
            $products->where('category', $category);
        }

        return response()->json([
            'success' => true,
            'data' => $products->get()
        ], 200);
    }

    // 2. GET: Path Variable / Route Parameter (200 OK / 404 Not Found)
    public function show(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Produk tidak ditemukan'
            ], 404); // 404 Not Found
        }

        return response()->json([
            'success' => true,
            'data' => $product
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
            ], 400); // 400 Bad Request
        }

        $newProduct = Product::create([
            'name' => $request->input('name'),
            'category' => $request->input('category', 'uncategorized'),
            'price' => $request->input('price'),
            'stock' => $request->input('stock', 0),
        ]);

        $newProduct['client_source'] = $clientApp ?? 'Unknown';

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data' => $newProduct
        ], 201); // 201 Created
    }

    // 4. PUT: Full Replacement (200 OK)
    public function updatePut(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // PUT mewajibkan penggantian SELURUH data. Jika field tidak dikirim, diisi null
        $product->update([
            'name' => $request->input('name', null),
            'category' => $request->input('category', null),
            'price' => $request->input('price', null),
            'stock' => $request->input('stock', null),
        ]);

        return response()->json([
            'method' => 'PUT (Full Replace)',
            'data' => $product
        ], 200);
    }

    // 5. PATCH: Partial Modification (200 OK)
    public function updatePatch(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // PATCH hanya memperbarui field yang dikirimkan saja
        if ($request->has('name')) $product->name = $request->input('name');
        if ($request->has('category')) $product->category = $request->input('category');
        if ($request->has('price')) $product->price = $request->input('price');
        if ($request->has('stock')) $product->stock = $request->input('stock');
        $product->save();

        return response()->json([
            'method' => 'PATCH (Partial Update)',
            'data' => $product
        ], 200);
    }

    // 6. DELETE: (204 No Content)
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $product->delete();

        // Menghapus resource dan mengembalikan response tanpa body
        return response()->noContent(); // Status Code 204 No Content
    }
}