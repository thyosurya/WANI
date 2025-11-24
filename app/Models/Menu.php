<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    protected $fillable = [
        'id_UMKM',
        'Nama_Menu',
        'Deskripsi',
        'Harga',
        'Stok',
        'Gambar_Menu',
        'kategori',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'id_UMKM', 'id_UMKM');
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_menu', 'id_menu');
    }
}
