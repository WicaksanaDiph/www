<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KaryawanController;
use Illuminate\Support\Facades\Route;

Route::resource('products', ProductController::class);
Route::resource('karyawan', KaryawanController::class);

Route::get('/', function () {
    return view('welcome');
});
