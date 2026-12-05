<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungTabungController extends Controller
{
    public function TabungStart()
    {
        return view('formTabung');
    }

    public function HasilTabung(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;    
        $hasil1 = 0;
        $hasil2 = 0;
        $hasil1 = (($angka1 * $angka1 )* 3.14) * $angka2;
        $hasil2 = ($angka1 * 2) * 3.14 * ($angka1 + $angka2);
        echo "Luas Tabung adalah ".$hasil1."cm^3";
        echo "Luas Permukaannya adalah ". $hasil2."cm^2";
    }
}