<?php

declare(strict_types=1);

namespace AutoGestao;

use AutoGestao\Http\JsonResponse;
use AutoGestao\Http\Request;
use Closure;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: Closure}> */
    private array $routes = [];

    public function get(string $pattern, Closure $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, Closure $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function put(string $pattern, Closure $handler): void
    {
        $this->add('PUT', $pattern, $handler);
    }

    public function delete(string $pattern, Closure $handler): void
    {
        $this->add('DELETE', $pattern, $handler);
    }

    private function add(string $method, string $pattern, Closure $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): void
    {
        if ($request->method === 'OPTIONS') {
            JsonResponse::send(null, 204);
            return;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method) {
                continue;
            }

            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $route['pattern']) . '$#';
            if (!preg_match($regex, $request->path, $matches)) {
                continue;
            }

            $params = array_filter($matches, fn ($key) => !is_int($key), ARRAY_FILTER_USE_KEY);
            $req = new Request($request->method, $request->path, $request->query, $request->body, $params);

            try {
                ($route['handler'])($req);
            } catch (\InvalidArgumentException $e) {
                JsonResponse::error($e->getMessage(), 422);
            } catch (\RuntimeException $e) {
                JsonResponse::error($e->getMessage(), 404);
            } catch (\Throwable $e) {
                JsonResponse::error('Erro interno: ' . $e->getMessage(), 500);
            }
            return;
        }

        JsonResponse::error('Rota não encontrada', 404);
    }
}
