<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->string('kode', 20)->primary(); // Primary Key
            $table->string('nama', 100); //
            $table->text('alamat'); //
            $table->string('telp', 20); //[cite: 1]
            $table->string('perusahaan', 100); //[cite: 1]
            $table->text('keterangan')->nullable(); //[cite: 1]
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};