<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('users')->insert(array(
                array(
                    'name' => 'Admin Unna',
                    'email' => 'admin@gmail.com',
                    'nik' => '5874568',
                    'phone' => '62890754',
                    'role' => 1,
                    'jenis_kelamin' => 'L',
                    'password' => bcrypt('123456')
                ),
                array(
                    'name' => 'User Ew',
                    'email' => 'user@gmail.com',
                    'nik' => '5874562',
                    'phone' => '62890004',
                    'role' => 2,
                    'jenis_kelamin' => 'P',
                    'password' => bcrypt('123456')
                ),
           ));
    }
}
