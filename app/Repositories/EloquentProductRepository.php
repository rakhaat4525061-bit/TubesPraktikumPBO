<?php
namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Exceptions\ProductNotFoundException;
use App\Models\Product;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function all(): iterable { return Product::all(); }

    public function findMany(array $ids): iterable { return Product::findMany($ids); }

    public function findOrFail(int $id): Product
    {
        return Product::find($id) ?? throw new ProductNotFoundException($id);
    }

    public function create(array $data): Product { return Product::create($data); }

    public function update(int $id, array $data): void { $this->findOrFail($id)->update($data); }

    public function delete(int $id): void { $this->findOrFail($id)->delete(); }
}