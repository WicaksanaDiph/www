<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungPersegiPanjangController extends Controller
{
    public function PPanjangStart()
    {
        return view('formPPanjang');
    }

    public function HasilPPanjang(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $hasil1 = 0;
        $hasil2 = 0;
        $hasil1 = $angka1 * $angka2;
        $hasil2 = ($angka1 * 2) + ($angka2 * 2);
        echo "Luas Persegi Panjang adalah ".$hasil1."cm^2.";
        echo "Luas Kelilingnya adalah ". $hasil2."cm.";
    }
}