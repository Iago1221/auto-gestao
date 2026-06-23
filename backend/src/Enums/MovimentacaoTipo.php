<?php

declare(strict_types=1);

namespace AutoGestao\Enums;

enum MovimentacaoTipo: int
{
    case EntradaManual = 1;
    case SaidaManual = 2;
    case SaidaOs = 3;

    public function label(): string
    {
        return match ($this) {
            self::EntradaManual => 'Entrada manual',
            self::SaidaManual => 'Saída manual',
            self::SaidaOs => 'Saída por OS',
        };
    }
}
