<?php

declare(strict_types=1);

namespace AutoGestao\Support;

final readonly class CompetenciaPeriod
{
    public function __construct(
        public string $competencia,
        public string $from,
        public string $to,
        public string $prevFrom,
        public string $prevTo,
    ) {}

    public static function fromCompetencia(string $competencia): self
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $competencia)) {
            throw new \InvalidArgumentException('Competência inválida. Use o formato YYYY-MM.');
        }

        [$year, $month] = array_map('intval', explode('-', $competencia));
        if ($month < 1 || $month > 12) {
            throw new \InvalidArgumentException('Competência inválida.');
        }

        $today = new \DateTimeImmutable('today');
        $from = sprintf('%04d-%02d-01', $year, $month);
        $monthStart = new \DateTimeImmutable($from);

        $isCurrentMonth = $year === (int) $today->format('Y') && $month === (int) $today->format('n');
        $to = $isCurrentMonth ? $today->format('Y-m-d') : $monthStart->modify('last day of this month')->format('Y-m-d');

        $prevMonth = $monthStart->modify('-1 month');
        $prevFrom = $prevMonth->format('Y-m-01');
        $endDay = (int) (new \DateTimeImmutable($to))->format('j');
        $prevLastDay = (int) $prevMonth->modify('last day of this month')->format('j');
        $prevTo = $prevMonth->format('Y-m-') . str_pad((string) min($endDay, $prevLastDay), 2, '0', STR_PAD_LEFT);

        return new self($competencia, $from, $to, $prevFrom, $prevTo);
    }

    public static function current(): self
    {
        return self::fromCompetencia((new \DateTimeImmutable('today'))->format('Y-m'));
    }
}
