<?php
namespace App\Http\Controllers;

use App\Contracts\DiscountPolicy;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $carts) {}

    public function index(DiscountPolicy $policy)
    {
        $cart = $this->carts->current();

        return view('cart', [
            'items' => $cart->items(),
            'total' => $cart->total(),
            'discount' => $policy->discount($cart->total()),
        ]);
    }

    public function add(int $product)
    {
        $this->carts->add($product);
        return back()->with('success', 'Ditambahkan ke keranjang');
    }

    public function remove(int $id)
    {
        $this->carts->remove($id);
        return back();
    }

    public function checkout(Request $request, CheckoutService $checkout)
{
    $data = $request->validate([
        'pickup_date' => 'required|date|after_or_equal:today',
    ]);

    $checkout->checkout($this->carts->current(), $request->user()->name, $data['pickup_date']);
    $this->carts->clear();

    return redirect('/')->with('success', 'Pesanan berhasil dibuat');
}
}