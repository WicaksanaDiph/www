<?php

use App\Http\Controllers\api\ItemController;
use App\Http\Controllers\api\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\KaryawanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/products', [ItemController::class, "index"]);
    Route::get('/products/{kode}', [ItemController::class, 'show']);
    Route::post('/products', [ItemController::class, 'store']);
    Route::put('/products/{kode}', [ItemController::class, 'updatePut']);
    Route::patch('/products/{kode}', [ItemController::class, 'updatePatch']);
    Route::delete('/products/{kode}', [ItemController::class, 'destroy']);
});

Route::get('/greet', [CounterController::class, "greet"]);
Route::get('/ping', [CounterController::class, "ping"]);
Route::get('/test-item', [CounterController::class, "item"]);


// Route utk REST API


// Route untuk get karyawan
Route::get('/karyawans', [KaryawanController::class, "index"]);
Route::post('/karyawans', [KaryawanController::class, 'store']);
Route::put('/karyawans/{kode}', [KaryawanController::class, 'update']);
Route::delete('/karyawans/{kode}', [KaryawanController::class, 'destroy']);
