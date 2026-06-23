<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\VeiculoDTO;
use PDO;

final class VeiculoRepository implements VeiculoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        return $this->search(null, null, 1000);
    }

    public function search(?string $term, ?int $proprietarioId, int $limit = 20): array
    {
        $sql = 'SELECT v.*, m.nome AS marca_nome, c.nome AS proprietario_nome
                FROM veiculos v
                JOIN marcas m ON m.id = v.marca_id
                JOIN clientes c ON c.id = v.proprietario_id
                WHERE 1=1';
        $params = [];

        if ($proprietarioId !== null) {
            $sql .= ' AND v.proprietario_id = :proprietario_id';
            $params['proprietario_id'] = $proprietarioId;
        }
        if ($term !== null && $term !== '') {
            $sql .= ' AND (v.placa ILIKE :term OR v.modelo ILIKE :term OR m.nome ILIKE :term OR c.nome ILIKE :term)';
            $params['term'] = '%' . $term . '%';
        }

        $sql .= ' ORDER BY v.placa LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn (array $row) => VeiculoDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?VeiculoDTO
    {
        $sql = 'SELECT v.*, m.nome AS marca_nome, c.nome AS proprietario_nome
                FROM veiculos v
                JOIN marcas m ON m.id = v.marca_id
                JOIN clientes c ON c.id = v.proprietario_id
                WHERE v.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? VeiculoDTO::fromArray($row) : null;
    }

    public function create(VeiculoDTO $dto): VeiculoDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO veiculos (placa, modelo, marca_id, proprietario_id) VALUES (:placa, :modelo, :marca_id, :proprietario_id) RETURNING id'
        );
        $stmt->execute([
            'placa' => $dto->placa,
            'modelo' => $dto->modelo,
            'marca_id' => $dto->marcaId,
            'proprietario_id' => $dto->proprietarioId,
        ]);
        $id = (int) $stmt->fetchColumn();
        return $this->findById($id);
    }

    public function update(int $id, VeiculoDTO $dto): VeiculoDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE veiculos SET placa = :placa, modelo = :modelo, marca_id = :marca_id, proprietario_id = :proprietario_id WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'placa' => $dto->placa,
            'modelo' => $dto->modelo,
            'marca_id' => $dto->marcaId,
            'proprietario_id' => $dto->proprietarioId,
        ]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Veículo não encontrado');
        }
        return $this->findById($id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM veiculos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Veículo não encontrado');
        }
    }
}
