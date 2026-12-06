<?php
namespace App\Contracts;

interface DiscountPolicy
{
    public function discount(int $total): int;
}