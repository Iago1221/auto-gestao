<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\DTOs\ItemDTO;
use AutoGestao\Repositories\FornecedorRepositoryInterface;
use AutoGestao\Repositories\ItemRepositoryInterface;

final class ItemService
{
    public function __construct(
        private ItemRepositoryInterface $repository,
        private FornecedorRepositoryInterface $fornecedorRepository,
    ) {}

    /** @return ItemDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    /** @return ItemDTO[] */
    public function pesquisar(string $term): array
    {
        return $this->repository->search($term);
    }

    public function buscar(int $id): ItemDTO
    {
        $item = $this->repository->findById($id);
        if (!$item) {
            throw new \RuntimeException('Item não encontrado');
        }
        return $item;
    }

    public function criar(array $data): ItemDTO
    {
        $dto = ItemDTO::fromArray($data);
        $this->validar($dto);
        return $this->repository->create($dto);
    }

    public function atualizar(int $id, array $data): ItemDTO
    {
        $this->buscar($id);
        $dto = ItemDTO::fromArray(array_merge($data, ['id' => $id]));
        $this->validar($dto, false);
        return $this->repository->update($id, $dto);
    }

    public function excluir(int $id): void
    {
        $this->repository->delete($id);
    }

    /** @return ItemDTO[] */
    public function listarEstoqueBaixo(): array
    {
        return array_values(array_filter(
            $this->repository->findAll(),
            fn (ItemDTO $item) => $item->quantidade <= $item->estoqueMinimo
        ));
    }

    private function validar(ItemDTO $dto, bool $isCreate = true): void
    {
        if ($dto->sku === '' || strlen($dto->sku) > 8) {
            throw new \InvalidArgumentException('SKU é obrigatório e deve ter até 8 caracteres');
        }
        if ($dto->descricao === '') {
            throw new \InvalidArgumentException('Descrição é obrigatória');
        }
        if ($dto->fornecedorId && !$this->fornecedorRepository->findById($dto->fornecedorId)) {
            throw new \InvalidArgumentException('Fornecedor não encontrado');
        }
        if ($isCreate && $dto->quantidade < 0) {
            throw new \InvalidArgumentException('Quantidade não pode ser negativa');
        }
    }
}
