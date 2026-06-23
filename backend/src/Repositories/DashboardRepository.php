<?php

declare(strict_types=1);

namespace AutoGestao\Repositories;

use AutoGestao\Config\Database;
use AutoGestao\Enums\OrdemServicoStatus;
use PDO;

final class DashboardRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function countClientesBetween(string $from, string $to): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM clientes WHERE created_at::date BETWEEN :from AND :to'
        );
        $stmt->execute(['from' => $from, 'to' => $to]);
        return (int) $stmt->fetchColumn();
    }

    public function countVeiculosBetween(string $from, string $to): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM veiculos WHERE created_at::date BETWEEN :from AND :to'
        );
        $stmt->execute(['from' => $from, 'to' => $to]);
        return (int) $stmt->fetchColumn();
    }

    public function countOsByStatusBetween(int $status, string $from, string $to): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM ordens_servico os
             JOIN agendamentos a ON a.ordem_servico_id = os.id
             WHERE os.status = :status AND a.data BETWEEN :from AND :to'
        );
        $stmt->execute(['status' => $status, 'from' => $from, 'to' => $to]);
        return (int) $stmt->fetchColumn();
    }

    public function countAgendamentosBetween(string $from, string $to): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM agendamentos WHERE data BETWEEN :from AND :to'
        );
        $stmt->execute(['from' => $from, 'to' => $to]);
        return (int) $stmt->fetchColumn();
    }

    public function sumReceitaOsConcluidasBetween(string $from, string $to): float
    {
        $status = OrdemServicoStatus::Concluida->value;
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(linha.valor), 0) FROM (
                SELECT os.id,
                    COALESCE((SELECT SUM(so.quantidade * so.preco_cobrado) FROM servicos_os so WHERE so.ordem_servico_id = os.id), 0) +
                    COALESCE((SELECT SUM(io.quantidade * io.preco_cobrado) FROM itens_os io WHERE io.ordem_servico_id = os.id), 0) AS valor
                FROM ordens_servico os
                JOIN agendamentos a ON a.ordem_servico_id = os.id
                WHERE os.status = :status AND a.data BETWEEN :from AND :to
             ) linha'
        );
        $stmt->execute(['status' => $status, 'from' => $from, 'to' => $to]);
        return (float) $stmt->fetchColumn();
    }

    public function countEstoqueBaixo(): int
    {
        $stmt = $this->db->query(
            'SELECT COUNT(*) FROM itens WHERE quantidade <= estoque_minimo'
        );
        return (int) $stmt->fetchColumn();
    }
}
