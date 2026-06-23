<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\MovimentacaoDTO;
use AutoGestao\Enums\MovimentacaoTipo;
use AutoGestao\Repositories\ItemRepositoryInterface;
use AutoGestao\Repositories\MovimentacaoRepositoryInterface;

final class MovimentacaoService
{
    public function __construct(
        private MovimentacaoRepositoryInterface $repository,
        private ItemRepositoryInterface $itemRepository,
    ) {}

    /** @return MovimentacaoDTO[] */
    public function listar(?int $itemId = null): array
    {
        return $this->repository->findAll($itemId);
    }

    public function registrar(array $data): MovimentacaoDTO
    {
        $dto = MovimentacaoDTO::fromArray($data);
        $valid = [MovimentacaoTipo::EntradaManual->value, MovimentacaoTipo::SaidaManual->value];
        if (!in_array($dto->tipo, $valid, true)) {
            throw new \InvalidArgumentException('Tipo de movimentação inválido');
        }
        if ($dto->quantidade < 1) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero');
        }
        if (!$this->itemRepository->findById($dto->itemId)) {
            throw new \InvalidArgumentException('Item não encontrado');
        }

        $delta = match ($dto->tipo) {
            MovimentacaoTipo::EntradaManual->value => $dto->quantidade,
            MovimentacaoTipo::SaidaManual->value => -$dto->quantidade,
            default => throw new \InvalidArgumentException('Tipo manual esperado'),
        };

        $db = Database::connection();
        $db->beginTransaction();
        try {
            $this->itemRepository->updateQuantidade($dto->itemId, $delta);
            $mov = $this->repository->create($dto);
            $db->commit();
            return $mov;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
