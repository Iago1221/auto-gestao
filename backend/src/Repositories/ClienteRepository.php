<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\ClienteDTO;
use PDO;

final class ClienteRepository implements ClienteRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM clientes ORDER BY nome');
        return array_map(fn (array $row) => ClienteDTO::fromArray($row), $stmt->fetchAll());
    }

    public function search(string $term, int $limit = 20): array
    {
        $like = '%' . $term . '%';
        $stmt = $this->db->prepare(
            'SELECT * FROM clientes
             WHERE nome ILIKE :term OR COALESCE(telefone, \'\') ILIKE :term OR COALESCE(email, \'\') ILIKE :term
             ORDER BY nome LIMIT :limit'
        );
        $stmt->bindValue('term', $like);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn (array $row) => ClienteDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?ClienteDTO
    {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ClienteDTO::fromArray($row) : null;
    }

    public function create(ClienteDTO $dto): ClienteDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clientes (nome, telefone, email, status) VALUES (:nome, :telefone, :email, :status) RETURNING *'
        );
        $stmt->execute([
            'nome' => $dto->nome,
            'telefone' => $dto->telefone,
            'email' => $dto->email,
            'status' => $dto->status,
        ]);
        return ClienteDTO::fromArray($stmt->fetch());
    }

    public function update(int $id, ClienteDTO $dto): ClienteDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE clientes SET nome = :nome, telefone = :telefone, email = :email, status = :status WHERE id = :id RETURNING *'
        );
        $stmt->execute([
            'id' => $id,
            'nome' => $dto->nome,
            'telefone' => $dto->telefone,
            'email' => $dto->email,
            'status' => $dto->status,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Cliente não encontrado');
        }
        return ClienteDTO::fromArray($row);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Cliente não encontrado');
        }
    }
}
