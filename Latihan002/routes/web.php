<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('helo', function () {
    return 'dinamika';
});

Route::get('profil/{nama}/{umur}', function ($nama, $umur) {
    return 'Nama saya '. $nama.', umur saya '. $umur. ' tahun.';
});