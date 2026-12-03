<?php

namespace App\Services;

use App\Models\Branch;
use App\Repositories\BranchRepository;

class BranchService
{
  public function __construct(
    protected BranchRepository $branchRepository
  ) {}

  public function list()
  {
    return $this->branchRepository->getAll();
  }

  public function find(int $id)
  {
    return $this->branchRepository->findById($id);
  }

  // Used only by account registration while Company onboarding remains in POS.
  public function create(array $data): Branch
  {
    $data['code'] = $this->generateCode($data['name']);
    $data['company_id'] = $data['company_id'] ?? auth()->user()->company_id;

    return $this->branchRepository->create($data);
  }

  private function generateCode(string $name): string
  {
    $words = preg_split('/\s+/', trim($name));

    if (count($words) >= 2) {
      $slug = implode('', array_map(
        fn($word) => strtoupper(substr($word, 0, 1)),
        array_slice($words, 0, 3)
      ));
    } else {
      $slug = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $words[0]), 0, 3));
    }

    $prefix = 'BRN-' . $slug . '-';
    $count = Branch::where('code', 'like', $prefix . '%')->count();
    $next = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

    while (Branch::where('code', $prefix . $next)->exists()) {
      $next = str_pad((int) $next + 1, 3, '0', STR_PAD_LEFT);
    }

    return $prefix . $next;
  }
}
