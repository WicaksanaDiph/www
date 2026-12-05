<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungKubusController extends Controller
{
    public function KubusStart()
    {
        return view('formKubus');
    }

    public function HasilKubus(Request $request)
    {
        $angka1 = $request->angka1;
        $hasil1 = 0;
        $hasil2 = 0;
        $hasil1 = $angka1 * $angka1 * $angka1;
        $hasil2 = $angka1 * $angka1;
        echo "Volume Kubus adalah ".$hasil1."cm^3 dan ";
        echo "Luas Permukaannya adalah ". $hasil2."cm^2";
    }
}