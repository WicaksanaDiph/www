<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = "item";
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = "string";
    
    protected $fillable = [
        "kode",
        "nama",
        "satuan",
        "harga_jual",
        "harga_beli"
    ];
}
