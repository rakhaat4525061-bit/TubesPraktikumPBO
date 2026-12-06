<?php
namespace App\Discounts;

use App\Contracts\DiscountPolicy;

class NoDiscount implements DiscountPolicy
{
    public function discount(int $total): int
    {
        return 0;
    }
}