<?php
declare(strict_types=1);
namespace App\Routing;

class Route {
    public function __construct(
        private string $method,
        private string $path,
        private string $controller,
        private string $action,
        private array $middleware = []
    ) {}

    public function matches(string $method, string $path): bool {
        return $this->method === $method
            && $this->path === $path;
    }

    public function getController(): string {
        return $this->controller;
    }

    public function getAction(): string {
        return $this->action;
    }

    public function getMiddleware(): array {
        return $this->middleware;
    }
}