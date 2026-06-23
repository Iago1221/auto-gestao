<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\Request;
use AutoGestao\Services\MovimentacaoService;

final class MovimentacaoController extends BaseController
{
    public function __construct(private MovimentacaoService $service) {}

    public function index(Request $request): void
    {
        $itemId = isset($request->query['item_id']) ? (int) $request->query['item_id'] : null;
        $this->json(array_map(fn ($m) => $m->toArray(), $this->service->listar($itemId ?: null)));
    }

    public function store(Request $request): void
    {
        $this->json($this->service->registrar($request->body)->toArray(), 201);
    }
}
