<?php
namespace Tests\Unit;

use App\Domain\CartItem;
use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidStatusTransitionException;
use PHPUnit\Framework\TestCase;

class ExtraTest extends TestCase
{
    public function test_subtotal_item(): void
    {
        $this->assertSame(15000, (new CartItem(1, 'Roti', 5000, 3))->subtotal());
    }

    public function test_role_admin_home_path(): void
    {
        $this->assertSame('/admin/products', Role::Admin->homePath());
    }

    public function test_role_user_home_path(): void
    {
        $this->assertSame('/', Role::User->homePath());
    }

    public function test_exception_keranjang_kosong_membawa_nama(): void
    {
        $this->assertSame('Budi', (new EmptyCartException('Budi'))->customerName);
    }

    public function test_exception_status_membawa_data(): void
    {
        $e = new InvalidStatusTransitionException(OrderStatus::Baru, OrderStatus::Selesai);
        $this->assertSame(OrderStatus::Baru, $e->from);
        $this->assertSame(OrderStatus::Selesai, $e->to);
    }

    public function test_status_selesai_tidak_punya_berikutnya(): void
    {
        $this->assertNull(OrderStatus::Selesai->next());
    }
}