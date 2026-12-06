<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'nama_barang' => 'Tenda Dome 4P',
            'harga_sewa' => 50000,
            'stok' => 5,
            'gambar' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=200&q=80'
        ]);

        Barang::create([
            'nama_barang' => 'Sleeping Bag',
            'harga_sewa' => 25000,
            'stok' => 10,
            'gambar' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?w=200&q=80'
        ]);

        Barang::create([
            'nama_barang' => 'Kompor Portable',
            'harga_sewa' => 20000,
            'stok' => 7,
            'gambar' => 'https://images.unsplash.com/photo-1510672981848-a1c4f1cb5ccf?w=200&q=80'
        ]);

        Barang::create([
            'nama_barang' => 'Carrier 60L',
            'harga_sewa' => 30000,
            'stok' => 4,
            'gambar' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=200&q=80'
        ]);
    }
}
