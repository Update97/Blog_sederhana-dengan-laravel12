<?php

namespace Database\Seeders;

use App\Models\User;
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
        // DB::table('users')->truncate();

        //
        //  User::factory()
        // ->count(5)
        // ->create();
        // data dummy 
        User::create (['name' => 'superadmin', 'email' => 'superadmin@gmail.com', 'role' => 'superadmin', 'status' => 'verified', 'password'=> 'superadmin']); 
        User::create (['name' => 'pengunjung', 'email' => 'pengunjung@gmail.com', 'role' => 'pengunjung', 'status' => 'verified', 'password' => 'pengunjung']);
    }
}
