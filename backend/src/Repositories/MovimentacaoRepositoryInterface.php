<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\MovimentacaoDTO;

interface MovimentacaoRepositoryInterface
{
    /** @return MovimentacaoDTO[] */
    public function findAll(?int $itemId = null): array;

    public function create(MovimentacaoDTO $dto): MovimentacaoDTO;
}
