<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
  use ApiResponse;

  public function __construct(
    protected CategoryService $categoryService
  ) {}

  public function index()
  {
    return $this->respondWithList(
      CategoryResource::collection($this->categoryService->list())
    );
  }

  public function all()
  {
    return $this->respondWithList(
      CategoryResource::collection($this->categoryService->listAll())
    );
  }

  public function show(int $id)
  {
    return $this->respondWithItem(
      new CategoryResource($this->categoryService->find($id))
    );
  }
}
