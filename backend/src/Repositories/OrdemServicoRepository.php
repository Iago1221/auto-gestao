<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\AgendamentoDTO;
use AutoGestao\DTOs\ItemOsDTO;
use AutoGestao\DTOs\OrdemServicoDTO;
use AutoGestao\DTOs\ServicoOsDTO;
use PDO;

final class OrdemServicoRepository implements OrdemServicoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findAll(): array
    {
        $sql = 'SELECT os.*, v.placa, v.modelo AS veiculo_modelo, c.nome AS proprietario_nome
                FROM ordens_servico os
                JOIN veiculos v ON v.id = os.veiculo_id
                JOIN clientes c ON c.id = v.proprietario_id
                ORDER BY os.created_at DESC';
        $stmt = $this->db->query($sql);
        return array_map(fn (array $row) => $this->hydrate($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?OrdemServicoDTO
    {
        $sql = 'SELECT os.*, v.placa, v.modelo AS veiculo_modelo, c.nome AS proprietario_nome
                FROM ordens_servico os
                JOIN veiculos v ON v.id = os.veiculo_id
                JOIN clientes c ON c.id = v.proprietario_id
                WHERE os.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function create(OrdemServicoDTO $dto): OrdemServicoDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ordens_servico (status, veiculo_id) VALUES (:status, :veiculo_id) RETURNING id'
        );
        $stmt->execute(['status' => $dto->status, 'veiculo_id' => $dto->veiculoId]);
        $id = (int) $stmt->fetchColumn();
        return $this->findById($id);
    }

    public function updateStatus(int $id, int $status): OrdemServicoDTO
    {
        $stmt = $this->db->prepare('UPDATE ordens_servico SET status = :status WHERE id = :id');
        $stmt->execute(['id' => $id, 'status' => $status]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Ordem de serviço não encontrada');
        }
        return $this->findById($id);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM ordens_servico WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Ordem de serviço não encontrada');
        }
    }

    public function addServico(ServicoOsDTO $dto): ServicoOsDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO servicos_os (ordem_servico_id, servico_id, quantidade, preco_cobrado)
             VALUES (:ordem_servico_id, :servico_id, :quantidade, :preco_cobrado) RETURNING *'
        );
        $stmt->execute([
            'ordem_servico_id' => $dto->ordemServicoId,
            'servico_id' => $dto->servicoId,
            'quantidade' => $dto->quantidade,
            'preco_cobrado' => $dto->precoCobrado,
        ]);
        $row = $stmt->fetch();
        $servico = $this->db->prepare('SELECT nome FROM servicos WHERE id = :id');
        $servico->execute(['id' => $dto->servicoId]);
        $row['servico_nome'] = $servico->fetchColumn();
        return ServicoOsDTO::fromArray($row);
    }

    public function addItem(ItemOsDTO $dto): ItemOsDTO
    {
        $stmt = $this->db->prepare(
            'INSERT INTO itens_os (ordem_servico_id, item_id, quantidade, preco_cobrado)
             VALUES (:ordem_servico_id, :item_id, :quantidade, :preco_cobrado) RETURNING *'
        );
        $stmt->execute([
            'ordem_servico_id' => $dto->ordemServicoId,
            'item_id' => $dto->itemId,
            'quantidade' => $dto->quantidade,
            'preco_cobrado' => $dto->precoCobrado,
        ]);
        $row = $stmt->fetch();
        $item = $this->db->prepare('SELECT descricao FROM itens WHERE id = :id');
        $item->execute(['id' => $dto->itemId]);
        $row['item_descricao'] = $item->fetchColumn();
        return ItemOsDTO::fromArray($row);
    }

    public function updateItemOs(int $id, float $precoCobrado, int $quantidade): void
    {
        $stmt = $this->db->prepare(
            'UPDATE itens_os SET preco_cobrado = :preco, quantidade = :quantidade WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'preco' => $precoCobrado, 'quantidade' => $quantidade]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Item da OS não encontrado');
        }
    }

    public function updateServicoOs(int $id, float $precoCobrado, int $quantidade): void
    {
        $stmt = $this->db->prepare(
            'UPDATE servicos_os SET preco_cobrado = :preco, quantidade = :quantidade WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'preco' => $precoCobrado, 'quantidade' => $quantidade]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Serviço da OS não encontrado');
        }
    }

    public function removeServico(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM servicos_os WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Serviço da OS não encontrado');
        }
    }

    public function removeItem(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM itens_os WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Item da OS não encontrado');
        }
    }

    public function findServicoOsById(int $id): ?ServicoOsDTO
    {
        $stmt = $this->db->prepare(
            'SELECT so.*, s.nome AS servico_nome FROM servicos_os so
             JOIN servicos s ON s.id = so.servico_id WHERE so.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ServicoOsDTO::fromArray($row) : null;
    }

    public function findItemOsById(int $id): ?ItemOsDTO
    {
        $stmt = $this->db->prepare(
            'SELECT io.*, i.descricao AS item_descricao FROM itens_os io
             JOIN itens i ON i.id = io.item_id WHERE io.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ItemOsDTO::fromArray($row) : null;
    }

    private function hydrate(array $row): OrdemServicoDTO
    {
        $id = (int) $row['id'];

        $agStmt = $this->db->prepare('SELECT * FROM agendamentos WHERE ordem_servico_id = :id');
        $agStmt->execute(['id' => $id]);
        $agRow = $agStmt->fetch();
        $agendamento = $agRow ? AgendamentoDTO::fromArray($agRow) : null;

        $servStmt = $this->db->prepare(
            'SELECT so.*, s.nome AS servico_nome FROM servicos_os so
             JOIN servicos s ON s.id = so.servico_id WHERE so.ordem_servico_id = :id'
        );
        $servStmt->execute(['id' => $id]);
        $servicos = array_map(fn (array $r) => ServicoOsDTO::fromArray($r), $servStmt->fetchAll());

        $itemStmt = $this->db->prepare(
            'SELECT io.*, i.descricao AS item_descricao FROM itens_os io
             JOIN itens i ON i.id = io.item_id WHERE io.ordem_servico_id = :id'
        );
        $itemStmt->execute(['id' => $id]);
        $itens = array_map(fn (array $r) => ItemOsDTO::fromArray($r), $itemStmt->fetchAll());

        return new OrdemServicoDTO(
            $id,
            (int) $row['status'],
            (int) $row['veiculo_id'],
            $row['created_at'],
            $row['placa'],
            $row['veiculo_modelo'],
            $row['proprietario_nome'],
            $agendamento,
            $servicos,
            $itens,
        );
    }
}
