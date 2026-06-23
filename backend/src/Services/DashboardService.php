<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\Enums\OrdemServicoStatus;
use AutoGestao\Repositories\DashboardRepository;
use AutoGestao\Support\CompetenciaPeriod;

final class DashboardService
{
    public function __construct(private DashboardRepository $repository) {}

    public function resumo(?string $competencia = null): array
    {
        $period = $competencia
            ? CompetenciaPeriod::fromCompetencia($competencia)
            : CompetenciaPeriod::current();

        $metric = fn (callable $fn) => $this->buildMetric(
            $fn($period->from, $period->to),
            $fn($period->prevFrom, $period->prevTo),
        );

        return [
            'competencia' => $period->competencia,
            'periodo' => ['de' => $period->from, 'ate' => $period->to],
            'periodo_anterior' => ['de' => $period->prevFrom, 'ate' => $period->prevTo],
            'cadastros' => [
                'clientes' => $metric(fn ($f, $t) => $this->repository->countClientesBetween($f, $t)),
                'veiculos' => $metric(fn ($f, $t) => $this->repository->countVeiculosBetween($f, $t)),
            ],
            'operacional' => [
                'ordens_agendadas' => $metric(fn ($f, $t) => $this->repository->countOsByStatusBetween(OrdemServicoStatus::Agendada->value, $f, $t)),
                'agendamentos' => $metric(fn ($f, $t) => $this->repository->countAgendamentosBetween($f, $t)),
                'ordens_concluidas' => $metric(fn ($f, $t) => $this->repository->countOsByStatusBetween(OrdemServicoStatus::Concluida->value, $f, $t)),
                'receita_concluidas' => $metric(fn ($f, $t) => $this->repository->sumReceitaOsConcluidasBetween($f, $t)),
            ],
            'estoque' => [
                'estoque_baixo' => ['valor' => $this->repository->countEstoqueBaixo()],
            ],
        ];
    }

    /** @return array{valor: float|int, anterior: float|int, variacao_percentual: ?float} */
    private function buildMetric(float|int $current, float|int $previous): array
    {
        return [
            'valor' => $current,
            'anterior' => $previous,
            'variacao_percentual' => $this->variationPercent($current, $previous),
        ];
    }

    private function variationPercent(float|int $current, float|int $previous): ?float
    {
        if ((float) $previous === 0.0) {
            return (float) $current === 0.0 ? 0.0 : null;
        }

        return round(((($current - $previous) / $previous) * 100), 1);
    }
}
