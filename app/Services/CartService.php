<?php
namespace App\Services;

use App\Contracts\ProductRepositoryInterface;
use App\Domain\Cart;

class CartService
{
    public function __construct(private ProductRepositoryInterface $products) {}

    public function add(int $id): void
    {
        $this->products->findOrFail($id);
        $cart = session('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        session(['cart' => $cart]);
    }

    public function remove(int $id): void { session()->forget("cart.$id"); }

    public function clear(): void { session()->forget('cart'); }

    public function current(): Cart
    {
        $saved = session('cart', []);
        $cart = new Cart();
        foreach ($this->products->findMany(array_keys($saved)) as $p) {
            $cart->addItem($p->id, $p->name, $p->price, $saved[$p->id]);
        }
        return $cart;
    }
}
