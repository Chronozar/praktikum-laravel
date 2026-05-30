<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'nama_barang' => 'Laptop Asus',
                'harga' => 7000000,
                'stok' => 10,
                'kategori_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'nama_barang' => 'Mouse Logitech',
                'harga' => 150000,
                'stok' => 25,
                'kategori_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'nama_barang' => 'Keyboard Mechanical',
                'harga' => 350000,
                'stok' => 15,
                'kategori_id' => 2,
                'supplier_id' => 2,
            ],
            [
                'nama_barang' => 'Monitor Samsung',
                'harga' => 2000000,
                'stok' => 8,
                'kategori_id' => 2,
                'supplier_id' => 2,
            ],
            [
                'nama_barang' => 'Flashdisk 64GB',
                'harga' => 90000,
                'stok' => 40,
                'kategori_id' => 3,
                'supplier_id' => 3,
            ],
        ]);
    }
}