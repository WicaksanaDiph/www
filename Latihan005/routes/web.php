<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('helo', function () {
    return 'dinamika';
});

Route::get('profil/{nama}/{umur}', function ($nama, $umur) {
    return 'Nama saya '. $nama.', umur saya '. $umur. ' tahun.';
});

// CRUD Items Routes
Route::get('items', [ItemController::class, 'index']);
Route::post('items', [ItemController::class, 'store']);
Route::put('items/{id}', [ItemController::class, 'update']);
Route::delete('items/{id}', [ItemController::class, 'destroy']);