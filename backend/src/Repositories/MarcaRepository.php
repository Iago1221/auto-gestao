<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\MarcaDTO;
use PDO;

final class MarcaRepository implements MarcaRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM marcas ORDER BY nome');
        return array_map(fn (array $row) => MarcaDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?MarcaDTO
    {
        $stmt = $this->db->prepare('SELECT * FROM marcas WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? MarcaDTO::fromArray($row) : null;
    }

    public function create(MarcaDTO $dto): MarcaDTO
    {
        $stmt = $this->db->prepare('INSERT INTO marcas (nome) VALUES (:nome) RETURNING *');
        $stmt->execute(['nome' => $dto->nome]);
        return MarcaDTO::fromArray($stmt->fetch());
    }
}
