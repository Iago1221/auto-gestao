<?php

declare(strict_types=1);

namespace AutoGestao\Http;

final class Request
{
  public function __construct(
    public readonly string $method,
    public readonly string $path,
    public readonly array $query,
    public readonly array $body,
    public readonly array $params = [],
  ) {}

  public static function fromGlobals(): self
  {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rtrim($path, '/') ?: '/';

    $body = [];
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($contentType, 'application/json')) {
      $raw = file_get_contents('php://input') ?: '';
      $body = json_decode($raw, true) ?? [];
    }

    return new self($method, $path, $_GET, $body);
  }
}
