<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\ServicoDTO;
use PDO;

final class ServicoRepository implements ServicoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM servicos ORDER BY nome');
        return array_map(fn (array $row) => ServicoDTO::fromArray($row), $stmt->fetchAll());
    }

    public function search(string $term, int $limit = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM servicos WHERE nome ILIKE :term ORDER BY nome LIMIT :limit'
        );
        $stmt->bindValue('term', '%' . $term . '%');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn (array $row) => ServicoDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?ServicoDTO
    {
        $stmt = $this->db->prepare('SELECT * FROM servicos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ServicoDTO::fromArray($row) : null;
    }

    public function create(ServicoDTO $dto): ServicoDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO servicos (nome, preco_padrao) VALUES (:nome, :preco_padrao) RETURNING *'
        );
        $stmt->execute(['nome' => $dto->nome, 'preco_padrao' => $dto->precoPadrao]);
        return ServicoDTO::fromArray($stmt->fetch());
    }

    public function update(int $id, ServicoDTO $dto): ServicoDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE servicos SET nome = :nome, preco_padrao = :preco_padrao WHERE id = :id RETURNING *'
        );
        $stmt->execute(['id' => $id, 'nome' => $dto->nome, 'preco_padrao' => $dto->precoPadrao]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Serviço não encontrado');
        }
        return ServicoDTO::fromArray($row);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM servicos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Serviço não encontrado');
        }
    }
}
