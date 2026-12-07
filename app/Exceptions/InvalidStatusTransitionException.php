<?php
namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidStatusTransitionException extends BakeryException
{
    public function __construct(
        public readonly OrderStatus $from,
        public readonly OrderStatus $to,
    ) {
        parent::__construct("Status {$from->value} tidak bisa diubah ke {$to->value}.");
    }
}