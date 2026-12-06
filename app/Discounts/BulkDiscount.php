<?php
namespace App\Discounts;

use App\Contracts\DiscountPolicy;

class BulkDiscount implements DiscountPolicy
{
    public function discount(int $total): int
    {
        return $total >= 50000 ? intdiv($total, 10) : 0;
    }
}