<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        for ($i = 1; $i <= 20; $i++) {

            $post = Post::create([
                'user_id' => $users->random()->id,
                'title' => "Sample Post {$i}",
                'slug' => Str::slug("Sample Post {$i}"),
                'body' => "This is the body content of sample post number {$i}.",
                'status' => $i % 2 == 0 ? 'published' : 'draft',
                'category_id' => $categories->random()->id,
            ]);

            // Attach random tags
            if ($tags->isNotEmpty()) {
                $post->tags()->sync(
                    $tags->random(rand(1, 3))->pluck('id')->toArray()
                );
            }
        }
    }
}