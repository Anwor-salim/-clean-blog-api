<?php

namespace App\Repositories\Post;

use App\Models\Post;

class PostRepository implements PostRepositoryInterface
{
    public function create(array $data)
    {
        return Post::create($data);
    }

    public function update($id, array $data)
    {
        $post = Post::find($id);

        if (!$post) {
            return null;
        }

        $post->update($data);

        return $post->load(['user','category','tags']);
    }

    public function delete($id): bool
    {
        $post = Post::find($id);

        if (!$post) {
            return false;
        }

        $post->delete();

        return true;
    }

    public function find($id)
    {
        return Post::with(['user','category','tags'])
            ->published()
            ->find($id);
    }

    public function paginate(array $filters = [], int $perPage = 10)
    {
        return Post::with(['user','category','tags'])
            ->published()
            ->category($filters['category_id'] ?? null)
            ->search($filters['search'] ?? null)
            ->tags($filters['tags'] ?? null)
            ->latest()
            ->paginate($perPage);
    }
}