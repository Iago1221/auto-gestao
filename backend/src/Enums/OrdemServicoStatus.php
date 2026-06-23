<?php

declare(strict_types=1);

namespace AutoGestao\Enums;

enum OrdemServicoStatus: int
{
    case Agendada = 1;
    case Concluida = 2;
    case Cancelada = 3;

    public function label(): string
    {
        return match ($this) {
            self::Agendada => 'Agendada',
            self::Concluida => 'Concluída',
            self::Cancelada => 'Cancelada',
        };
    }
}
