<?php

declare(strict_types=1);

namespace AutoGestao\DTOs;

final readonly class ItemDTO
{
    public function __construct(
        public ?int $id,
        public string $sku,
        public string $descricao,
        public ?int $fornecedorId,
        public int $quantidade,
        public int $estoqueMinimo,
        public float $custo,
        public float $precoVenda,
        public ?string $fornecedorNome = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            strtoupper(trim($data['sku'] ?? '')),
            trim($data['descricao'] ?? ''),
            isset($data['fornecedor_id']) || isset($data['fornecedorId'])
                ? (int) ($data['fornecedor_id'] ?? $data['fornecedorId'])
                : null,
            (int) ($data['quantidade'] ?? 0),
            (int) ($data['estoque_minimo'] ?? $data['estoqueMinimo'] ?? 0),
            (float) ($data['custo'] ?? 0),
            (float) ($data['preco_venda'] ?? $data['precoVenda'] ?? 0),
            $data['fornecedor_nome'] ?? $data['fornecedorNome'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'descricao' => $this->descricao,
            'fornecedor_id' => $this->fornecedorId,
            'quantidade' => $this->quantidade,
            'estoque_minimo' => $this->estoqueMinimo,
            'custo' => $this->custo,
            'preco_venda' => $this->precoVenda,
            'fornecedor_nome' => $this->fornecedorNome,
        ];
    }
}
