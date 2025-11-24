<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create UMKM
        $umkm = \App\Models\Umkm::create([
            'Nama_UMKM' => 'Winalya\'s',
            'Nama_Pemilik' => 'Wina',
            'Alamat' => 'Jl. Merdeka No. 10',
            'No_Telpon' => '081234567890',
            'Username' => 'admin',
            'Password' => bcrypt('password'),
        ]);

        // Create Menus
        $menus = [
            [
                'Nama_Menu' => 'Nasi Goreng Spesial',
                'Deskripsi' => 'Nasi goreng dengan telur, ayam, dan kerupuk.',
                'Harga' => 25000,
                'Stok' => 50,
                'kategori' => 'Makanan',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
            [
                'Nama_Menu' => 'Mie Goreng Jawa',
                'Deskripsi' => 'Mie goreng khas Jawa dengan bumbu rempah.',
                'Harga' => 22000,
                'Stok' => 40,
                'kategori' => 'Makanan',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
            [
                'Nama_Menu' => 'Es Teh Manis',
                'Deskripsi' => 'Teh manis dingin segar.',
                'Harga' => 5000,
                'Stok' => 100,
                'kategori' => 'Minuman',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
            [
                'Nama_Menu' => 'Ayam Bakar Madu',
                'Deskripsi' => 'Ayam bakar dengan olesan madu manis gurih.',
                'Harga' => 30000,
                'Stok' => 30,
                'kategori' => 'Makanan',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
            [
                'Nama_Menu' => 'Kopi Hitam',
                'Deskripsi' => 'Kopi hitam pilihan premium.',
                'Harga' => 8000,
                'Stok' => 80,
                'kategori' => 'Minuman',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
            [
                'Nama_Menu' => 'Keripik Singkong',
                'Deskripsi' => 'Keripik singkong renyah gurih.',
                'Harga' => 12000,
                'Stok' => 25,
                'kategori' => 'Snack',
                'Gambar_Menu' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60',
            ],
        ];

        foreach ($menus as $menuData) {
            $menu = \App\Models\Menu::create(array_merge($menuData, ['id_UMKM' => $umkm->id_UMKM]));

            // Create dummy orders for some menus
            if (rand(0, 1)) {
                $pesanan = \App\Models\Pesanan::create([
                    'id_menu' => $menu->id_menu,
                    'Nama_Pelanggan' => 'Pelanggan ' . rand(1, 100),
                    'jumlah' => rand(1, 3),
                    'Total_Harga' => $menuData['Harga'] * rand(1, 3),
                    'Tanggal_Pemesanan' => now()->subDays(rand(0, 7)),
                    'Status_Pesan' => ['Pesanan Diterima', 'Sedang Disiapkan', 'Selesai'][rand(0, 2)],
                ]);

                \App\Models\Pembayaran::create([
                    'id_pemesanan' => $pesanan->id_pemesana,
                    'Metode_Pembayaran' => ['QRIS', 'Tunai'][rand(0, 1)],
                    'Jumlah_Bayar' => $pesanan->Total_Harga,
                    'Status_Pembayaran' => 'Lunas',
                    'Tanggal_Pembayaran' => $pesanan->Tanggal_Pemesanan,
                ]);
            }
        }
    }
}
