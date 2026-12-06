<?php
namespace App\Http\Controllers;

use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Enums\OrderStatus;
use App\Models\Product;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $products,
        private OrderRepositoryInterface $orders,
    ) {}

    public function index()
    {
        return view('admin.index', [
            'products' => $this->products->all(),
            'orders' => $this->orders->all(),
        ]);
    }

    public function create()
    {
        return view('admin.form', ['product' => new Product]);
    }

    public function store(Request $request)
    {
        $this->products->create($this->rules($request));
        return redirect('/admin/products');
    }

    public function edit(int $product)
    {
        return view('admin.form', ['product' => $this->products->findOrFail($product)]);
    }

    public function update(Request $request, int $product)
    {
        $this->products->update($product, $this->rules($request));
        return redirect('/admin/products');
    }

    public function destroy(int $product)
    {
        $this->products->delete($product);
        return back();
    }

    public function status(Request $request, int $id, OrderStatusService $service)
    {
        $data = $request->validate(['status' => ['required', Rule::enum(OrderStatus::class)]]);
        $service->change($id, OrderStatus::from($data['status']));
        return back();
    }

    private function rules(Request $request): array
    {
        return $request->validate([
            'name' => 'required|max:100',
            'description' => 'nullable|max:500',
            'price' => 'required|integer|min:0',
        ]);
    }
}