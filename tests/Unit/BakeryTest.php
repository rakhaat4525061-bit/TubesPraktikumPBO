<?php
namespace Tests\Unit;

use App\Contracts\OrderRepositoryInterface;
use App\Discounts\BulkDiscount;
use App\Discounts\NoDiscount;
use App\Domain\Cart;
use App\Enums\OrderStatus;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\ProductNotFoundException;
use App\Services\CheckoutService;
use PHPUnit\Framework\TestCase;

class BakeryTest extends TestCase
{
    private function cart(): Cart
    {
        $cart = new Cart();
        $cart->addItem(1, 'Roti Keju', 10000, 6);
        return $cart;
    }

    public function test_total_keranjang(): void
    {
        $this->assertSame(60000, $this->cart()->total());
    }

    public function test_keranjang_baru_kosong(): void
    {
        $this->assertTrue((new Cart())->isEmpty());
    }

    public function test_tanpa_diskon(): void
    {
        $this->assertSame(0, (new NoDiscount())->discount(60000));
    }

    public function test_diskon_borongan(): void
    {
        $this->assertSame(6000, (new BulkDiscount())->discount(60000));
    }

    public function test_status_berikutnya(): void
    {
        $this->assertSame(OrderStatus::Diproses, OrderStatus::Baru->next());
    }

    public function test_status_tidak_boleh_loncat(): void
    {
        $this->expectException(InvalidStatusTransitionException::class);
        OrderStatus::Baru->transitionTo(OrderStatus::Selesai);
    }

    public function test_exception_membawa_id_produk(): void
    {
        $this->assertSame(99, (new ProductNotFoundException(99))->productId);
    }

    public function test_checkout_keranjang_kosong_ditolak(): void
    {
        $repo = $this->createStub(OrderRepositoryInterface::class);
        $this->expectException(EmptyCartException::class);
        (new CheckoutService($repo, new NoDiscount()))->checkout(new Cart(), 'Budi', '2026-12-10');
    }
}
