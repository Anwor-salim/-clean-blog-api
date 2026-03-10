<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CommentService;
use App\Http\Resources\CommentResource;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    use ApiResponse;

    protected $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function store(StoreCommentRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();

        $comment = $this->service->create($data);

        if (!$comment) {
            return $this->error(
                'Cannot comment on this post',
                Response::HTTP_BAD_REQUEST
            );
        }

        return $this->success(
            new CommentResource($comment),
            'Comment created successfully',
            Response::HTTP_CREATED
        );
    }

    public function show($id)
    {
        $comment = $this->service->show($id);

        if (!$comment) {
            return $this->error(
                'Comment not found',
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->success(
            new CommentResource($comment),
            'Comment fetched successfully'
        );
    }

    public function update(StoreCommentRequest $request, $id)
    {
        $data = $request->validated();

        $comment = $this->service->update(
            $id,
            $data,
            auth()->id()
        );

        if (!$comment) {
            return $this->error(
                'You are not allowed to update this comment',
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->success(
            new CommentResource($comment),
            'Comment updated successfully'
        );
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete(
            $id,
            auth()->user()
        );

        if (!$deleted) {
            return $this->error(
                'You are not allowed to delete this comment',
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->success(
            null,
            'Comment deleted successfully'
        );
    }

    public function approve($id)
    {
        $comment = $this->service->approve(
            $id,
            auth()->user()
        );

        if (!$comment) {
            return $this->error(
                'Unauthorized',
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->success(
            new CommentResource($comment),
            'Comment approved successfully'
        );
    }

    public function pending()
    {
        $comments = $this->service->pending();

        return $this->success(
            CommentResource::collection($comments),
            'Pending comments fetched successfully'
        );
    }

    public function commentsByPost($postId)
    {
        $comments = $this->service->commentsByPost($postId);

        return $this->success(
            CommentResource::collection($comments),
            'Post comments fetched successfully'
        );
    }
}