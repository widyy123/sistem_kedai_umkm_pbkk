<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // ================= MAKANAN UTAMA =================
            [
                'nama_menu' => 'Nasi Goreng Biasa',
                'kategori' => 'Makanan Utama',
                'gambar' => 'nasi_goreng_biasa.jpg',
                'harga' => 13000,
                'stok' => 15,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Nasi Goreng Telur',
                'kategori' => 'Makanan Utama',
                'gambar' => 'nasi_goreng_telur.jpg',
                'harga' => 15000,
                'stok' => 14,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Nasi Goreng Spesial',
                'kategori' => 'Makanan Utama',
                'gambar' => 'nasi_goreng_spesial.jpg',
                'harga' => 17000,
                'stok' => 12,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Ayam Bakar dan Nasi',
                'kategori' => 'Makanan Utama',
                'gambar' => 'ayam_bakar_dan_nasi.jpg',
                'harga' => 18000,
                'stok' => 10,
                'stok_minimum' => 4,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Ayam Geprek dan Nasi',
                'kategori' => 'Makanan Utama',
                'gambar' => 'ayam_geprek_dan_nasi.jpg',
                'harga' => 18000,
                'stok' => 12,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Ayam Penyet dan Nasi',
                'kategori' => 'Makanan Utama',
                'gambar' => 'ayam_penyet_dan_nasi.jpg',
                'harga' => 18000,
                'stok' => 10,
                'stok_minimum' => 4,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Soto',
                'kategori' => 'Makanan Utama',
                'gambar' => 'soto.jpg',
                'harga' => 15000,
                'stok' => 12,
                'stok_minimum' => 4,
                'is_tersedia' => true,
            ],

            // ================= CAMILAN =================
            [
                'nama_menu' => 'Cireng Ayam Suwir',
                'kategori' => 'Camilan',
                'gambar' => 'cireng_ayam_suwir.jpg',
                'harga' => 12000,
                'stok' => 15,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Dimsum',
                'kategori' => 'Camilan',
                'gambar' => 'dimsum.jpg',
                'harga' => 14000,
                'stok' => 16,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Kentang Goreng',
                'kategori' => 'Camilan',
                'gambar' => 'kentang_goreng.jpg',
                'harga' => 10000,
                'stok' => 20,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Pisang Goreng',
                'kategori' => 'Camilan',
                'gambar' => 'pisang_goreng.jpg',
                'harga' => 10000,
                'stok' => 14,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Roti Bakar',
                'kategori' => 'Camilan',
                'gambar' => 'roti_bakar.jpg',
                'harga' => 12000,
                'stok' => 12,
                'stok_minimum' => 4,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Tahu Crispy',
                'kategori' => 'Camilan',
                'gambar' => 'tahu_crispy.jpg',
                'harga' => 10000,
                'stok' => 15,
                'stok_minimum' => 5,
                'is_tersedia' => true,
            ],

            // ================= MINUMAN =================
            [
                'nama_menu' => 'Air Mineral',
                'kategori' => 'Minuman',
                'gambar' => 'air_mineral.jpg',
                'harga' => 4000,
                'stok' => 30,
                'stok_minimum' => 10,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Es Fanta Susu',
                'kategori' => 'Minuman',
                'gambar' => 'es_fanta_susu.jpg',
                'harga' => 9000,
                'stok' => 18,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Es Jeruk',
                'kategori' => 'Minuman',
                'gambar' => 'es_jeruk.jpg',
                'harga' => 8000,
                'stok' => 20,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Es Susu',
                'kategori' => 'Minuman',
                'gambar' => 'es_susu.jpg',
                'harga' => 8000,
                'stok' => 20,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Es Teh',
                'kategori' => 'Minuman',
                'gambar' => 'es_teh.jpg',
                'harga' => 5000,
                'stok' => 25,
                'stok_minimum' => 8,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Kopi',
                'kategori' => 'Minuman',
                'gambar' => 'kopi.jpg',
                'harga' => 7000,
                'stok' => 20,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
            [
                'nama_menu' => 'Pop Ice',
                'kategori' => 'Minuman',
                'gambar' => 'pop_ice.png',
                'harga' => 7000,
                'stok' => 20,
                'stok_minimum' => 6,
                'is_tersedia' => true,
            ],
        ];

        foreach ($items as $item) {
            Menu::create($item);
        }
    }
}