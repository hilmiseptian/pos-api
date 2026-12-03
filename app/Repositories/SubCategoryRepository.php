<?php

namespace App\Repositories;

use App\Models\SubCategory;

class SubCategoryRepository
{
  public function paginate(int $perPage = 10)
  {
    return SubCategory::with('category')->paginate($perPage);
  }

  public function findById(int $id)
  {
    return SubCategory::with('category')->findOrFail($id);
  }
}
