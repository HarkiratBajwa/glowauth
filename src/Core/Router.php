<?php

declare(strict_types=1);

namespace GlowAuth\Core;

class Router
{
    /**
     * @var array<string, array<string, callable|array>>
     */
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $uri, callable|array $action): void
    {
        $this->add('GET', $uri, $action);
    }

    public function post(string $uri, callable|array $action): void
    {
        $this->add('POST', $uri, $action);
    }

    private function add(string $method, string $uri, callable|array $action): void
    {
        $normalized = rtrim($uri, '/');
        $normalized = $normalized === '' ? '/' : $normalized;

        $this->routes[$method][$normalized] = $action;
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path   = $request->path();

        $action = $this->routes[$method][$path] ?? null;

        if ($action === null) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        if (is_array($action)) {
            [$class, $methodName] = $action;
            $controller = new $class();
            $response   = $controller->{$methodName}($request);
        } else {
            $response = $action($request);
        }

        if ($response instanceof Response) {
            $response->send();
        } elseif (is_string($response)) {
            echo $response;
        }
    }
}
