<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
    Post::create([
        'title' => 'First Post',
        'content' => 'This is my first post'
    ]);

    Post::create([
        'title' => 'Second Post',
        'content' => 'This is my second post'
    ]);

    Post::create([
        'title' => 'Third Post',
        'content' => 'This is my third post'
    ]);
    }

}
