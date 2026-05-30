<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->insert([
            [
                'nama_supplier' => 'PT Teknologi Jaya',
                'alamat' => 'Jakarta'
            ],
            [
                'nama_supplier' => 'CV Digital Komputer',
                'alamat' => 'Bandung'
            ],
            [
                'nama_supplier' => 'Toko Elektronik Maju',
                'alamat' => 'Surabaya'
            ]
        ]);
    }
}