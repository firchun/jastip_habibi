<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class SubdivisionSeeder extends Seeder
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
            ['id' => 1, 'name' => 'Jakarta', 'address' => '-'],
            ['id' => 2, 'name' => 'Merauke', 'address' => '-']
        ];

        DB::table('subdivisions')->insert($data);

        $data = [
            ['id' => 1, 'subdivision_id' => 1, 'subdivision_id_to' => 2, 'type' => 1,'price' => 92000],
            ['id' => 2, 'subdivision_id' => 1, 'subdivision_id_to' => 2, 'type' => 1,'price' => 93000],
            ['id' => 3, 'subdivision_id' => 1, 'subdivision_id_to' => 2, 'type' => 1,'price' => 94000]
        ];

        DB::table('subdivision_prices')->insert($data);

        
    }
}
