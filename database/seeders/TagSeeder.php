<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'API', 'slug' => 'api'],
            ['name' => 'Backend', 'slug' => 'backend'],
            ['name' => 'Frontend', 'slug' => 'frontend'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'VueJS', 'slug' => 'vuejs'],
            ['name' => 'React', 'slug' => 'react'],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => $tag['slug']], // منع التكرار
                ['name' => $tag['name']]
            );
        }
    }
}