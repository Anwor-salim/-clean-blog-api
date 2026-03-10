<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'body',
        'featured_image',
        'status',
        'category_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    /* ================== Relations ================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /* ================== Scopes ================== */

    // Published only
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Filter by category
    public function scopeCategory($query, $categoryId)
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }
    }

    // Search by title
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where('title', 'like', "%{$search}%");
        }
    }

    // Filter by tags
    public function scopeTags($query, $tags)
    {
        if ($tags) {
            return $query->whereHas('tags', function ($q) use ($tags) {
                $q->whereIn('tags.id', (array) $tags);
            });
        }
    }
}