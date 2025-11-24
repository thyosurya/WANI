<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id('id_menu');
            $table->unsignedBigInteger('id_UMKM');
            $table->string('Nama_Menu', 100);
            $table->text('Deskripsi');
            $table->integer('Harga');
            $table->integer('Stok');
            $table->string('Gambar_Menu', 255);
            $table->timestamps();
            
            $table->foreign('id_UMKM')->references('id_UMKM')->on('umkm')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
