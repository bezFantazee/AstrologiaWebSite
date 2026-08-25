<?php

use App\Controllers\PurposeController;
use App\Routing\Router;
use App\Controllers\AuthController;

return function (Router $router): void {
    $router->get(
        '/api/purpose/status',
        [PurposeController::class, 'status']
    );

    $router->get(
        '/api/purpose/get',
        [PurposeController::class, 'getForUser']
    );

    $router->post(
        '/api/purpose/calculate',
        [PurposeController::class, 'calculate']
    );

    $router->post(
        '/api/purpose/save',
        [PurposeController::class, 'save']
    );

    $router->post(
        '/api/auth.php',
        [AuthController::class, 'login']
    );

    $router->post(
        '/api/register.php',
        [AuthController::class, 'register']
    );
};