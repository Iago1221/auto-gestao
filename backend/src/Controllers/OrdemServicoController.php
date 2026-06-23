<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\OrdemServicoService;

final class OrdemServicoController extends BaseController
{
    public function __construct(private OrdemServicoService $service) {}

    public function index(Request $request): void
    {
        $this->json(array_map(fn ($o) => $o->toArray(), $this->service->listar()));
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
        $this->json($this->service->salvar($this->id($request), $request->body)->toArray());
    }

    public function addServico(Request $request): void
    {
        $this->json($this->service->adicionarServico($this->id($request), $request->body)->toArray(), 201);
    }

    public function addItem(Request $request): void
    {
        $this->json($this->service->adicionarItem($this->id($request), $request->body)->toArray(), 201);
    }

    public function removeServico(Request $request): void
    {
        $servicoOsId = (int) ($request->params['servicoOsId'] ?? 0);
        $this->service->removerServico($this->id($request), $servicoOsId);
        $this->json(null, 204);
    }

    public function removeItem(Request $request): void
    {
        $itemOsId = (int) ($request->params['itemOsId'] ?? 0);
        $this->service->removerItem($this->id($request), $itemOsId);
        $this->json(null, 204);
    }

    public function destroy(Request $request): void
    {
        $this->service->excluir($this->id($request));
        $this->json(null, 204);
    }
}
