<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->string('kode', 20)->primary(); // Primary Key
            $table->string('nama', 100); //
            $table->text('alamat'); //
            $table->string('telp', 20); //
            $table->date('tanggal_lahir'); //
            $table->string('pendidikan', 50); //
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};