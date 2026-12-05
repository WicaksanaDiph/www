<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function product()
    {
        echo "fungsi product";
    }
    public function detailproduct()
    {
        echo "fungsi detailproduct";
    }
    public function notaproduct($id, $nama)
    {
        echo $id;
        echo "<br>";
        echo $nama;
    }
}
