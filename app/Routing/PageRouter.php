<?php
declare(strict_types=1);

use App\Container\Container;
use App\Controllers\AuthController;
use App\Controllers\MainController;
use App\Controllers\ProfileController;
use App\Controllers\ServicesController;
use App\Controllers\AuthPageController;
use App\Constants\Pages;

return function (Container $container): void {
    $page = $_GET['page'] ?? Pages::MAIN;

    $routes = [
        Pages::MAIN => [
            MainController::class,
            'index'
        ],

        Pages::PROFILE => [
            ProfileController::class,
            'index'
        ],

        Pages::SERVICES => [
            ServicesController::class,
            'index'
        ],

        Pages::LOGIN => [
            AuthPageController::class,
            'showLogin'
        ],

        Pages::REGISTER => [
            AuthPageController::class,
            'showRegister'
        ]
    ];

    if (!isset($routes[$page])) {
        $page = Pages::MAIN;
    }

    [$controllerClass, $action] = $routes[$page];

    $controller = $container->get($controllerClass);

    $controller->$action();
};