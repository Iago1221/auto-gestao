<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class AgendamentoDTO
{
    public function __construct(
        public ?int $id,
        public string $data,
        public string $hora,
        public int $ordemServicoId,
        public ?string $placa = null,
        public ?string $veiculoModelo = null,
        public ?string $proprietarioNome = null,
        public ?int $osStatus = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            $data['data'] ?? '',
            $data['hora'] ?? '',
            (int) ($data['ordem_servico_id'] ?? $data['ordemServicoId'] ?? 0),
            $data['placa'] ?? null,
            $data['veiculo_modelo'] ?? $data['veiculoModelo'] ?? null,
            $data['proprietario_nome'] ?? $data['proprietarioNome'] ?? null,
            isset($data['os_status']) || isset($data['osStatus'])
                ? (int) ($data['os_status'] ?? $data['osStatus'])
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'data' => $this->data,
            'hora' => $this->hora,
            'ordem_servico_id' => $this->ordemServicoId,
            'placa' => $this->placa,
            'veiculo_modelo' => $this->veiculoModelo,
            'proprietario_nome' => $this->proprietarioNome,
            'os_status' => $this->osStatus,
        ];
    }
}
