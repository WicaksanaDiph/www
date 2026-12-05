<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';       // definisi make tabel yg mana
    protected $primaryKey = 'kode';  // set manual primary key
    public $incrementing = false;    // kode bkn auto inc
    protected $keyType = 'string';   // primary key nya string

    protected $fillable = ['kode', 'name', 'alamat', 'telp', 'pendidikan', 'umur'];
}
