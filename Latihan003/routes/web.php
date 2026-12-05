<?php
use App\Http\Controllers\DiskonBelanjaController;
use App\Http\Controllers\HitungBangunRuangController;
use App\Http\Controllers\KaryawanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KalkulatorController;
use App\Http\Controllers\HitungKubusController;
use App\Http\Controllers\HitungPersegiController;
use App\Http\Controllers\HitungPersegiPanjangController;
use App\Http\Controllers\HitungLingkaranController;
use App\Http\Controllers\HitungTabungController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('products', 
[ProductController::class, 'product']);

Route::get('xproducts', 
[ProductController::class, 'detailproduct']);

Route::get('products/{id}/{nama}', 
[ProductController::class, 'notaproduct']);

Route::get('formkaryawan',
    [KaryawanController::class, 'formkaryawan']);

Route::post('insertkaryawan',
    [KaryawanController::class, 'insertkaryawan']);

Route::get('kalkulatorstart',
    [KalkulatorController::class, 'kalkulatorstart']);

Route::post('kalkulatorhasil',
    [KalkulatorController::class, 'kalkulatorhasil']);

Route::get('DiskonBelanjaStart',
    [DiskonBelanjaController::class, 'DiskonBelanjaStart']);

Route::post('DiskonHasil',
    [DiskonBelanjaController::class, 'DiskonHasil']);

Route::get('HitungStart',
    [HitungBangunRuangController::class, 'HitungStart']);

Route::post('HasilLuas',
    [HitungBangunRuangController::class, 'HasilLuas']);

Route::get('KubusStart',
    [HitungKubusController::class, 'KubusStart']);

Route::post('HasilKubus',
    [HitungKubusController::class, 'HasilKubus']);

Route::get('PersegiStart',
    [HitungPersegiController::class, 'PersegiStart']);

Route::post('HasilPersegi',
    [HitungPersegiController::class, 'HasilPersegi']);

Route::get('PPanjangStart',
    [HitungPersegiPanjangController::class, 'PPanjangStart']);

Route::post('HasilPPanjang',
    [HitungPersegiPanjangController::class, 'HasilPPanjang']);

Route::get('LingkaranStart',
    [HitungLingkaranController::class, 'LingkaranStart']);

Route::post('HasilLingkaran',
    [HitungLingkaranController::class, 'HasilLingkaran']);

Route::get('TabungStart',
    [HitungTabungController::class, 'TabungStart']);

Route::post('HasilTabung',
    [HitungTabungController::class, 'HasilTabung']);

