<?php
namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Exceptions\OrderNotFoundException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function all(): iterable { return Order::with('items')->latest()->get(); }

    public function find(int $id): Order
    {
        return Order::with('items')->find($id) ?? throw new OrderNotFoundException($id);
    }

    public function createWithItems(array $data, array $items): int
    {
        return DB::transaction(function () use ($data, $items) {
            $order = Order::create($data);
            $order->items()->createMany($items);
            return $order->id;
        });
    }

    public function statusOf(int $id): OrderStatus { return $this->find($id)->status; }

    public function updateStatus(int $id, OrderStatus $status): void
    {
        $this->find($id)->update(['status' => $status]);
    }
}