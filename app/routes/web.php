<?php

declare(strict_types=1);

use GlowAuth\Core\Router;
use GlowAuth\Core\Response;
use GlowAuth\Http\Controllers\AuthController;
use GlowAuth\Http\Controllers\DashboardController;

/** @var Router $router */

// Home -> redirect to dashboard or login
$router->get('/', function () {
    return Response::redirect('/dashboard');
});

// Auth routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

$router->get('/logout', [AuthController::class, 'logout']);

// Protected route
$router->get('/dashboard', [DashboardController::class, 'index']);
