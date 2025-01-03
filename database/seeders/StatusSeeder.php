<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $data = [
            ['id' => 1, 'name' => 'Barang masuk (received)', 'description' => '-'],
            ['id' => 2, 'name' => 'Pengemasan Barang', 'description' => '-'],
            ['id' => 3, 'name' => 'Pengiriman (delivery)', 'description' => '-'],
            ['id' => 4, 'name' => 'Sampai (reached)', 'description' => '-'],
            ['id' => 5, 'name' => 'Pembayaran diterima', 'description' => '-'],
            ['id' => 6, 'name' => 'Barang siap di ambil', 'description' => '-'],
            ['id' => 7, 'name' => 'Barang sudah di ambil', 'description' => '-']
        ];

        DB::table('statuses')->insert($data);
    }
}
