<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\VeiculoDTO;
use AutoGestao\Repositories\ClienteRepositoryInterface;
use AutoGestao\Repositories\MarcaRepositoryInterface;
use AutoGestao\Repositories\VeiculoRepositoryInterface;

final class VeiculoService
{
    public function __construct(
        private VeiculoRepositoryInterface $repository,
        private MarcaRepositoryInterface $marcaRepository,
        private ClienteRepositoryInterface $clienteRepository,
    ) {}

    /** @return VeiculoDTO[] */
    public function listar(?string $term = null, ?int $proprietarioId = null): array
    {
        if (($term !== null && trim($term) !== '') || $proprietarioId !== null) {
            return $this->repository->search(
                $term !== null && trim($term) !== '' ? trim($term) : null,
                $proprietarioId,
                $proprietarioId !== null && ($term === null || trim($term) === '') ? 100 : 20,
            );
        }
        return $this->repository->findAll();
    }

    public function buscar(int $id): VeiculoDTO
    {
        $veiculo = $this->repository->findById($id);
        if (!$veiculo) {
            throw new \RuntimeException('Veículo não encontrado');
        }
        return $veiculo;
    }

    public function criar(array $data): VeiculoDTO
    {
        $dto = VeiculoDTO::fromArray($data);
        $this->validar($dto);
        return $this->repository->create($dto);
    }

    public function atualizar(int $id, array $data): VeiculoDTO
    {
        $this->buscar($id);
        $dto = VeiculoDTO::fromArray(array_merge($data, ['id' => $id]));
        $this->validar($dto);
        return $this->repository->update($id, $dto);
    }

    public function excluir(int $id): void
    {
        $this->repository->delete($id);
    }

    private function validar(VeiculoDTO $dto): void
    {
        if ($dto->placa === '' || $dto->modelo === '') {
            throw new \InvalidArgumentException('Placa e modelo são obrigatórios');
        }
        if (!$this->marcaRepository->findById($dto->marcaId)) {
            throw new \InvalidArgumentException('Marca não encontrada');
        }
        if (!$this->clienteRepository->findById($dto->proprietarioId)) {
            throw new \InvalidArgumentException('Proprietário não encontrado');
        }
    }
}
