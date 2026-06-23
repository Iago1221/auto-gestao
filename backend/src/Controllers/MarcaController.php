<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\MarcaService;

final class MarcaController extends BaseController
{
    public function __construct(private MarcaService $service) {}

    public function index(Request $request): void
    {
        $this->json(array_map(fn ($m) => $m->toArray(), $this->service->listar()));
    }

    public function store(Request $request): void
    {
        $this->json($this->service->criar($request->body)->toArray(), 201);
    }
}
