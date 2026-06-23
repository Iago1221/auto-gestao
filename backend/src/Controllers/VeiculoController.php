<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\VeiculoService;

final class VeiculoController extends BaseController
{
    public function __construct(private VeiculoService $service) {}

    public function index(Request $request): void
    {
        $q = isset($request->query['q']) ? trim($request->query['q']) : null;
        $proprietarioId = isset($request->query['proprietario_id'])
            ? (int) $request->query['proprietario_id']
            : null;
        $this->json(array_map(
            fn ($v) => $v->toArray(),
            $this->service->listar($q !== '' ? $q : null, $proprietarioId ?: null),
        ));
    }

    public function show(Request $request): void
    {
        $this->json($this->service->buscar($this->id($request))->toArray());
    }

    public function store(Request $request): void
    {
        $this->json($this->service->criar($request->body)->toArray(), 201);
    }

    public function update(Request $request): void
    {
        $this->json($this->service->atualizar($this->id($request), $request->body)->toArray());
    }

    public function destroy(Request $request): void
    {
        $this->service->excluir($this->id($request));
        $this->json(null, 204);
    }
}
