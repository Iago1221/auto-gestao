<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class ClienteDTO
{
    public function __construct(
        public ?int $id,
        public string $nome,
        public ?string $telefone,
        public ?string $email,
        public int $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            trim($data['nome'] ?? ''),
            $data['telefone'] ?? null,
            $data['email'] ?? null,
            (int) ($data['status'] ?? 1),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'telefone' => $this->telefone,
            'email' => $this->email,
            'status' => $this->status,
        ];
    }
}
