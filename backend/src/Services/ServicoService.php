<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\ServicoDTO;
use AutoGestao\Repositories\ServicoRepositoryInterface;

final class ServicoService
{
    public function __construct(private ServicoRepositoryInterface $repository) {}

    /** @return ServicoDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    /** @return ServicoDTO[] */
    public function pesquisar(string $term): array
    {
        return $this->repository->search($term);
    }

    public function buscar(int $id): ServicoDTO
    {
        $servico = $this->repository->findById($id);
        if (!$servico) {
            throw new \RuntimeException('Serviço não encontrado');
        }
        return $servico;
    }

    public function criar(array $data): ServicoDTO
    {
        $dto = ServicoDTO::fromArray($data);
        if ($dto->nome === '') {
            throw new \InvalidArgumentException('Nome é obrigatório');
        }
        return $this->repository->create($dto);
    }

    public function atualizar(int $id, array $data): ServicoDTO
    {
        $this->buscar($id);
        $dto = ServicoDTO::fromArray(array_merge($data, ['id' => $id]));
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
