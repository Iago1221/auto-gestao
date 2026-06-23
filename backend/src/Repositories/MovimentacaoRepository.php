<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\MovimentacaoDTO;
use PDO;

final class MovimentacaoRepository implements MovimentacaoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(?int $itemId = null): array
    {
        $sql = 'SELECT m.*, i.descricao AS item_descricao FROM movimentacoes m
                JOIN itens i ON i.id = m.item_id';
        $params = [];
        if ($itemId !== null) {
            $sql .= ' WHERE m.item_id = :item_id';
            $params['item_id'] = $itemId;
        }
        $sql .= ' ORDER BY m.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return array_map(fn (array $row) => MovimentacaoDTO::fromArray($row), $stmt->fetchAll());
    }

    public function create(MovimentacaoDTO $dto): MovimentacaoDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO movimentacoes (item_id, quantidade, tipo, ordem_servico_id)
             VALUES (:item_id, :quantidade, :tipo, :ordem_servico_id) RETURNING *'
        );
        $stmt->execute([
            'item_id' => $dto->itemId,
            'quantidade' => $dto->quantidade,
            'tipo' => $dto->tipo,
            'ordem_servico_id' => $dto->ordemServicoId,
        ]);
        $row = $stmt->fetch();
        $item = $this->db->prepare('SELECT descricao FROM itens WHERE id = :id');
        $item->execute(['id' => $dto->itemId]);
        $row['item_descricao'] = $item->fetchColumn();
        return MovimentacaoDTO::fromArray($row);
    }
}
