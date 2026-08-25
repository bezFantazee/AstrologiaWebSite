<?php
require_once __DIR__ . '/../config/bootstrap.php';

use App\Routing\Router;

$router = new Router($container);

$registerRoutes = require __DIR__ . '/../config/routes.php';
$registerRoutes($router);

$router->dispatch();