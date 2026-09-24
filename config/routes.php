<?php

use App\Controllers\PurposeController;
use App\Routing\Router;
use App\Controllers\AuthController;
use App\Http\Middleware\AuthMiddleware;
use App\Controllers\MainController;
use App\Controllers\ProfileController;
use App\Controllers\ServicesController;
use App\Http\Middleware\AuthPageMiddleware;
use App\Controllers\AuthPageController;

return function (Router $router): void {
    // Web pages
    $router->get(
        '/',
        [MainController::class, 'index']
    );

    $router->get(
        '/profile',
        [ProfileController::class, 'index'],
        [AuthPageMiddleware::class]
    );

    $router->get(
        '/services',
        [ServicesController::class, 'index']
    );

    $router->get(
        '/login',
        [AuthPageController::class, 'showLogin']
    );

    $router->get(
        '/register',
        [AuthPageController::class, 'showRegister']
    );

    //API
    $router->get(
        '/api/purpose/status',
        [PurposeController::class, 'status'],
        [AuthMiddleware::class]
    );

    $router->get(
        '/api/purpose/get',
        [PurposeController::class, 'getForUser'],
        [AuthMiddleware::class]
    );

    $router->post(
        '/api/purpose/calculate',
        [PurposeController::class, 'calculate']
    );


    $router->post(
        '/api/purpose/save',
        [PurposeController::class, 'save'],
        [AuthMiddleware::class]
    );

    $router->post(
        '/api/auth',
        [AuthController::class, 'login']
    );

    $router->post(
        '/api/register',
        [AuthController::class, 'register']
    );

    $router->post(
        '/api/logout',
        [AuthController::class, 'logout']
    );
};