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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pemesana');
            $table->unsignedBigInteger('id_menu');
            $table->string('Nama_Pelanggan', 100);
            $table->integer('jumlah');
            $table->integer('Total_Harga');
            $table->dateTime('Tanggal_Pemesanan');
            $table->string('Status_Pesan', 20);
            $table->timestamps();
            
            $table->foreign('id_menu')->references('id_menu')->on('menu')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
