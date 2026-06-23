<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\FornecedorDTO;

interface FornecedorRepositoryInterface
{
    /** @return FornecedorDTO[] */
    public function findAll(): array;

    public function findById(int $id): ?FornecedorDTO;

    public function create(FornecedorDTO $dto): FornecedorDTO;

    public function update(int $id, FornecedorDTO $dto): FornecedorDTO;

    public function delete(int $id): void;
}
