<?php
namespace App\Contracts;

use App\Enums\OrderStatus;
use App\Models\Order;

interface OrderRepositoryInterface
{
    public function all(): iterable;
    public function find(int $id): Order;
    public function createWithItems(array $data, array $items): int;
    public function statusOf(int $id): OrderStatus;
    public function updateStatus(int $id, OrderStatus $status): void;
}