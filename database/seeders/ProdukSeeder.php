<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produks = [
            [
                'nama' => 'Es Krim Walls',
                'harga' => 6700,
                'stok' => 10,
                'gambar' => null,
            ],
            [
                'nama' => 'Mie Goreng',
                'harga' => 3300,
                'stok' => 25,
                'gambar' => null,
            ],
            [
                'nama' => 'Teh Botol',
                'harga' => 4500,
                'stok' => 50,
                'gambar' => null,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}

