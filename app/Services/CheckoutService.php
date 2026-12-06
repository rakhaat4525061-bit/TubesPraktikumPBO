<?php
namespace App\Services;

use App\Contracts\DiscountPolicy;
use App\Contracts\OrderRepositoryInterface;
use App\Domain\Cart;
use App\Exceptions\EmptyCartException;

class CheckoutService
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private DiscountPolicy $policy,
    ) {}

    public function checkout(Cart $cart, string $name, string $date): int
    {
        if ($cart->isEmpty()) {
            throw new EmptyCartException($name);
        }
        $total = $cart->total();
        $items = array_map(fn ($i) => [
            'product_name' => $i->name, 'price' => $i->price, 'qty' => $i->qty,
        ], $cart->items());

        return $this->orders->createWithItems([
            'customer_name' => $name,
            'pickup_date' => $date,
            'total' => $total - $this->policy->discount($total),
        ], $items);
    }
}
