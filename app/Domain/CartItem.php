<?php
namespace App\Domain;

class CartItem
{
    public function __construct(
        public readonly int $productId,
        public readonly string $name,
        public readonly int $price,
        public readonly int $qty,
    ) {}

    public function subtotal(): int
    {
        return $this->price * $this->qty;
    }
}
