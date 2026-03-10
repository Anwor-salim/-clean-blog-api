<?php

namespace App\Services;

use App\Repositories\Comment\CommentRepositoryInterface;
use App\Models\Post;

class CommentService
{
    protected $repo;

    public function __construct(CommentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /*
    |----------------------------------------
    | Create Comment
    |----------------------------------------
    */

    public function create(array $data)
    {
        $post = Post::published()->find($data['post_id']);

        if (!$post) {
            return null;
        }

        $data['status'] = 'approved';

        return $this->repo->create($data);
    }

    /*
    |----------------------------------------
    | Show Comment
    |----------------------------------------
    */

    public function show($id)
    {
        return $this->repo->find($id);
    }

    /*
    |----------------------------------------
    | Update Comment (Owner Only)
    |----------------------------------------
    */

    public function update($id, array $data, $userId)
    {
        $comment = $this->repo->find($id);

        if (!$comment) {
            return null;
        }

        if ($comment->user_id != $userId) {
            return null;
        }

        return $this->repo->update($id, $data);
    }

    /*
    |----------------------------------------
    | Delete Comment (Owner OR Admin)
    |----------------------------------------
    */

    public function delete($id, $user)
    {
        $comment = $this->repo->find($id);

        if (!$comment) {
            return false;
        }

        if ($comment->user_id == $user->id || $user->role === 'admin') {
            return $this->repo->delete($id);
        }

        return false;
    }

    /*
    |----------------------------------------
    | Approve Comment (Admin Only)
    |----------------------------------------
    */

    public function approve($id, $user)
    {
        if ($user->role !== 'admin') {
            return null;
        }

        return $this->repo->update($id, [
            'status' => 'approved'
        ]);
    }

    /*
    |----------------------------------------
    | Comments By Post
    |----------------------------------------
    */

    public function commentsByPost($postId, $perPage = 10)
    {
        return $this->repo->commentsByPost($postId, $perPage);
    }

    /*
    |----------------------------------------
    | Pending Comments
    |----------------------------------------
    */

    public function pending($perPage = 10)
    {
        return $this->repo->pending($perPage);
    }
}