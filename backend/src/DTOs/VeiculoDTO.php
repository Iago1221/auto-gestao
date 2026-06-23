<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class VeiculoDTO
{
    public function __construct(
        public ?int $id,
        public string $placa,
        public string $modelo,
        public int $marcaId,
        public int $proprietarioId,
        public ?string $marcaNome = null,
        public ?string $proprietarioNome = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            strtoupper(trim($data['placa'] ?? '')),
            trim($data['modelo'] ?? ''),
            (int) ($data['marca_id'] ?? $data['marcaId'] ?? 0),
            (int) ($data['proprietario_id'] ?? $data['proprietarioId'] ?? 0),
            $data['marca_nome'] ?? $data['marcaNome'] ?? null,
            $data['proprietario_nome'] ?? $data['proprietarioNome'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'placa' => $this->placa,
            'modelo' => $this->modelo,
            'marca_id' => $this->marcaId,
            'proprietario_id' => $this->proprietarioId,
            'marca_nome' => $this->marcaNome,
            'proprietario_nome' => $this->proprietarioNome,
        ];
    }
}
