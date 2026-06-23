<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\VeiculoDTO;

interface VeiculoRepositoryInterface
{
    /** @return VeiculoDTO[] */
    public function findAll(): array;

    /** @return VeiculoDTO[] */
    public function search(?string $term, ?int $proprietarioId, int $limit = 20): array;

    public function findById(int $id): ?VeiculoDTO;

    public function create(VeiculoDTO $dto): VeiculoDTO;

    public function update(int $id, VeiculoDTO $dto): VeiculoDTO;

    public function delete(int $id): void;
}
