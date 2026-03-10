<?php

namespace App\Repositories\Tag;

interface TagRepositoryInterface
{
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id): bool;
    public function find($id);
    public function paginate($perPage = 20);
}