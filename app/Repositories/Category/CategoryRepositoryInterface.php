<?php

namespace App\Repositories\Category;

interface CategoryRepositoryInterface
{
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id): bool;
    public function find($id);
    public function paginate($perPage = 20);
}