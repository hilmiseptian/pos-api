<?php

namespace App\Http\Controllers;

use App\Http\Resources\BranchResource;
use App\Services\BranchService;
use App\Traits\ApiResponse;

class BranchController extends Controller
{
  use ApiResponse;

  public function __construct(
    protected BranchService $service
  ) {}

  public function index()
  {
    return $this->respondWithList(
      BranchResource::collection($this->service->list())
    );
  }

  public function show(int $id)
  {
    return $this->respondWithItem(
      new BranchResource($this->service->find($id))
    );
  }
}
