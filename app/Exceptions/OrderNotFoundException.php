<?php
namespace App\Exceptions;

class OrderNotFoundException extends BakeryException
{
    public function __construct(public readonly int $orderId)
    {
        parent::__construct("Pesanan dengan ID {$orderId} tidak ditemukan.");
    }
}