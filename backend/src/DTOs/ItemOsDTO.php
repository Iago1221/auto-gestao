<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class ItemOsDTO
{
    public function __construct(
        public ?int $id,
        public int $ordemServicoId,
        public int $itemId,
        public int $quantidade,
        public float $precoCobrado,
        public ?string $itemDescricao = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            (int) ($data['ordem_servico_id'] ?? $data['ordemServicoId'] ?? 0),
            (int) ($data['item_id'] ?? $data['itemId'] ?? 0),
            (int) ($data['quantidade'] ?? 1),
            (float) ($data['preco_cobrado'] ?? $data['precoCobrado'] ?? 0),
            $data['item_descricao'] ?? $data['itemDescricao'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ordem_servico_id' => $this->ordemServicoId,
            'item_id' => $this->itemId,
            'quantidade' => $this->quantidade,
            'preco_cobrado' => $this->precoCobrado,
            'item_descricao' => $this->itemDescricao,
        ];
    }
}
