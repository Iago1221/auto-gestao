<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\MarcaDTO;
use AutoGestao\Repositories\MarcaRepositoryInterface;

final class MarcaService
{
    public function __construct(private MarcaRepositoryInterface $repository) {}

    /** @return MarcaDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    public function criar(array $data): MarcaDTO
    {
        $dto = MarcaDTO::fromArray($data);
        if ($dto->nome === '') {
            throw new \InvalidArgumentException('Nome é obrigatório');
        }
        return $this->repository->create($dto);
    }
}
