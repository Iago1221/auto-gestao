<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\FornecedorService;

final class FornecedorController extends BaseController
{
    public function __construct(private FornecedorService $service) {}

    public function index(Request $request): void
    {
        $this->json(array_map(fn ($f) => $f->toArray(), $this->service->listar()));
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
