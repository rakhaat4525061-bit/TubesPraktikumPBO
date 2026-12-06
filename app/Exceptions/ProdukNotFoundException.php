<?php
namespace App\Exceptions;

class ProductNotFoundException extends BakeryException
{
    public function __construct(public readonly int $productId)
    {
        parent::__construct("Roti dengan ID {$productId} tidak ditemukan.");
    }
}