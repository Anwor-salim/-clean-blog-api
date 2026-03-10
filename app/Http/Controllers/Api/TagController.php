<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TagService;
use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class TagController extends Controller
{
    use ApiResponse;

    protected $service;

    public function __construct(TagService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $tags = $this->service->index();

        return $this->success(
            TagResource::collection($tags),
            'Tags fetched successfully',
            Response::HTTP_OK
        );
    }

    public function show($id)
    {
        $tag = $this->service->show($id);

        if (!$tag) {
            return $this->error('Tag not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            new TagResource($tag),
            'Tag fetched successfully',
            Response::HTTP_OK
        );
    }

    public function store(StoreTagRequest $request)
    {
        $tag = $this->service->create($request->validated());

        return $this->success(
            new TagResource($tag),
            'Tag created successfully',
            Response::HTTP_CREATED
        );
    }

    public function update(UpdateTagRequest $request, $id)
    {
        $tag = $this->service->update($id, $request->validated());

        if (!$tag) {
            return $this->error('Tag not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            new TagResource($tag),
            'Tag updated successfully',
            Response::HTTP_OK
        );
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return $this->error('Tag not found', Response::HTTP_NOT_FOUND);
        }

        return $this->success(
            null,
            'Tag deleted successfully',
            Response::HTTP_OK
        );
    }
}