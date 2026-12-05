<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    public function add(){

    }
    public function greet(){
        return response()->json([
            "msg" => "Hello this is a message from Laravel API"
        ]);
    }
    public function ping(){
        return response()->json([
            "status" => "ok"
        ]);
    }
    public function item(){
        $data = Item::all();
        return response()->json([
            "msg" => "ok",
            "data" => $data
        ], 200);
    }
}
