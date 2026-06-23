<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\ClienteDTO;

interface ClienteRepositoryInterface
{
    /** @return ClienteDTO[] */
    public function findAll(): array;

    /** @return ClienteDTO[] */
    public function search(string $term, int $limit = 20): array;

    public function findById(int $id): ?ClienteDTO;

    public function create(ClienteDTO $dto): ClienteDTO;

    public function update(int $id, ClienteDTO $dto): ClienteDTO;

    public function delete(int $id): void;
}
