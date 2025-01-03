<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use DB;

class UserSeeder extends Seeder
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
            ['name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'subdivision_id' => 1,
            'role' => 1,
            'avatar' => 'default.jpg']
        ];

        DB::table('users')->insert($data);

        //

        $data = [
            ['name' => 'Operator',
            'email' => 'operator@gmail.com',
            'password' => Hash::make('password'),
            'subdivision_id' => 1,
            'role' => 2,
            'avatar' => 'default.jpg']
        ];

        DB::table('users')->insert($data);

        //

        $data = [
            ['name' => 'Admin Jakarta',
            'email' => 'admin_jakarta@gmail.com',
            'password' => Hash::make('password'),
            'subdivision_id' => 1,
            'role' => 3,
            'avatar' => 'default.jpg']
        ];

        DB::table('users')->insert($data);

        //

        $data = [
            ['name' => 'Admin Merauke',
            'email' => 'admin_merauke@gmail.com',
            'password' => Hash::make('password'),
            'subdivision_id' => 2,
            'role' => 3,
            'avatar' => 'default.jpg']
        ];

        DB::table('users')->insert($data);


        



        /**
         * Data real
         */

        $data = [
            [
                'name' => 'Habibi',
                'email' => 'habibimuh22@gmail.com',
                'subdivision_id' => 2,
                'role' => 2,
                'phone' => '085343066693',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'MFauziPratama',
                'email' => 'fauzipratama107@gmail.com',
                'subdivision_id' => 2,
                'role' => 1,
                'phone' => '081247454650',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Ade Bayu saputra ',
                'email' => 'bayuarc78@gmail.com',
                'subdivision_id' => 2,
                'role' => 2,
                'phone' => '082239237137',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Mulyati',
                'email' => 'ulhyati122@gmail.com',
                'subdivision_id' => 2,
                'role' => 3,
                'phone' => '082248782665',
                'password' => Hash::make('password')
            ],
            
            [
                'name' => 'Siti Nurrahmah',
                'email' => 'snrahmah88@gmail.com',
                'subdivision_id' => 1,
                'role' => 3,
                'phone' => '089503249932',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Ulum',
                'email' => 'ajamaen134@gamail.com',
                'subdivision_id' => 1,
                'role' => 3,
                'phone' => '085604611995',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Triwibowo',
                'email' => 'triwibowo0211@gmail.com',
                'subdivision_id' => 1,
                'role' => 2,
                'phone' => '081210861009',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Muji Alaina Pri',
                'email' => 'pribadi.muji05@gmail.combadi',
                'subdivision_id' => 1,
                'role' => 2,
                'phone' => '089681689345',
                'password' => Hash::make('password')
            ],  
            [
                'name' => 'Endri Panca Wah',
                'email' => 'endripancaw83@gmail.comyudi',
                'subdivision_id' => 1,
                'role' => 2,
                'phone' => '085881164489',
                'password' => Hash::make('password')
            ]
        ];
            
        DB::table('users')->insert($data);


    }
}
