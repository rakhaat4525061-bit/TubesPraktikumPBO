<?php
namespace App\Enums;

use App\Exceptions\InvalidStatusTransitionException;

enum OrderStatus: string
{
    case Baru = 'baru';
    case Diproses = 'diproses';
    case Selesai = 'selesai';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function next(): ?self
    {
        return match ($this) {
            self::Baru => self::Diproses,
            self::Diproses => self::Selesai,
            self::Selesai => null,
        };
    }

    public function transitionTo(self $target): self
    {
        if ($this->next() !== $target) {
            throw new InvalidStatusTransitionException($this, $target);
        }
        return $target;
    }
}