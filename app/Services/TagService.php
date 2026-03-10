<?php

namespace App\Services;

use App\Repositories\Tag\TagRepositoryInterface;
use App\Models\Tag;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class TagService
{
    protected $repo;

    public function __construct(TagRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    private function handle(\Closure $callback, $default = null)
    {
        try {
            return $callback();
        } catch (QueryException $e) {
            Log::error($e->getMessage());
            return $default;
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return $default;
        }
    }

    public function create(array $data): ?Tag
    {
        return $this->handle(fn() => $this->repo->create($data));
    }

    public function update($id, array $data): ?Tag
    {
        return $this->handle(fn() => $this->repo->update($id, $data));
    }

    public function delete($id): bool
    {
        return $this->handle(fn() => $this->repo->delete($id), false);
    }

    public function show($id): ?Tag
    {
        return $this->handle(fn() => $this->repo->find($id));
    }

    public function index($perPage = 20)
    {
        return $this->handle(fn() => $this->repo->paginate($perPage), collect());
    }
}