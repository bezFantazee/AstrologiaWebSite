<?php

use App\Controllers\PurposeController;
use App\Routing\Router;
use App\Controllers\AuthController;
use App\Http\Middleware\AuthMiddleware;

return function (Router $router): void {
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