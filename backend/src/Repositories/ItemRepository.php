<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\ItemDTO;
use PDO;

final class ItemRepository implements ItemRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $sql = 'SELECT i.*, f.nome AS fornecedor_nome FROM itens i
                LEFT JOIN fornecedores f ON f.id = i.fornecedor_id
                ORDER BY i.descricao';
        $stmt = $this->db->query($sql);
        return array_map(fn (array $row) => ItemDTO::fromArray($row), $stmt->fetchAll());
    }

    public function search(string $term, int $limit = 20): array
    {
        $sql = 'SELECT i.*, f.nome AS fornecedor_nome FROM itens i
                LEFT JOIN fornecedores f ON f.id = i.fornecedor_id
                WHERE i.sku ILIKE :term OR i.descricao ILIKE :term
                ORDER BY i.descricao LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue('term', '%' . $term . '%');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn (array $row) => ItemDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?ItemDTO
    {
        $sql = 'SELECT i.*, f.nome AS fornecedor_nome FROM itens i
                LEFT JOIN fornecedores f ON f.id = i.fornecedor_id
                WHERE i.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ItemDTO::fromArray($row) : null;
    }

    public function create(ItemDTO $dto): ItemDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO itens (sku, descricao, fornecedor_id, quantidade, estoque_minimo, custo, preco_venda)
             VALUES (:sku, :descricao, :fornecedor_id, :quantidade, :estoque_minimo, :custo, :preco_venda) RETURNING id'
        );
        $stmt->execute([
            'sku' => $dto->sku,
            'descricao' => $dto->descricao,
            'fornecedor_id' => $dto->fornecedorId,
            'quantidade' => $dto->quantidade,
            'estoque_minimo' => $dto->estoqueMinimo,
            'custo' => $dto->custo,
            'preco_venda' => $dto->precoVenda,
        ]);
        return $this->findById((int) $stmt->fetchColumn());
    }

    public function update(int $id, ItemDTO $dto): ItemDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE itens SET sku = :sku, descricao = :descricao, fornecedor_id = :fornecedor_id,
             estoque_minimo = :estoque_minimo, custo = :custo, preco_venda = :preco_venda WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'sku' => $dto->sku,
            'descricao' => $dto->descricao,
            'fornecedor_id' => $dto->fornecedorId,
            'estoque_minimo' => $dto->estoqueMinimo,
            'custo' => $dto->custo,
            'preco_venda' => $dto->precoVenda,
        ]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Item não encontrado');
        }
        return $this->findById($id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM itens WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Item não encontrado');
        }
    }

    public function updateQuantidade(int $id, int $delta): void
    {
        $stmt = $this->db->prepare(
            'UPDATE itens SET quantidade = quantidade + :delta WHERE id = :id RETURNING quantidade'
        );
        $stmt->execute(['id' => $id, 'delta' => $delta]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Item não encontrado');
        }
        if ((int) $row['quantidade'] < 0) {
            throw new \InvalidArgumentException('Estoque insuficiente');
        }
    }
}
