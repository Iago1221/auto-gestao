<?php

declare(strict_types=1);

namespace AutoGestao\Enums;

enum ClienteStatus: int
{
    case Ativo = 1;
    case Inativo = 2;

    public function label(): string
    {
        return match ($this) {
            self::Ativo => 'Ativo',
            self::Inativo => 'Inativo',
        };
    }
}
