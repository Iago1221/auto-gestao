<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\AgendamentoService;

final class AgendamentoController extends BaseController
{
    public function __construct(private AgendamentoService $service) {}

    public function index(Request $request): void
    {
        $this->json(array_map(fn ($a) => $a->toArray(), $this->service->listar()));
    }
}
