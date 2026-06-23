<?php

declare(strict_types=1);

namespace AutoGestao\Controllers;

use AutoGestao\Http\JsonResponse;
use AutoGestao\Http\Request;

abstract class BaseController
{
    protected function json(mixed $data, int $status = 200): void
    {
        JsonResponse::send($data, $status);
    }

    protected function id(Request $request): int
    {
        return (int) ($request->params['id'] ?? 0);
    }
}
