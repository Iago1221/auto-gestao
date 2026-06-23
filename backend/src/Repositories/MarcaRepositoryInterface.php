<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\MarcaDTO;

interface MarcaRepositoryInterface
{
    /** @return MarcaDTO[] */
    public function findAll(): array;

    public function findById(int $id): ?MarcaDTO;

    public function create(MarcaDTO $dto): MarcaDTO;
}
