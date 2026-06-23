<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class OrdemServicoDTO
{
    /** @param ServicoOsDTO[] $servicos */
    /** @param ItemOsDTO[] $itens */
    public function __construct(
        public ?int $id,
        public int $status,
        public int $veiculoId,
        public ?string $createdAt = null,
        public ?string $placa = null,
        public ?string $veiculoModelo = null,
        public ?string $proprietarioNome = null,
        public ?AgendamentoDTO $agendamento = null,
        public array $servicos = [],
        public array $itens = [],
    ) {}

    public static function fromArray(array $data): self
    {
        $servicos = array_map(
            fn (array $s) => ServicoOsDTO::fromArray($s),
            $data['servicos'] ?? []
        );
        $itens = array_map(
            fn (array $i) => ItemOsDTO::fromArray($i),
            $data['itens'] ?? []
        );
        $agendamento = isset($data['agendamento'])
            ? AgendamentoDTO::fromArray($data['agendamento'])
            : null;

        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            (int) ($data['status'] ?? 1),
            (int) ($data['veiculo_id'] ?? $data['veiculoId'] ?? 0),
            $data['created_at'] ?? $data['createdAt'] ?? null,
            $data['placa'] ?? null,
            $data['veiculo_modelo'] ?? $data['veiculoModelo'] ?? null,
            $data['proprietario_nome'] ?? $data['proprietarioNome'] ?? null,
            $agendamento,
            $servicos,
            $itens,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'veiculo_id' => $this->veiculoId,
            'created_at' => $this->createdAt,
            'placa' => $this->placa,
            'veiculo_modelo' => $this->veiculoModelo,
            'proprietario_nome' => $this->proprietarioNome,
            'agendamento' => $this->agendamento?->toArray(),
            'servicos' => array_map(fn (ServicoOsDTO $s) => $s->toArray(), $this->servicos),
            'itens' => array_map(fn (ItemOsDTO $i) => $i->toArray(), $this->itens),
        ];
    }
}
