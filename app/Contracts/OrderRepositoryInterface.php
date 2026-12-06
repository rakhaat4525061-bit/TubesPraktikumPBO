<?php
namespace App\Contracts;

use App\Enums\OrderStatus;

interface OrderRepositoryInterface
{
    public function all(): iterable;
    public function createWithItems(array $data, array $items): int;
    public function statusOf(int $id): OrderStatus;
    public function updateStatus(int $id, OrderStatus $status): void;
}
