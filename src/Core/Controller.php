<?php

declare(strict_types=1);

namespace GlowAuth\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = __DIR__ . '/../../app/views/' . $view . '.php';

        if (! file_exists($viewFile)) {
            echo 'View not found: ' . htmlspecialchars($view);
            return;
        }

        require $viewFile;
    }
}
