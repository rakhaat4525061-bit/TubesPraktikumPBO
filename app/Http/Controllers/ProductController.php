<?php
namespace App\Http\Controllers;

use App\Contracts\ProductRepositoryInterface;
use App\Http\Resources\ProductResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductRepositoryInterface $products) {}

    public function index()
    {
        return ProductResource::collection($this->products->all());
    }

    public function show(int $id)
    {
        return new ProductResource($this->products->findOrFail($id));
    }

    public function store(Request $request): JsonResponse
    {
        $product = $this->products->create($this->validated($request));

        return (new ProductResource($product))
            ->additional(['message' => 'Roti berhasil ditambahkan'])
            ->response()->setStatusCode(201);
    }

    public function update(Request $request, int $id)
    {
        $this->products->update($id, $this->validated($request));

        return (new ProductResource($this->products->findOrFail($id)))
            ->additional(['message' => 'Roti berhasil diperbarui']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->products->delete($id);

        return response()->json(['message' => 'Roti berhasil dihapus']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
        ]);
    }
}