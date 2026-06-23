<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class ServicoOsDTO
{
    public function __construct(
        public ?int $id,
        public int $ordemServicoId,
        public int $servicoId,
        public int $quantidade,
        public float $precoCobrado,
        public ?string $servicoNome = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            (int) ($data['ordem_servico_id'] ?? $data['ordemServicoId'] ?? 0),
            (int) ($data['servico_id'] ?? $data['servicoId'] ?? 0),
            (int) ($data['quantidade'] ?? 1),
            (float) ($data['preco_cobrado'] ?? $data['precoCobrado'] ?? 0),
            $data['servico_nome'] ?? $data['servicoNome'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ordem_servico_id' => $this->ordemServicoId,
            'servico_id' => $this->servicoId,
            'quantidade' => $this->quantidade,
            'preco_cobrado' => $this->precoCobrado,
            'servico_nome' => $this->servicoNome,
        ];
    }
}
