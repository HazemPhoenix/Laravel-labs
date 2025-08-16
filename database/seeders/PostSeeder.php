<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 users first
        $users = \App\Models\User::factory(10)->create();

        // Create 500 posts and randomly assign them to existing users
        Post::factory(500)->create([
            'author' => function () use ($users) {
                return $users->random()->id;
            }
        ]);
    }
}
