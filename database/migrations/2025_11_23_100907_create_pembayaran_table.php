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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_pemesanan');
            $table->string('Metode_Pembayaran', 50);
            $table->integer('Jumlah_Bayar');
            $table->string('Status_Pembayaran', 20);
            $table->dateTime('Tanggal_Pembayaran');
            $table->timestamps();
            
            $table->foreign('id_pemesanan')->references('id_pemesana')->on('pesanan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
