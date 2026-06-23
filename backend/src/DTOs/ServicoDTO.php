<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class ServicoDTO
{
    public function __construct(
        public ?int $id,
        public string $nome,
        public float $precoPadrao,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            trim($data['nome'] ?? ''),
            (float) ($data['preco_padrao'] ?? $data['precoPadrao'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'preco_padrao' => $this->precoPadrao,
        ];
    }
}
