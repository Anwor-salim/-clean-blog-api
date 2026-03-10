<?php

namespace App\Repositories\Comment;

use App\Models\Comment;

class CommentRepository implements CommentRepositoryInterface
{
    /*
    |-----------------------------------------
    | Create Comment
    |-----------------------------------------
    */

    public function create(array $data)
    {
        $comment = Comment::create($data);

        return $comment->load(['user','post']);
    }

    /*
    |-----------------------------------------
    | Find Comment
    |-----------------------------------------
    */

    public function find($id)
    {
        return Comment::with(['user','post'])->find($id);
    }

    /*
    |-----------------------------------------
    | Update Comment
    |-----------------------------------------
    */

    public function update($id, array $data)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return null;
        }

        $comment->update($data);

        return $comment->load(['user','post']);
    }

    /*
    |-----------------------------------------
    | Delete Comment
    |-----------------------------------------
    */

    public function delete($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return false;
        }

        return $comment->delete();
    }

    /*
    |-----------------------------------------
    | Comments By Post
    |-----------------------------------------
    */

    public function commentsByPost($postId, $perPage = 10)
    {
        return Comment::approved()
            ->byPost($postId)
            ->with('user')
            ->latestFirst()
            ->paginate($perPage);
    }

    /*
    |-----------------------------------------
    | Pending Comments (Admin)
    |-----------------------------------------
    */

    public function pending($perPage = 10)
    {
        return Comment::pending()
            ->with(['user','post'])
            ->latestFirst()
            ->paginate($perPage);
    }
}