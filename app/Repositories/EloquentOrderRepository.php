<?php
namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function all(): iterable { return Order::with('items')->latest()->get(); }

    public function createWithItems(array $data, array $items): int
    {
        return DB::transaction(function () use ($data, $items) {
            $order = Order::create($data);
            $order->items()->createMany($items);
            return $order->id;
        });
    }

    public function statusOf(int $id): OrderStatus { return Order::findOrFail($id)->status; }

    public function updateStatus(int $id, OrderStatus $status): void
    {
        Order::findOrFail($id)->update(['status' => $status]);
    }
}
