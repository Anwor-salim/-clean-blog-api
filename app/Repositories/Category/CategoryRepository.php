<?php

namespace App\Repositories\Category;

use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = Category::find($id);
        if (!$category) return null;

        $category->update($data);
        return $category;
    }

    public function delete($id): bool
    {
        $category = Category::find($id);
        if (!$category) return false;

        $category->delete();
        return true;
    }

    public function find($id)
    {
        return Category::find($id);
    }

    public function paginate($perPage = 20)
    {
        return Category::paginate($perPage);
    }
}