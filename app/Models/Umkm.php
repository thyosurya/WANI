<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';
    protected $primaryKey = 'id_UMKM';
    protected $fillable = [
        'Nama_UMKM',
        'Nama_Pemilik',
        'Alamat',
        'No_Telpon',
        'Username',
        'Password',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class, 'id_UMKM', 'id_UMKM');
    }
}
