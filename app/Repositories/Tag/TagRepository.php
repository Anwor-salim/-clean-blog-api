<?php

namespace App\Repositories\Tag;

use App\Models\Tag;

class TagRepository implements TagRepositoryInterface
{
    public function create(array $data)
    {
        return Tag::create($data);
    }

    public function update($id, array $data)
    {
        $tag = Tag::find($id);
        if (!$tag) return null;

        $tag->update($data);
        return $tag;
    }

    public function delete($id): bool
    {
        $tag = Tag::find($id);
        if (!$tag) return false;

        $tag->delete();
        return true;
    }

    public function find($id)
    {
        return Tag::find($id);
    }

    public function paginate($perPage = 20)
    {
        //turn Tag::withTrashed()->paginate($perPage);
        //turn Tag::onlyTrashed()->paginate($perPage);
        return Tag::paginate($perPage);
    }
}