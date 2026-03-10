<?php

namespace App\Services;

use App\Repositories\Post\PostRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Exception;

class PostService
{
    protected $repo;

    public function __construct(PostRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Handle exceptions wrapper
     */
    private function handle(\Closure $callback, $default = null)
    {
        try {
            return $callback();
        } catch (QueryException | Exception $e) {
            Log::error('PostService Error: '.$e->getMessage());
            return $default;
        }
    }

    /**
     * Create Post
     */
    public function create(array $data)
    {
        return $this->handle(function () use ($data) {
            $tags = $data['tags'] ?? [];
            unset($data['tags']);

            // Upload Image
            if (isset($data['featured_image'])) {
                $data['featured_image'] = $data['featured_image']->store('posts', 'public');
            }

            $post = $this->repo->create($data);

            if (!$post) return null; // فشل الإنشاء

            // Attach tags
            if (!empty($tags)) $post->tags()->sync($tags);

            return $post;
        });
    }

    /**
     * Update Post
     */
    public function update($id, array $data, $userId)
    {
        return $this->handle(function () use ($id, $data, $userId) {

            $post = $this->repo->find($id);
            if (!$post) return null;

            // تحقق من الملكية أو Admin
            if ($post->user_id !== $userId && !auth()->user()->isAdmin()) {
                return null;
            }

            $tags = $data['tags'] ?? null;
            unset($data['tags']);

            // Upload Image
            if (isset($data['featured_image'])) {
                $data['featured_image'] = $data['featured_image']->store('posts', 'public');
            }

            $post = $this->repo->update($id, $data);

            if (!$post) return null;

            if ($tags !== null) $post->tags()->sync($tags);

            return $post;
        });
    }

    /**
     * Delete Post
     */
    public function delete($id, $userId)
    {
        return $this->handle(function () use ($id, $userId) {

            $post = $this->repo->find($id);
            if (!$post) return false;

            // تحقق من الملكية أو Admin
            if ($post->user_id !== $userId && !auth()->user()->isAdmin()) {
                return false;
            }

            return $this->repo->delete($id);

        }, false);
    }

    /**
     * Show Post
     */
    public function show($id)
    {
        return $this->handle(fn() => $this->repo->find($id));
    }

    /**
     * List Posts
     */
    public function index(array $filters, $perPage = 10)
    {
        return $this->handle(fn() => $this->repo->paginate($filters, $perPage));
    }

    /**
     * Publish Post
     */
    public function publishPost($id, $userId)
    {
        return $this->handle(function () use ($id, $userId) {

            $post = $this->repo->find($id);
            if (!$post) return null;

            // تحقق من الملكية أو Admin
            if ($post->user_id !== $userId && !auth()->user()->isAdmin()) {
                return null;
            }

            // إذا منشور بالفعل
            if ($post->status === 'published') return $post;

            $post->status = 'published';
            $post->save();

            return $post->load(['user','category','tags']);
        });
    }
}