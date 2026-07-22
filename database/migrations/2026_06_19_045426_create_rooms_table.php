<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
    $table->id();
    $table->string('nama_kamar');
    $table->string('tipe');
    $table->decimal('harga', 10, 2);
    $table->string('gambar'); 
    $table->enum('status', ['tersedia', 'tidak tersedia']);
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};