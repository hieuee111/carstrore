<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customers')->insert([
            [
                'name' => 'Nguyễn Giang Sơn',
                'email' => 'son@gmail.com',
                'phone' => '0333333333',
                'address' => 'Hà Nội',
                'birthday' => '2005-11-12',
                'gender' => 0,
                'avatar' => '1.png',
                'password' => Hash::make('1112')
            ],
            [
                'name' => 'Nguyễn Minh Mười',
                'email' => 'son040763@huce.edu.vn',
                'phone' => '0999999999',
                'address' => 'Hà Nội',
                'birthday' => '2005-11-12',
                'gender' => 0,
                'avatar' => '2.png',
                'password' => Hash::make('111111')
            ],
        ]);
    }
}
