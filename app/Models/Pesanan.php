<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pemesana';
    protected $fillable = [
        'id_menu',
        'Nama_Pelanggan',
        'jumlah',
        'Total_Harga',
        'Tanggal_Pemesanan',
        'Status_Pesan',
    ];

    protected $casts = [
        'Tanggal_Pemesanan' => 'datetime',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pemesanan', 'id_pemesana');
    }
}
