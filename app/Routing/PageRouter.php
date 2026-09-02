<?php
declare(strict_types=1);

use App\Container\Container;
use App\Controllers\MainController;
use App\Controllers\ProfileController;
use App\Controllers\ServicesController;

return function (Container $container): void {
    $page = $_GET['page'] ?? 'main';

    $routes = [
        'main' => [
            MainController::class,
            'index'
        ],

        'profile' => [
            ProfileController::class,
            'index'
        ],

        'services' => [
            ServicesController::class,
            'index'
        ]
    ];

    if (!isset($routes[$page])) {
        $page = 'main';
    }

    [$controllerClass, $action] = $routes[$page];

    $controller = $container->get($controllerClass);

    $controller->$action();
};