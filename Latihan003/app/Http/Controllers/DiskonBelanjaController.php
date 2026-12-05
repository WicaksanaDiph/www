<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class DiskonBelanjaController extends Controller
{
    public function DiskonBelanjaStart()
    {
        return view('formDiskonBelanja');
    }

    public function DiskonHasil(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $hasil = 0;
        $totalPotongan = $angka1 * ($angka2/100);
        $hasil = $angka1 - $totalPotongan;
        echo "Total Pembayaran Tersisa Rp".$hasil." dengan potongan harga Rp".$totalPotongan;
    }
}