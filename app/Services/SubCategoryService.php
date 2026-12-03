<?php

namespace App\Services;

use App\Repositories\SubCategoryRepository;

class SubCategoryService
{
  public function __construct(
    protected SubCategoryRepository $subCategoryRepository
  ) {}

  public function list()
  {
    return $this->subCategoryRepository->paginate();
  }

  public function detail(int $id)
  {
    return $this->subCategoryRepository->findById($id);
  }
}
