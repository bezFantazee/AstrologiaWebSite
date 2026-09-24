<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../config/bootstrap.php';

use App\Routing\Router;

$router = new Router($container);

$registerRoutes = require __DIR__ . '/../config/routes.php';
$registerRoutes($router);

$router->dispatch();
