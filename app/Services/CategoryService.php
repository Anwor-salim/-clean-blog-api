<?php

namespace App\Services;

use App\Repositories\Category\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class CategoryService
{
    protected $repo;

    public function __construct(CategoryRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    private function handle(\Closure $callback, $default = null)
    {
        try {
            return $callback();
        } catch (QueryException $e) {
            Log::error("Database Error: " . $e->getMessage());
            return $default;
        } catch (Exception $e) {
            Log::error("General Error: " . $e->getMessage());
            return $default;
        }
    }

    public function create(array $data): ?Category
    {
        return $this->handle(fn() => $this->repo->create($data));
    }

    public function update($id, array $data): ?Category
    {
        return $this->handle(fn() => $this->repo->update($id, $data));
    }

    public function delete($id): bool
    {
        return $this->handle(fn() => $this->repo->delete($id), false);
    }

    public function show($id): ?Category
    {
        return $this->handle(fn() => $this->repo->find($id));
    }

    public function index($perPage = 20)
    {
        return $this->handle(fn() => $this->repo->paginate($perPage), collect());
    }
}