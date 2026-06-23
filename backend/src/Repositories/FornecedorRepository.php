<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\FornecedorDTO;
use PDO;

final class FornecedorRepository implements FornecedorRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM fornecedores ORDER BY nome');
        return array_map(fn (array $row) => FornecedorDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?FornecedorDTO
    {
        $stmt = $this->db->prepare('SELECT * FROM fornecedores WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? FornecedorDTO::fromArray($row) : null;
    }

    public function create(FornecedorDTO $dto): FornecedorDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO fornecedores (nome, telefone, email) VALUES (:nome, :telefone, :email) RETURNING *'
        );
        $stmt->execute([
            'nome' => $dto->nome,
            'telefone' => $dto->telefone,
            'email' => $dto->email,
        ]);
        return FornecedorDTO::fromArray($stmt->fetch());
    }

    public function update(int $id, FornecedorDTO $dto): FornecedorDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE fornecedores SET nome = :nome, telefone = :telefone, email = :email WHERE id = :id RETURNING *'
        );
        $stmt->execute([
            'id' => $id,
            'nome' => $dto->nome,
            'telefone' => $dto->telefone,
            'email' => $dto->email,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Fornecedor não encontrado');
        }
        return FornecedorDTO::fromArray($row);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM fornecedores WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Fornecedor não encontrado');
        }
    }
}
