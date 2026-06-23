<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class MarcaDTO
{
    public function __construct(
        public ?int $id,
        public string $nome,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            trim($data['nome'] ?? ''),
        );
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'nome' => $this->nome];
    }
}
