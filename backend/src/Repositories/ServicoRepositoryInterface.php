<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\ServicoDTO;

interface ServicoRepositoryInterface
{
    /** @return ServicoDTO[] */
    public function findAll(): array;

    /** @return ServicoDTO[] */
    public function search(string $term, int $limit = 20): array;

    public function findById(int $id): ?ServicoDTO;

    public function create(ServicoDTO $dto): ServicoDTO;

    public function update(int $id, ServicoDTO $dto): ServicoDTO;

    public function delete(int $id): void;
}
