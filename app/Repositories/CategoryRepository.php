<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryRepository
{
  public function paginate(int $perPage = 10): LengthAwarePaginator
  {
    return Category::with('branches')
      ->orderBy('sort_order')
      ->orderBy('name')
      ->paginate($perPage);
  }

  public function getAll()
  {
    return Category::with('branches')
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->orderBy('name')
      ->get();
  }

  public function findById(int $id): Category
  {
    return Category::with('branches')->findOrFail($id);
  }
}
