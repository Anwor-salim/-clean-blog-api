<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\User;
use App\Models\Post;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id');
        $posts = Post::pluck('id');

        if ($users->isEmpty() || $posts->isEmpty()) {
            return;
        }

        foreach (range(1, 30) as $i) {

            Comment::create([
                'user_id' => $users->random(),
                'post_id' => $posts->random(),
                'body' => fake()->sentence(10),
                'status' => fake()->randomElement([
                    'approved',
                    'pending'
                ]),
            ]);
        }
    }
}