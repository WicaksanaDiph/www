<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'item';       // definisi make tabel yg mana
    protected $primaryKey = 'kode';  // set manual primary key
    public $incrementing = false;    // kode bkn auto inc
    protected $keyType = 'string';   // primary key nya string

    protected $fillable = ['kode', 'name', 'category', 'harga', 'stock'];
}
