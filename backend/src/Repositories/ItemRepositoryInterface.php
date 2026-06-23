<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\DTOs\ItemDTO;

interface ItemRepositoryInterface
{
    /** @return ItemDTO[] */
    public function findAll(): array;

    /** @return ItemDTO[] */
    public function search(string $term, int $limit = 20): array;

    public function findById(int $id): ?ItemDTO;

    public function create(ItemDTO $dto): ItemDTO;

    public function update(int $id, ItemDTO $dto): ItemDTO;

    public function delete(int $id): void;

    public function updateQuantidade(int $id, int $delta): void;
}
