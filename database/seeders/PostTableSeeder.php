<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::truncate();

        for ($i = 1; $i <= 50; $i++) {
            Post::create([
                'title' => 'Post judul ke ' . $i,
                'description' => 'Description untuk judul post ke ' . $i
            ]);
        }
    }
}
