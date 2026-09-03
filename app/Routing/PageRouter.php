<?php
declare(strict_types=1);

use App\Container\Container;
use App\Controllers\AuthController;
use App\Controllers\MainController;
use App\Controllers\ProfileController;
use App\Controllers\ServicesController;
use App\Controllers\AuthPageController;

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
        ],

        'login' => [
            AuthPageController::class,
            'showLogin'
        ],

        'register' => [
            AuthPageController::class,
            'showRegister'
        ]
    ];

    if (!isset($routes[$page])) {
        $page = 'main';
    }

    [$controllerClass, $action] = $routes[$page];

    $controller = $container->get($controllerClass);

    $controller->$action();
};