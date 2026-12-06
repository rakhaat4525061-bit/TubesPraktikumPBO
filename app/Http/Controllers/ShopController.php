<?php
namespace App\Http\Controllers;

use App\Contracts\ProductRepositoryInterface;

class ShopController extends Controller
{
    public function __construct(private ProductRepositoryInterface $products) {}

    public function index()
    {
        return view('shop', ['products' => $this->products->all()]);
    }
}