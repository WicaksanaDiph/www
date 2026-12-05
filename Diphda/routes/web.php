<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controllerkaryawan;
use App\Http\Controllers\Controllersupplier;

Route::get('/', function () {
    return redirect('karyawan');
});

// ROUTE KARYAWAN
Route::get('/karyawan', [Controllerkaryawan::class, 'index']);
Route::get('/karyawan/create', [Controllerkaryawan::class, 'create']);
Route::post('/karyawan/store', [Controllerkaryawan::class, 'store']);
Route::get('/karyawan/edit/{kode}', [Controllerkaryawan::class, 'edit']);
Route::put('/karyawan/update/{kode}', [Controllerkaryawan::class, 'update']);
Route::delete('/karyawan/delete/{kode}', [Controllerkaryawan::class, 'destroy']);

// ROUTE SUPPLIER
Route::get('/supplier', [Controllersupplier::class, 'index']);
Route::get('/supplier/create', [Controllersupplier::class, 'create']);
Route::post('/supplier/store', [Controllersupplier::class, 'store']);
Route::get('/supplier/edit/{kode}', [Controllersupplier::class, 'edit']);
Route::put('/supplier/update/{kode}', [Controllersupplier::class, 'update']);
Route::delete('/supplier/delete/{kode}', [Controllersupplier::class, 'destroy']);

Route::get('/', function () {
    return view('welcome');
});

