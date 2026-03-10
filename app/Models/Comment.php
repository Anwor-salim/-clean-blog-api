<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'post_id',
        'body',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // Approved comments
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Pending comments
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Comments by Post
    public function scopeByPost($query, $postId)
    {
        return $query->where('post_id', $postId);
    }

    // Latest comments
    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }
}