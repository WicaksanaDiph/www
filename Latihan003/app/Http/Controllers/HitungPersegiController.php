<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungPersegiController extends Controller
{
    public function PersegiStart()
    {
        return view('formPersegi');
    }

    public function HasilPersegi(Request $request)
    {
        $angka1 = $request->angka1;
        $hasil1 = 0;
        $hasil2 = 0;
        $hasil1 = $angka1 * $angka1;
        $hasil2 = $angka1 * 4;
        echo "Luas persegi adalah ".$hasil1."cm^2 dan ";
        echo "Keliling Perseginya adalah ". $hasil2."cm";
    }
}