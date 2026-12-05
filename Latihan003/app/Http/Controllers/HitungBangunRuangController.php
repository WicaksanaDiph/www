<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungBangunRuangController extends Controller
{
    public function HitungStart()
    {
        return view('formBangunRuang');
    }

    public function HasilLuas(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $angka3 = $request->angka3;
        $hasil1 = 0;
        $hasil2 = 0;
        $hasil1 = $angka1 * $angka2 * $angka3;
        $hasil2 = 2 *(($angka1 * $angka2) + ($angka1 * $angka3) + ($angka2 * $angka3));
        echo "Volume Balok adalah ".$hasil1."cm^3";
        echo "Luas Permukaannya adalah ". $hasil2."cm^2";
    }
}