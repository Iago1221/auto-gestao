<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\ClienteDTO;
use AutoGestao\Enums\ClienteStatus;
use AutoGestao\Repositories\ClienteRepositoryInterface;

final class ClienteService
{
    public function __construct(private ClienteRepositoryInterface $repository) {}

    /** @return ClienteDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    /** @return ClienteDTO[] */
    public function pesquisar(string $term): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }
        return $this->repository->search($term);
    }

    public function buscar(int $id): ClienteDTO
    {
        $cliente = $this->repository->findById($id);
        if (!$cliente) {
            throw new \RuntimeException('Cliente não encontrado');
        }
        return $cliente;
    }

    public function criar(array $data): ClienteDTO
    {
        $dto = ClienteDTO::fromArray($data);
        $this->validar($dto);
        return $this->repository->create($dto);
    }

    public function atualizar(int $id, array $data): ClienteDTO
    {
        $this->buscar($id);
        $dto = ClienteDTO::fromArray(array_merge($data, ['id' => $id]));
        $this->validar($dto);
        return $this->repository->update($id, $dto);
    }

    public function excluir(int $id): void
    {
        $this->repository->delete($id);
    }

    private function validar(ClienteDTO $dto): void
    {
        if ($dto->nome === '') {
            throw new \InvalidArgumentException('Nome é obrigatório');
        }
        if (!in_array($dto->status, [ClienteStatus::Ativo->value, ClienteStatus::Inativo->value], true)) {
            throw new \InvalidArgumentException('Status inválido');
        }
    }
}
