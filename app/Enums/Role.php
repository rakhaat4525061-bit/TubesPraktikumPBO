<?php
namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function homePath(): string
    {
        return match ($this) {
            self::Admin => '/admin/products',
            self::User => '/',
        };
    }
}