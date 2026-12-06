<?php
namespace App\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;

class OrderStatusService
{
    public function __construct(private OrderRepositoryInterface $orders) {}

    public function change(int $id, OrderStatus $target): void
    {
        $new = $this->orders->statusOf($id)->transitionTo($target);
        $this->orders->updateStatus($id, $new);
    }
}
