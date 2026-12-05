<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HitungLingkaranController extends Controller
{
    public function LingkaranStart()
    {
        return view('formLingkaran');
    }

    public function HasilLingkaran(Request $request)
    {
        $angka1 = $request->angka1;
        $hasil1 = 0;
        $hasil1 = ($angka1 * $angka1) * 3.14;
        $hasil2 = ($angka1 * 2) * 3.14;
        echo "Luas Lingkaran adalah ".$hasil1."cm^2.";
        echo "Keliling Lingkaran adalah ". $hasil2."cm.";
    }
}