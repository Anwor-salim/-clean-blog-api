<?php
namespace App\Repositories\Post;

interface PostRepositoryInterface
{
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id): bool;
    public function find($id);
    public function paginate(array $filters = [], int $perPage = 10);
}