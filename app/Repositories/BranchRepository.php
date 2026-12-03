<?php

namespace App\Repositories;

use App\Models\Branch;

class BranchRepository
{
  public function getAll()
  {
    return Branch::with('company')->orderBy('name')->get();
  }

  public function findById(int $id): Branch
  {
    return Branch::with('company')->findOrFail($id);
  }

  public function create(array $data): Branch
  {
    return Branch::create($data);
  }
}
