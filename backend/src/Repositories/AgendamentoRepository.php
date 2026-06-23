<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\AgendamentoDTO;
use PDO;

final class AgendamentoRepository implements AgendamentoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $sql = 'SELECT a.*, v.placa, v.modelo AS veiculo_modelo, c.nome AS proprietario_nome, os.status AS os_status
                FROM agendamentos a
                JOIN ordens_servico os ON os.id = a.ordem_servico_id
                JOIN veiculos v ON v.id = os.veiculo_id
                JOIN clientes c ON c.id = v.proprietario_id
                ORDER BY a.data, a.hora';
        $stmt = $this->db->query($sql);
        return array_map(fn (array $row) => AgendamentoDTO::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?AgendamentoDTO
    {
        $sql = 'SELECT a.*, v.placa, v.modelo AS veiculo_modelo, c.nome AS proprietario_nome, os.status AS os_status
                FROM agendamentos a
                JOIN ordens_servico os ON os.id = a.ordem_servico_id
                JOIN veiculos v ON v.id = os.veiculo_id
                JOIN clientes c ON c.id = v.proprietario_id
                WHERE a.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? AgendamentoDTO::fromArray($row) : null;
    }

    public function findByOrdemServicoId(int $osId): ?AgendamentoDTO
    {
        $sql = 'SELECT a.*, v.placa, v.modelo AS veiculo_modelo, c.nome AS proprietario_nome, os.status AS os_status
                FROM agendamentos a
                JOIN ordens_servico os ON os.id = a.ordem_servico_id
                JOIN veiculos v ON v.id = os.veiculo_id
                JOIN clientes c ON c.id = v.proprietario_id
                WHERE a.ordem_servico_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $osId]);
        $row = $stmt->fetch();
        return $row ? AgendamentoDTO::fromArray($row) : null;
    }

    public function create(AgendamentoDTO $dto): AgendamentoDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO agendamentos (data, hora, ordem_servico_id)
             VALUES (:data, :hora, :ordem_servico_id) RETURNING id'
        );
        $stmt->execute([
            'data' => $dto->data,
            'hora' => $dto->hora,
            'ordem_servico_id' => $dto->ordemServicoId,
        ]);
        return $this->findById((int) $stmt->fetchColumn());
    }

    public function update(int $id, AgendamentoDTO $dto): AgendamentoDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE agendamentos SET data = :data, hora = :hora WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'data' => $dto->data,
            'hora' => $dto->hora,
        ]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Agendamento não encontrado');
        }
        return $this->findById($id);
    }

    public function updateByOrdemServicoId(int $osId, AgendamentoDTO $dto): AgendamentoDTO
    {
        $stmt = $this->db->prepare(
            'UPDATE agendamentos SET data = :data, hora = :hora WHERE ordem_servico_id = :os_id RETURNING id'
        );
        $stmt->execute([
            'os_id' => $osId,
            'data' => $dto->data,
            'hora' => $dto->hora,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new \RuntimeException('Agendamento não encontrado');
        }
        return $this->findById((int) $row['id']);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM agendamentos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Agendamento não encontrado');
        }
    }
}
