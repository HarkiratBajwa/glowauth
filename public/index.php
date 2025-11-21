<?php

declare(strict_types=1);

use GlowAuth\Core\Auth;
use GlowAuth\Core\Database;
use GlowAuth\Core\Request;
use GlowAuth\Core\Router;
use GlowAuth\Core\Session;

require_once __DIR__ . '/../vendor/autoload.php';

// Load config
$config = require __DIR__ . '/../config/config.php';

// Init services
Database::init($config['db']);
Session::start();
Auth::init();

// Router
$router = new Router();

// Load routes (uses $router inside)
require __DIR__ . '/../app/routes/web.php';

// Dispatch current request
$request = Request::capture();
$router->dispatch($request);
