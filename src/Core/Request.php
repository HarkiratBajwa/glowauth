<?php

declare(strict_types=1);

namespace GlowAuth\Core;

class Request
{
    private string $method;
    private string $path;
    private array $get;
    private array $post;

    public static function capture(): self
    {
        $instance = new self();

        $instance->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // Raw URI and script name
        $uri        = $_SERVER['REQUEST_URI'] ?? '/';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

        // Normalize slashes
        $uri        = str_replace('\\', '/', $uri);
        $scriptName = str_replace('\\', '/', $scriptName);

        // Base path is the directory of index.php, e.g. /glowauth/public
        $basePath = rtrim(str_replace('/index.php', '', $scriptName), '/');

        // Strip base path from URI if present so routes can be defined as /login, /dashboard, etc.
        if ($basePath !== '' && $basePath !== '/') {
            if (str_starts_with($uri, $basePath)) {
                $uri = substr($uri, strlen($basePath));
                if ($uri === '') {
                    $uri = '/';
                }
            }
        }

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        $normalized = rtrim($path, '/');
        $instance->path = $normalized === '' ? '/' : $normalized;

        $instance->get  = $_GET;
        $instance->post = $_POST;

        return $instance;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->get[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->post;
    }
}
