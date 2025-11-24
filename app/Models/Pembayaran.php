<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = [
        'id_pemesanan',
        'Metode_Pembayaran',
        'Jumlah_Bayar',
        'Status_Pembayaran',
        'Tanggal_Pembayaran',
    ];

    protected $casts = [
        'Tanggal_Pembayaran' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pemesanan', 'id_pemesana');
    }
}
