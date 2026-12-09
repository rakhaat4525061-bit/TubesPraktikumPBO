<?php

use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Discounts\BulkDiscount;
use App\Discounts\NoDiscount;
use App\Domain\Cart;
use App\Domain\CartItem;
use App\Enums\OrderStatus;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\OrderNotFoundException;
use App\Exceptions\ProductNotFoundException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\OrderStatusService;

class FakeProductRepo implements ProductRepositoryInterface
{
    public array $data = [];

    public function __construct()
    {
        foreach ([[1, 'Roti Cokelat', 8000], [2, 'Roti Keju', 9000], [3, 'Roti Sobek', 22000]] as [$id, $name, $price]) {
            $this->data[$id] = (new Product(['name' => $name, 'description' => null, 'price' => $price]))
                ->forceFill(['id' => $id]);
        }
    }

    public function all(): iterable { return array_values($this->data); }

    public function findMany(array $ids): iterable
    {
        return array_values(array_intersect_key($this->data, array_flip($ids)));
    }

    public function findOrFail(int $id): Product
    {
        return $this->data[$id] ?? throw new ProductNotFoundException($id);
    }

    public function create(array $data): Product
    {
        $id = count($this->data) + 1;
        return $this->data[$id] = (new Product($data))->forceFill(['id' => $id]);
    }

    public function update(int $id, array $data): void { $this->findOrFail($id)->fill($data); }

    public function delete(int $id): void
    {
        $this->findOrFail($id);
        unset($this->data[$id]);
    }
}

class FakeOrderRepo implements OrderRepositoryInterface
{
    public array $orders = [];

    public function all(): iterable { return array_values($this->orders); }

    public function find(int $id): Order
    {
        return $this->orders[$id] ?? throw new OrderNotFoundException($id);
    }

    public function createWithItems(array $data, array $items): int
    {
        $id = count($this->orders) + 1;
        $order = (new Order($data))->forceFill(['id' => $id]);
        $order->setRelation('items', collect($items)->map(fn ($i) => (new OrderItem())->forceFill($i)));
        $this->orders[$id] = $order;
        return $id;
    }

    public function statusOf(int $id): OrderStatus { return $this->find($id)->status; }

    public function updateStatus(int $id, OrderStatus $status): void
    {
        $this->find($id)->forceFill(['status' => $status]);
    }
}

function tangkap(callable $fn): ?Throwable
{
    try {
        $fn();
    } catch (Throwable $e) {
        return $e;
    }
    return null;
}

function layananPesanan(?FakeOrderRepo $orders = null): OrderService
{
    return new OrderService(new FakeProductRepo(), $orders ?? new FakeOrderRepo(), new BulkDiscount());
}

test('keranjang baru kosong dan total dijumlah dari subtotal item', function () {
    $cart = new Cart();
    expect($cart->isEmpty())->toBeTrue();

    $cart->addItem(1, 'Roti Cokelat', 8000, 2);
    $cart->addItem(2, 'Roti Keju', 9000, 1);

    expect($cart->isEmpty())->toBeFalse()
        ->and($cart->total())->toBe(25000)
        ->and((new CartItem(1, 'Roti Cokelat', 8000, 2))->subtotal())->toBe(16000);
});

test('NoDiscount tidak memberi potongan', function () {
    expect((new NoDiscount())->discount(100000))->toBe(0);
});

test('BulkDiscount memberi 10 persen mulai Rp50.000', function () {
    $policy = new BulkDiscount();

    expect($policy->discount(50000))->toBe(5000)
        ->and($policy->discount(49999))->toBe(0);
});

test('status pesanan maju berurutan dan selesai tidak punya lanjutan', function () {
    expect(OrderStatus::from('baru')->next())->toBe(OrderStatus::from('diproses'))
        ->and(OrderStatus::from('diproses')->next())->toBe(OrderStatus::from('selesai'))
        ->and(OrderStatus::from('selesai')->next())->toBeNull();
});

test('status tidak boleh loncat dan exception membawa data', function () {
    $e = tangkap(fn () => OrderStatus::from('baru')->transitionTo(OrderStatus::from('selesai')));

    expect($e)->toBeInstanceOf(InvalidStatusTransitionException::class)
        ->and($e->from)->toBe(OrderStatus::from('baru'))
        ->and($e->to)->toBe(OrderStatus::from('selesai'));
});

test('exception roti tidak ditemukan membawa id roti', function () {
    $e = new ProductNotFoundException(99);

    expect($e->productId)->toBe(99)->and($e->getMessage())->toContain('99');
});

test('pesanan kosong ditolak dan exception membawa nama pemesan', function () {
    $e = tangkap(fn () => layananPesanan()->create('Budi', '2027-12-31', []));

    expect($e)->toBeInstanceOf(EmptyCartException::class)->and($e->customerName)->toBe('Budi');
});

test('pesanan di bawah Rp50.000 tanpa diskon', function () {
    $order = layananPesanan()->create('Budi', '2027-12-31', [
        ['product_id' => 1, 'qty' => 2],
        ['product_id' => 2, 'qty' => 1],
    ]);

    expect($order->total)->toBe(25000)
        ->and($order->status)->toBe(OrderStatus::from('baru'))
        ->and($order->items)->toHaveCount(2);
});

test('pesanan Rp50.000 ke atas mendapat diskon 10 persen', function () {
    $order = layananPesanan()->create('Sari', '2027-12-31', [
        ['product_id' => 3, 'qty' => 3],
    ]);

    expect($order->total)->toBe(59400);
});

test('memesan roti yang tidak ada ditolak dengan id roti', function () {
    $e = tangkap(fn () => layananPesanan()->create('Budi', '2027-12-31', [
        ['product_id' => 999, 'qty' => 1],
    ]));

    expect($e)->toBeInstanceOf(ProductNotFoundException::class)->and($e->productId)->toBe(999);
});

test('service status memajukan pesanan dan menolak loncat', function () {
    $orders = new FakeOrderRepo();
    layananPesanan($orders)->create('Budi', '2027-12-31', [['product_id' => 1, 'qty' => 1]]);
    $service = new OrderStatusService($orders);

    $service->change(1, OrderStatus::from('diproses'));
    expect($orders->statusOf(1))->toBe(OrderStatus::from('diproses'));

    $e = tangkap(fn () => $service->change(1, OrderStatus::from('baru')));
    expect($e)->toBeInstanceOf(InvalidStatusTransitionException::class);
});

test('pesanan yang tidak ada ditolak dengan id pesanan', function () {
    $service = new OrderStatusService(new FakeOrderRepo());
    $e = tangkap(fn () => $service->change(42, OrderStatus::from('diproses')));

    expect($e)->toBeInstanceOf(OrderNotFoundException::class)->and($e->orderId)->toBe(42);
});