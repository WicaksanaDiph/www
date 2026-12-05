<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class KalkulatorController extends Controller
{
    public function kalkulatorstart()
    {
        return view('formkalkulator');
    }

    public function kalkulatorhasil(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $operator = $request->operator;
        $hasil = 0;

        switch ($operator) {
            case '+':
                $hasil = $angka1 + $angka2; // Dibalik posisinya
                break;
            case '-':
                $hasil = $angka1 - $angka2; // Dibalik posisinya
                break;
            case 'x': 
                $hasil = $angka1 * $angka2;
                break;
            case ':': 
                $hasil = $angka1 / $angka2;
                break;
            default:
                echo "Operator tidak valid!";
                break;
        }

        echo "Hasil dari $angka1 $operator $angka2 = " . $hasil;
    }
}