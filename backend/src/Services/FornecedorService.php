<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\FornecedorDTO;
use AutoGestao\Repositories\FornecedorRepositoryInterface;

final class FornecedorService
{
    public function __construct(private FornecedorRepositoryInterface $repository) {}

    /** @return FornecedorDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    public function buscar(int $id): FornecedorDTO
    {
        $fornecedor = $this->repository->findById($id);
        if (!$fornecedor) {
            throw new \RuntimeException('Fornecedor não encontrado');
        }
        return $fornecedor;
    }

    public function criar(array $data): FornecedorDTO
    {
        $dto = FornecedorDTO::fromArray($data);
        if ($dto->nome === '') {
            throw new \InvalidArgumentException('Nome é obrigatório');
        }
        return $this->repository->create($dto);
    }

    public function atualizar(int $id, array $data): FornecedorDTO
    {
        $this->buscar($id);
        $dto = FornecedorDTO::fromArray(array_merge($data, ['id' => $id]));
        if ($dto->nome === '') {
            throw new \InvalidArgumentException('Nome é obrigatório');
        }
        return $this->repository->update($id, $dto);
    }

    public function excluir(int $id): void
    {
        $this->repository->delete($id);
    }
}
