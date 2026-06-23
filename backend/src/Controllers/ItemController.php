<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\ItemService;

final class ItemController extends BaseController
{
    public function __construct(private ItemService $service) {}

    public function index(Request $request): void
    {
        $q = trim($request->query['q'] ?? '');
        $items = $q !== '' ? $this->service->pesquisar($q) : $this->service->listar();
        $this->json(array_map(fn ($i) => $i->toArray(), $items));
    }

    public function estoqueBaixo(Request $request): void
    {
        $this->json(array_map(fn ($i) => $i->toArray(), $this->service->listarEstoqueBaixo()));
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
