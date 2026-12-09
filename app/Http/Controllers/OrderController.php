<?php
namespace App\Http\Controllers;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Services\OrderStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private OrderService $service,
        private OrderStatusService $statuses,
    ) {}

    public function index()
    {
        return OrderResource::collection($this->orders->all());
    }

    public function show(int $id)
    {
        return new OrderResource($this->orders->find($id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'items' => ['present', 'array'],
            'items.*.product_id' => ['required', 'integer', 'distinct'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $order = $this->service->create($data['customer_name'], $data['pickup_date'], $data['items']);

        return (new OrderResource($order))
            ->additional(['message' => 'Pesanan berhasil dibuat'])
            ->response()->setStatusCode(201);
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $this->statuses->change($id, OrderStatus::from($data['status']));

        return (new OrderResource($this->orders->find($id)))
            ->additional(['message' => 'Status pesanan diperbarui']);
    }
}