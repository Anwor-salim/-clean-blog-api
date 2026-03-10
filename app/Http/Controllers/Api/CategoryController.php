<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    use ApiResponse;

    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = $this->service->index();
        return $this->success(
            CategoryResource::collection($categories),
            'Categories fetched successfully',
            Response::HTTP_OK
        );
    }

    public function show($id)
    {
        $category = $this->service->show($id);

        if (!$category) {
            return $this->error('Category not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            new CategoryResource($category),
            'Category fetched successfully',
            Response::HTTP_OK
        );
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $this->service->create($request->validated());

        if (!$category) {
            return $this->error('Failed to create category', Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return $this->success(
            new CategoryResource($category),
            'Category created successfully',
            Response::HTTP_CREATED
        );
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = $this->service->update($id, $request->validated());

        if (!$category) {
            return $this->error('Category not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            new CategoryResource($category),
            'Category updated successfully',
            Response::HTTP_OK
        );
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return $this->error('Category not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            null,
            'Category deleted successfully',
            Response::HTTP_OK
        );
    }
}