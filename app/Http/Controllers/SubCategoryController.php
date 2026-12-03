<?php

namespace App\Http\Controllers;

use App\Http\Resources\SubCategoryResource;
use App\Services\SubCategoryService;
use App\Traits\ApiResponse;

class SubCategoryController extends Controller
{
  use ApiResponse;

  public function __construct(
    protected SubCategoryService $categoryService
  ) {}

  public function index()
  {
    return $this->respondWithList(
      SubCategoryResource::collection($this->categoryService->list())
    );
  }

  public function show(int $id)
  {
    return $this->respondWithItem(
      new SubCategoryResource($this->categoryService->detail($id))
    );
  }
}
