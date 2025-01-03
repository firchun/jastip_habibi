<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class FeeSeeder extends Seeder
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
            ['id' => 1, 'name' => 'COD', 'default' => true],
            ['id' => 2, 'name' => 'Packing', 'default' => false],
            ['id' => 3, 'name' => 'Pickup', 'default' => false],
            ['id' => 4, 'name' => 'Other', 'default' => false]
        ];

        DB::table('fees')->insert($data);
    }
}
