<?php
namespace App\Exceptions;

class EmptyCartException extends BakeryException
{
    public function __construct(public readonly string $customerName)
    {
        parent::__construct("Keranjang milik {$customerName} masih kosong.");
    }
}