<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\Repositories\AgendamentoRepositoryInterface;

final class AgendamentoService
{
    public function __construct(private AgendamentoRepositoryInterface $repository) {}

    /** @return array */
    public function listar(): array
    {
        return $this->repository->findAll();
    }
}
