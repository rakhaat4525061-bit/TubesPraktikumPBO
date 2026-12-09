<?php
namespace App\Services;

use App\Contracts\DiscountPolicy;
use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Domain\Cart;
use App\Exceptions\EmptyCartException;
use App\Models\Order;

class OrderService
{
    public function __construct(
        private ProductRepositoryInterface $products,
        private OrderRepositoryInterface $orders,
        private DiscountPolicy $policy,
    ) {}

    public function create(string $customerName, string $pickupDate, array $rows): Order
    {
        if ($rows === []) {
            throw new EmptyCartException($customerName);
        }

        $cart = new Cart();
        foreach ($rows as $row) {
            $product = $this->products->findOrFail((int) $row['product_id']);
            $cart->addItem($product->id, $product->name, $product->price, (int) $row['qty']);
        }

        $total = $cart->total();
        $items = array_map(fn ($i) => [
            'product_name' => $i->name, 'price' => $i->price, 'qty' => $i->qty,
        ], $cart->items());

        $id = $this->orders->createWithItems([
            'customer_name' => $customerName,
            'pickup_date' => $pickupDate,
            'total' => $total - $this->policy->discount($total),
        ], $items);

        return $this->orders->find($id);
    }
}