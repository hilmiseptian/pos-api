<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;

class CategoryService
{
  public function __construct(
    protected CategoryRepository $categoryRepository
  ) {}

  public function list()
  {
    return $this->categoryRepository->paginate();
  }

  public function listAll()
  {
    return $this->categoryRepository->getAll();
  }

  public function find(int $id): Category
  {
    return $this->categoryRepository->findById($id);
  }
}
