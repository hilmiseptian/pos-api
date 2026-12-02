<?php

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Services\ItemService;
use App\Traits\ApiResponse;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
  use ApiResponse;

  public function __construct(
    protected ItemService $itemService
  ) {}

  public function index()
  {
    $items = $this->itemService->list();

    return $this->respondWithList(
      ItemResource::collection($items)
    );
  }

  public function all()
  {
    $items = $this->itemService->listAll();

    return $this->respondWithList(
      ItemResource::collection($items)
    );
  }

  public function show(int $id)
  {
    $item = $this->itemService->show($id);

    return $this->respondWithItem(
      new ItemResource($item)
    );
  }

  public function store(Request $request)
  {
    $companyId = auth()->user()->company_id;
    $data = $request->validate([
      'category_id'   => ['required', Rule::exists('categories', 'id')->where('company_id', $companyId)],
      'sub_category_id' => ['nullable', Rule::exists('sub_categories', 'id')->where('company_id', $companyId)->where('category_id', $request->input('category_id'))],
      'name'          => 'required|string',
      'sku'           => 'required|string|unique:items',
      'selling_price' => 'required|numeric',
      'cost_price'    => 'nullable|numeric',
      'unit'          => 'string',
      'is_active'     => 'boolean',
    ]);

    $item = $this->itemService->store($data);
    $item->loadMissing('category');

    return $this->respondWithItem(
      new ItemResource($item),
      'Item created successfully',
      201
    );
  }

  public function update(Request $request, int $id)
  {
    $item = Item::query()->findOrFail($id);
    $companyId = auth()->user()->company_id;
    $categoryId = $request->input('category_id', $item->category_id);
    $data = $request->validate([
      'category_id'   => ['sometimes', 'required', Rule::exists('categories', 'id')->where('company_id', $companyId)],
      'sub_category_id' => ['nullable', Rule::exists('sub_categories', 'id')->where('company_id', $companyId)->where('category_id', $categoryId)],
      'name'          => 'string',
      'sku'           => 'string',
      'selling_price' => 'numeric',
      'cost_price'    => 'numeric',
      'unit'          => 'string',
      'is_active'     => 'boolean',
    ]);

    if (array_key_exists('category_id', $data)
      && (int) $data['category_id'] !== (int) $item->category_id
      && !array_key_exists('sub_category_id', $data)) {
      $data['sub_category_id'] = null;
    }

    $item = $this->itemService->update($id, $data);
    $item->loadMissing('category');

    return $this->respondWithItem(
      new ItemResource($item),
      'Item updated successfully'
    );
  }

  public function destroy(int $id)
  {
    $this->itemService->destroy($id);

    return $this->respondWithMessage('Item deleted successfully');
  }
}
