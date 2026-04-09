<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //data dummy untuk blog
        DB::table('blogs')->truncate(); // seeder dengan factory

        Blog::factory()
        ->count(20)
        ->create();
    }
}
