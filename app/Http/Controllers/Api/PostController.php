<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PostService;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
class PostController extends Controller
{
    use ApiResponse;

    protected $service;

    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    /**
     * List Posts (Paginated + Filter + Search)
     */
    public function index(Request $request)
    {
        $filters = $request->only(['category_id','search','tags']);

        $posts = $this->service->index($filters);

        if (!$posts) {
            return $this->error(
                'Failed to fetch posts',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        return $this->success(
            PostResource::collection($posts),
            'Posts fetched successfully',
            Response::HTTP_OK
        );
    }

    /**
     * Create Post
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
      $data['user_id'] = auth()->id();

        $post = $this->service->create($data);

        if (!$post) {
            return $this->error(
                'Post creation failed',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        return $this->success(
            new PostResource($post),
            'Post created successfully',
            Response::HTTP_CREATED
        );
    }

    /**
     * Show Single Post (published only)
     */
    public function show($id)
    {
        $post = $this->service->show($id);

        if (!$post) {
            return $this->error(
                'Post not found',
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->success(
            new PostResource($post),
            'Post fetched successfully',
            Response::HTTP_OK
        );
    }

    /**
     * Update Post
     */
    public function update(UpdatePostRequest $request, $id)
    {
        $post = $this->service->update($id, $request->validated());

        if (!$post) {
            return $this->error(
                'Post update failed or not found',
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->success(
            new PostResource($post),
            'Post updated successfully',
            Response::HTTP_OK
        );
    }

    /**
     * Soft Delete Post
     */
    public function destroy($id)
    {
        $deleted = $this->service->delete($id,auth()->id());

        if (!$deleted) {
            return $this->error(
                'Post deletion failed or not found',
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->success(
            null,
            'Post deleted successfully',
            Response::HTTP_OK
        );
    }
      public function publish($id)
    {
        $post = $this->service->publishPost($id, auth()->id());

        if (!$post) {
            return $this->error(
                'You are not allowed to publish this post or post not found',
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->success(
            new PostResource($post),
            'Post published successfully',
            Response::HTTP_OK
        );
    }

}