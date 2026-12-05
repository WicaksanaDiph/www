<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('helo', function () {
    return 'dinamika';
});


Route::get('/test',
    [ItemController::class, 'test']);

Route::get('/katalog',
[ItemController::class, 'index']);

Route::get('karyawan',
[ItemController::class, 'karyawan']);

Route::get('supplier',
[ItemController::class, 'supplier']);

Route::get('pratikum',
[ItemController::class, 'pratikum']);
