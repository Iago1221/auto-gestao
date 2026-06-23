<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class MovimentacaoDTO
{
    public function __construct(
        public ?int $id,
        public int $itemId,
        public int $quantidade,
        public int $tipo,
        public ?int $ordemServicoId,
        public ?string $createdAt = null,
        public ?string $itemDescricao = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            (int) ($data['item_id'] ?? $data['itemId'] ?? 0),
            (int) ($data['quantidade'] ?? 0),
            (int) ($data['tipo'] ?? 0),
            isset($data['ordem_servico_id']) || isset($data['ordemServicoId'])
                ? (int) ($data['ordem_servico_id'] ?? $data['ordemServicoId'])
                : null,
            $data['created_at'] ?? $data['createdAt'] ?? null,
            $data['item_descricao'] ?? $data['itemDescricao'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'item_id' => $this->itemId,
            'quantidade' => $this->quantidade,
            'tipo' => $this->tipo,
            'ordem_servico_id' => $this->ordemServicoId,
            'created_at' => $this->createdAt,
            'item_descricao' => $this->itemDescricao,
        ];
    }
}
