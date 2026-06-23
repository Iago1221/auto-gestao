<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\OrdemServicoDTO;

interface OrdemServicoRepositoryInterface
{
    /** @return OrdemServicoDTO[] */
    public function findAll(): array;

    public function findById(int $id): ?OrdemServicoDTO;

    public function create(OrdemServicoDTO $dto): OrdemServicoDTO;

    public function updateStatus(int $id, int $status): OrdemServicoDTO;

    public function delete(int $id): void;
}
