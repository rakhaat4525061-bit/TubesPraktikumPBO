<?php
namespace App\Domain;

class Cart
{
    private array $items = [];

    public function addItem(int $productId, string $name, int $price, int $qty): void
    {
        $this->items[] = new CartItem($productId, $name, $price, $qty);
    }

    public function items(): array { return $this->items; }

    public function isEmpty(): bool { return $this->items === []; }

    public function total(): int
    {
        return array_sum(array_map(fn (CartItem $i) => $i->subtotal(), $this->items));
    }
}
