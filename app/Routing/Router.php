<?php
declare(strict_types=1);
namespace App\Routing;

use App\Http\Response;
use App\Container\Container;
use App\Constants\ResponseKeys;

class Router {
    public function __construct(
        private Container $container
    ) {}

    private array $routes = [];

    public function get(
        string $path, 
        array $handler,
        array $middleware = []
        ): void {
        $this->addRoute(
            'GET', 
            $path, 
            $handler,
            $middleware
            );
    }

    public function post(
        string $path, 
        array $handler,
        array $middleware = []
        ): void {
        $this->addRoute(
            'POST', 
            $path, 
            $handler,
            $middleware
            );
    }

    private function addRoute(
        string $method,
        string $path,
        array $handler,
        array $middleware = []
    ): void {
        $this->routes[] = new Route(
            $method,
            $path,
            $handler[0],
            $handler[1],
            $middleware
        );
    }

    private function getPath(): string {
        $path = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $basePath = '/astrologiaWebSite';

        if (str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        return $path ?: '/';
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];

        $path = $this->getPath();

        foreach ($this->routes as $route) {
            if (!$route->matches($method, $path)) {
                continue;
            }

            $controller = $this->container->get(
                $route->getController()
            );

            $action = $route->getAction();

            $controllerAction = function () use (
                $controller,
                $action
            ): void {
                $controller->$action();
            };

            $this->runMiddleware(
                $route->getMiddleware(),
                $controllerAction
            );

            return;
        }

        Response::json([
            ResponseKeys::SUCCESS => false,
            ResponseKeys::ERROR => 'Маршрут не найден'
        ], 404);
    }

    private function runMiddleware(
        array $middleware,
        callable $controllerAction
    ): void {
        $next = $controllerAction;

        foreach (array_reverse($middleware) as $middlewareClass) {
            $middlewareInstance = $this->container->get(
                $middlewareClass
            );

            $next = function () use (
                $middlewareInstance,
                $next
            ): void {
                $middlewareInstance->handle($next);
            };
        }

        $next();
    }
}