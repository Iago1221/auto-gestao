<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\DashboardService;

final class DashboardController extends BaseController
{
    public function __construct(private DashboardService $service) {}

    public function index(Request $request): void
    {
        $competencia = trim($request->query['competencia'] ?? '') ?: null;
        $this->json($this->service->resumo($competencia));
    }
}
