<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\AgendamentoDTO;

interface AgendamentoRepositoryInterface
{
    /** @return AgendamentoDTO[] */
    public function findAll(): array;

    public function findById(int $id): ?AgendamentoDTO;

    public function findByOrdemServicoId(int $osId): ?AgendamentoDTO;

    public function create(AgendamentoDTO $dto): AgendamentoDTO;

    public function update(int $id, AgendamentoDTO $dto): AgendamentoDTO;

    public function updateByOrdemServicoId(int $osId, AgendamentoDTO $dto): AgendamentoDTO;

    public function delete(int $id): void;
}
