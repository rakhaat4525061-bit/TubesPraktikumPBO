<?php
namespace App\Contracts;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function all(): iterable;
    public function findMany(array $ids): iterable;
    public function findOrFail(int $id): Product;
    public function create(array $data): Product;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
}